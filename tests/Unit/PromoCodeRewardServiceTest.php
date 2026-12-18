<?php

namespace Tests\Unit;

use App\Models\Balance;
use App\Models\Personal;
use App\Models\PromoCode;
use App\Models\PromoCodeRedemption;
use App\Models\TransactionHistory;
use App\Services\PromoCodeRewardService;
use App\Mail\PromoCodeUsedMail;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\PromoCodeController;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class PromoCodeRewardServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
        });

        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('from_currency_id');
            $table->unsignedBigInteger('to_currency_id');
            $table->decimal('rate', 20, 8);
            $table->timestamps();
        });

        Schema::create('balances', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('personal_id')->nullable();
            $table->string('name')->default('Primary');
            $table->string('currency');
            $table->decimal('amount', 20, 2)->default(0);
            $table->decimal('promo_locked_amount', 20, 2)->default(0);
            $table->string('mode')->default('live');
            $table->boolean('is_locked')->default(false);
            $table->timestamps();
        });

        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('owner_type')->nullable();
            $table->string('owner_id')->nullable();
            $table->boolean('is_public')->default(false);
            $table->string('reward_type');
            $table->decimal('reward_value', 12, 4);
            $table->string('reward_currency')->nullable();
            $table->string('reward_balance_id')->nullable();
            $table->decimal('minimum_spend_amount', 18, 4)->nullable();
            $table->string('minimum_spend_currency', 10)->nullable();
            $table->string('status')->default('active');
            $table->unsignedBigInteger('created_by_admin_id')->nullable();
            $table->timestamps();
        });

        Schema::create('personals', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->timestamps();
        });

        Schema::create('transactions_history', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('personal_id')->nullable();
            $table->string('user_id')->nullable();
            $table->string('balance_id')->nullable();
            $table->decimal('amount', 20, 2)->nullable();
            $table->string('currency')->nullable();
            $table->string('status')->nullable();
            $table->string('type')->nullable();
            $table->string('method')->nullable();
            $table->string('payment_provider')->nullable();
            $table->string('transaction_type')->nullable();
            $table->string('reference')->nullable();
            $table->string('sender')->nullable();
            $table->string('recipient_account_name')->nullable();
            $table->string('mode')->nullable();
            $table->decimal('promo_fee_waived', 18, 4)->nullable();
            $table->string('failure_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('promo_code_redemptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('promo_code_id');
            $table->string('transaction_history_id')->nullable();
            $table->string('redeemer_type');
            $table->string('redeemer_id');
            $table->decimal('transaction_amount', 18, 4);
            $table->string('transaction_currency');
            $table->decimal('fee_waived', 18, 4)->default(0);
            $table->decimal('reward_amount', 18, 4)->default(0);
            $table->string('reward_currency')->nullable();
            $table->string('reward_balance_id')->nullable();
            $table->string('reward_transaction_history_id')->nullable();
            $table->string('status')->default('approved');
            $table->unsignedBigInteger('reviewed_by_admin_id')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        DB::table('currencies')->insert([
            ['id' => 1, 'code' => 'CAD'],
            ['id' => 2, 'code' => 'NGN'],
        ]);
        DB::table('balances')->insert([
            'id' => 'cad-wallet',
            'personal_id' => 'owner-1',
            'name' => 'CAD Primary',
            'currency' => 'CAD',
            'amount' => 0,
            'promo_locked_amount' => 0,
            'mode' => 'live',
            'is_locked' => false,
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('balances');
        Schema::dropIfExists('promo_codes');
        Schema::dropIfExists('personals');
        Schema::dropIfExists('promo_code_redemptions');
        Schema::dropIfExists('transactions_history');
        Schema::dropIfExists('exchange_rates');
        Schema::dropIfExists('currencies');

        parent::tearDown();
    }

    public function test_it_converts_ngn_to_cad_before_applying_the_minimum_and_percentage_reward(): void
    {
        DB::table('exchange_rates')->insert([
            'from_currency_id' => 2,
            'to_currency_id' => 1,
            'rate' => 0.0007,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $promo = new PromoCode([
            'owner_type' => 'personal',
            'owner_id' => 'owner-1',
            'reward_type' => 'percent',
            'reward_value' => 10,
            'minimum_spend_amount' => 100,
            'minimum_spend_currency' => 'CAD',
            'reward_balance_id' => 'cad-wallet',
        ]);

        $preview = app(PromoCodeRewardService::class)->previewReward($promo, 150000, 'NGN');

        $this->assertTrue($preview['eligible']);
        $this->assertEqualsWithDelta(105, $preview['qualifying_amount'], 0.001);
        $this->assertEquals(10.50, $preview['reward_amount']);
        $this->assertSame('CAD', $preview['balance']->currency);

        $belowThreshold = app(PromoCodeRewardService::class)->previewReward($promo, 140000, 'NGN');
        $this->assertFalse($belowThreshold['eligible']);
    }

    public function test_it_uses_the_inverse_rate_when_a_direct_currency_rate_is_missing(): void
    {
        DB::table('exchange_rates')->insert([
            'from_currency_id' => 1,
            'to_currency_id' => 2,
            'rate' => 1428.57142857,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $converted = app(PromoCodeRewardService::class)->convertAmount(142857.142857, 'NGN', 'CAD');

        $this->assertEqualsWithDelta(100, $converted, 0.001);
    }

    public function test_it_rejects_currency_conversions_without_a_configured_rate(): void
    {
        $this->expectException(RuntimeException::class);

        app(PromoCodeRewardService::class)->convertAmount(100, 'NGN', 'CAD');
    }

    public function test_reward_is_credited_to_its_selected_wallet_but_reserved_pending_admin_approval(): void
    {
        DB::table('exchange_rates')->insert([
            'from_currency_id' => 2,
            'to_currency_id' => 1,
            'rate' => 0.0007,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $promo = new PromoCode([
            'owner_type' => 'personal',
            'owner_id' => 'owner-1',
            'reward_type' => 'percent',
            'reward_value' => 10,
            'minimum_spend_amount' => 100,
            'minimum_spend_currency' => 'CAD',
            'reward_balance_id' => 'cad-wallet',
        ]);
        $promo->id = 7;
        $transaction = TransactionHistory::create([
            'personal_id' => 'redeemer-1',
            'balance_id' => 'cad-wallet',
            'amount' => 150000,
            'currency' => 'NGN',
            'status' => 'success',
            'reference' => 'transfer-1',
            'promo_fee_waived' => 5,
        ]);

        $redemption = app(PromoCodeRewardService::class)->recordPendingReward(
            $promo,
            $transaction,
            'personal',
            'redeemer-1',
            150000,
            'NGN'
        );

        $balance = Balance::findOrFail('cad-wallet');
        $this->assertSame('pending', $redemption->status);
        $this->assertEquals(10.50, $balance->amount);
        $this->assertEquals(10.50, $balance->promo_locked_amount);
        $this->assertEquals(0, $balance->availableAmount());
        $this->assertSame('pending', $redemption->rewardTransaction->status);
        $this->assertSame('CAD', $redemption->reward_currency);
    }

    public function test_balance_available_amount_excludes_reserved_promo_rewards(): void
    {
        $balance = new Balance([
            'amount' => 150,
            'promo_locked_amount' => 35,
        ]);

        $this->assertEquals(115, $balance->availableAmount());
    }

    public function test_public_promo_rewards_the_redeemer_wallet_and_emails_admins(): void
    {
        Mail::fake();
        config(['mail.admin_email' => 'admin@example.com']);

        DB::table('exchange_rates')->insert([
            'from_currency_id' => 2,
            'to_currency_id' => 1,
            'rate' => 0.0007,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('balances')->insert([
            'id' => 'public-cad-wallet',
            'personal_id' => 'redeemer-1',
            'name' => 'Redeemer CAD',
            'currency' => 'CAD',
            'amount' => 0,
            'promo_locked_amount' => 0,
            'mode' => 'live',
            'is_locked' => false,
        ]);
        DB::table('promo_codes')->insert([
            'id' => 8,
            'code' => 'PUBLIC10',
            'owner_type' => null,
            'owner_id' => null,
            'is_public' => true,
            'reward_type' => 'percent',
            'reward_value' => 10,
            'reward_currency' => 'CAD',
            'minimum_spend_amount' => 100,
            'minimum_spend_currency' => 'CAD',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $promo = PromoCode::findOrFail(8);
        $transaction = TransactionHistory::create([
            'personal_id' => 'redeemer-1',
            'balance_id' => 'public-cad-wallet',
            'amount' => 150000,
            'currency' => 'NGN',
            'status' => 'success',
            'reference' => 'public-transfer-1',
            'promo_fee_waived' => 5,
        ]);

        $redemption = app(PromoCodeRewardService::class)->recordPendingReward(
            $promo,
            $transaction,
            'personal',
            'redeemer-1',
            150000,
            'NGN'
        );

        $balance = Balance::findOrFail('public-cad-wallet');
        $this->assertSame('pending', $redemption->status);
        $this->assertSame('public-cad-wallet', $redemption->reward_balance_id);
        $this->assertEquals(10.50, $balance->amount);
        $this->assertEquals(10.50, $balance->promo_locked_amount);
        Mail::assertSent(PromoCodeUsedMail::class, function (PromoCodeUsedMail $mail) {
            return $mail->hasTo('admin@example.com')
                && $mail->redemption->promo_code_id === 8;
        });
    }

    public function test_an_admin_can_edit_a_public_promo_code(): void
    {
        $promo = PromoCode::create([
            'code' => 'PUBLIC10',
            'owner_type' => null,
            'owner_id' => null,
            'is_public' => true,
            'reward_type' => 'percent',
            'reward_value' => 10,
            'reward_currency' => 'CAD',
            'minimum_spend_amount' => 100,
            'minimum_spend_currency' => 'CAD',
            'status' => 'active',
        ]);

        $request = Request::create('/admin/promo-codes/' . $promo->id, 'PUT', [
            'code_type' => 'public',
            'promo_code' => 'PUBLIC20',
            'reward_type' => 'percent',
            'reward_value' => 20,
            'minimum_spend_amount' => 200,
            'minimum_spend_currency' => 'CAD',
            'reward_currency' => 'CAD',
            'status' => 'inactive',
        ]);

        app(PromoCodeController::class)->update($request, $promo->id);

        $this->assertDatabaseHas('promo_codes', [
            'id' => $promo->id,
            'code' => 'PUBLIC20',
            'is_public' => true,
            'reward_value' => 20,
            'minimum_spend_amount' => 200,
            'status' => 'inactive',
        ]);
    }

    public function test_an_admin_can_edit_an_owner_linked_promo_code(): void
    {
        $owner = Personal::create([
            'email' => 'owner@example.com',
            'firstname' => 'Promo',
            'lastname' => 'Owner',
        ]);
        DB::table('balances')->insert([
            'id' => 'owner-cad-wallet',
            'personal_id' => (string) $owner->id,
            'name' => 'Owner CAD',
            'currency' => 'CAD',
            'amount' => 0,
            'promo_locked_amount' => 0,
            'mode' => 'live',
            'is_locked' => false,
        ]);
        $promo = PromoCode::create([
            'code' => 'OWNER10',
            'owner_type' => 'personal',
            'owner_id' => (string) $owner->id,
            'is_public' => false,
            'reward_type' => 'percent',
            'reward_value' => 10,
            'reward_balance_id' => 'cad-wallet',
            'minimum_spend_amount' => 100,
            'minimum_spend_currency' => 'CAD',
            'status' => 'active',
        ]);

        $request = Request::create('/admin/promo-codes/' . $promo->id, 'PUT', [
            'code_type' => 'owner',
            'promo_code' => 'OWNER25',
            'owner_type' => 'personal',
            'owner_email' => 'owner@example.com',
            'reward_type' => 'fixed',
            'reward_value' => 25,
            'minimum_spend_amount' => 150,
            'minimum_spend_currency' => 'CAD',
            'reward_balance_id' => 'owner-cad-wallet',
            'status' => 'active',
        ]);

        app(PromoCodeController::class)->update($request, $promo->id);

        $this->assertDatabaseHas('promo_codes', [
            'id' => $promo->id,
            'code' => 'OWNER25',
            'is_public' => false,
            'owner_type' => 'personal',
            'owner_id' => (string) $owner->id,
            'reward_type' => 'fixed',
            'reward_value' => 25,
            'reward_balance_id' => 'owner-cad-wallet',
            'minimum_spend_amount' => 150,
        ]);
    }
}
