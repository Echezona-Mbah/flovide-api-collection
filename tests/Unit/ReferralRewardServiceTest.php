<?php

namespace Tests\Unit;

use App\Http\Controllers\Admin\ReferralRewardController;
use App\Mail\ReferralCodeUsedMail;
use App\Models\Admin;
use App\Models\Balance;
use App\Models\Personal;
use App\Models\ReferralReward;
use App\Models\TransactionHistory;
use App\Models\User;
use App\Services\ReferralBonusService;
use App\Services\ReferralCodeUsageNotifier;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ReferralRewardServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('personals', function (Blueprint $table) {
            $table->id();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('email')->nullable();
            $table->string('referral_code')->nullable();
            $table->unsignedBigInteger('referred_by')->nullable();
            $table->timestamp('referral_bonus_notified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('business_name')->nullable();
            $table->string('email')->nullable();
            $table->string('referral_code')->nullable();
            $table->unsignedBigInteger('referred_by')->nullable();
            $table->timestamp('referral_bonus_notified_at')->nullable();
            $table->timestamps();
        });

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

        Schema::create('transactions_history', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('personal_id')->nullable();
            $table->string('user_id')->nullable();
            $table->decimal('amount', 20, 2)->nullable();
            $table->string('currency')->nullable();
            $table->string('status')->nullable();
            $table->string('balance_id')->nullable();
            $table->string('type')->nullable();
            $table->string('method')->nullable();
            $table->string('payment_provider')->nullable();
            $table->string('transaction_type')->nullable();
            $table->string('reference')->nullable();
            $table->string('sender')->nullable();
            $table->string('recipient_account_name')->nullable();
            $table->string('mode')->nullable();
            $table->timestamps();
        });

        Schema::create('balances', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('personal_id')->nullable();
            $table->string('user_id')->nullable();
            $table->string('name')->nullable();
            $table->string('currency');
            $table->decimal('amount', 20, 2)->default(0);
            $table->string('mode')->default('live');
            $table->boolean('is_locked')->default(false);
            $table->timestamps();
        });

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->timestamps();
        });

        Schema::create('referral_rewards', function (Blueprint $table) {
            $table->id();
            $table->string('referrer_type');
            $table->string('referrer_id');
            $table->string('referred_type');
            $table->string('referred_id');
            $table->string('trigger_transaction_id')->nullable();
            $table->decimal('reward_amount', 18, 4);
            $table->string('reward_currency', 10);
            $table->string('reward_balance_id')->nullable();
            $table->string('reward_transaction_history_id')->nullable();
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('reviewed_by_admin_id')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->unique(['referred_type', 'referred_id']);
        });

        Schema::create('admin_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('title');
            $table->text('body');
            $table->json('data')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        config([
            'referral.bonus_trigger_amount_personal' => 100,
            'referral.bonus_reward_amount_personal' => 10,
            'referral.bonus_trigger_currency' => 'CAD',
            'referral.trigger_mode' => 'single',
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('admin_notifications');
        Schema::dropIfExists('admins');
        Schema::dropIfExists('balances');
        Schema::dropIfExists('referral_rewards');
        Schema::dropIfExists('transactions_history');
        Schema::dropIfExists('exchange_rates');
        Schema::dropIfExists('currencies');
        Schema::dropIfExists('users');
        Schema::dropIfExists('personals');

        parent::tearDown();
    }

    public function test_it_creates_a_pending_referral_reward_when_the_threshold_is_reached(): void
    {
        $referrer = Personal::create([
            'firstname' => 'Referrer',
            'lastname' => 'Owner',
            'email' => 'referrer@example.com',
        ]);
        $referred = Personal::create([
            'firstname' => 'Referred',
            'lastname' => 'User',
            'email' => 'referred@example.com',
            'referred_by' => $referrer->id,
        ]);
        $transaction = TransactionHistory::create([
            'personal_id' => $referred->id,
            'amount' => 100,
            'currency' => 'CAD',
            'status' => 'success',
        ]);

        app(ReferralBonusService::class)->checkAndNotify($referred->fresh(), $transaction);

        $reward = ReferralReward::firstOrFail();

        $this->assertSame('pending', $reward->status);
        $this->assertSame('personal', $reward->referrer_type);
        $this->assertSame((string) $referrer->id, $reward->referrer_id);
        $this->assertEquals(10, $reward->reward_amount);
        $this->assertSame('CAD', $reward->reward_currency);
        $this->assertNotNull($referred->fresh()->referral_bonus_notified_at);
        $this->assertDatabaseCount('admin_notifications', 1);
    }

    public function test_admin_can_approve_a_reward_to_the_referrer_wallet(): void
    {
        $referrer = Personal::create([
            'firstname' => 'Referrer',
            'lastname' => 'Owner',
            'email' => 'referrer@example.com',
        ]);
        $referred = Personal::create([
            'firstname' => 'Referred',
            'lastname' => 'User',
            'email' => 'referred@example.com',
            'referred_by' => $referrer->id,
        ]);
        $balance = Balance::create([
            'id' => 'referrer-cad',
            'personal_id' => $referrer->id,
            'name' => 'CAD Wallet',
            'currency' => 'CAD',
            'amount' => 50,
            'mode' => 'live',
            'is_locked' => false,
        ]);
        $reward = ReferralReward::create([
            'referrer_type' => 'personal',
            'referrer_id' => (string) $referrer->id,
            'referred_type' => 'personal',
            'referred_id' => (string) $referred->id,
            'reward_amount' => 10,
            'reward_currency' => 'CAD',
            'status' => 'pending',
        ]);
        $admin = Admin::create(['email' => 'admin@example.com']);
        Auth::guard('admin')->setUser($admin);

        $response = app(ReferralRewardController::class)->approve(
            Request::create('/admin/referral-rewards/approve', 'POST', [
                'reward_balance_id' => $balance->id,
            ]),
            $reward->id
        );

        $this->assertSame('Referral reward approved and added to the referrer wallet.', session('success'));
        $this->assertEquals(60, $balance->fresh()->amount);
        $this->assertSame('approved', $reward->fresh()->status);
        $this->assertSame($balance->id, $reward->fresh()->reward_balance_id);
        $this->assertDatabaseHas('transactions_history', [
            'personal_id' => (string) $referrer->id,
            'transaction_type' => 'referral_reward',
            'status' => 'success',
        ]);
    }

    public function test_admin_receives_an_email_when_a_referral_code_is_used_at_signup(): void
    {
        Mail::fake();
        config(['mail.admin_email' => 'referrals@example.com']);

        $referrer = Personal::create([
            'firstname' => 'Referrer',
            'lastname' => 'Owner',
            'email' => 'referrer@example.com',
            'referral_code' => 'REFER123',
        ]);
        $referred = Personal::create([
            'firstname' => 'New',
            'lastname' => 'Member',
            'email' => 'new@example.com',
            'referred_by' => $referrer->id,
        ]);

        app(ReferralCodeUsageNotifier::class)->notifyForRegistration($referred);

        Mail::assertSent(ReferralCodeUsedMail::class, function (ReferralCodeUsedMail $mail) use ($referrer, $referred) {
            return $mail->hasTo('referrals@example.com')
                && $mail->referrer->is($referrer)
                && $mail->referredAccount->is($referred)
                && $mail->accountType === 'personal';
        });

        $businessReferrer = User::create([
            'firstname' => 'Business',
            'lastname' => 'Referrer',
            'email' => 'business-referrer@example.com',
            'referral_code' => 'BIZ123',
        ]);
        $businessReferred = User::create([
            'firstname' => 'Business',
            'lastname' => 'Signup',
            'email' => 'business-new@example.com',
            'referred_by' => $businessReferrer->id,
        ]);

        app(ReferralCodeUsageNotifier::class)->notifyForRegistration($businessReferred);

        Mail::assertSent(ReferralCodeUsedMail::class, function (ReferralCodeUsedMail $mail) use ($businessReferrer, $businessReferred) {
            return $mail->hasTo('referrals@example.com')
                && $mail->referrer->is($businessReferrer)
                && $mail->referredAccount->is($businessReferred)
                && $mail->accountType === 'business';
        });
    }
}
