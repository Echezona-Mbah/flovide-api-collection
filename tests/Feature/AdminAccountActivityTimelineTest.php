<?php

namespace Tests\Feature;

use App\Models\Personal;
use App\Services\AccountActivityLogger;
use App\Services\AdminAccountActivityTimelineService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminAccountActivityTimelineTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('account_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('account_type', 20);
            $table->string('account_id', 64);
            $table->string('actor_type', 20)->nullable();
            $table->string('actor_id', 64)->nullable();
            $table->string('event', 60);
            $table->string('description');
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('login_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('personal_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('device')->nullable();
            $table->string('browser')->nullable();
            $table->string('os')->nullable();
            $table->string('location')->nullable();
            $table->timestamp('login_time');
            $table->timestamps();
        });

        Schema::create('transactions_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('personal_id')->nullable();
            $table->string('type')->nullable();
            $table->string('method')->nullable();
            $table->string('transaction_type')->nullable();
            $table->boolean('api_source')->default(false);
            $table->string('status')->nullable();
            $table->decimal('amount', 15, 2)->nullable();
            $table->string('currency')->nullable();
            $table->string('reference')->nullable();
            $table->string('mode')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('transactions_history');
        Schema::dropIfExists('login_activities');
        Schema::dropIfExists('account_activity_logs');

        parent::tearDown();
    }

    public function test_it_merges_profile_changes_sign_ins_and_transactions_in_time_order(): void
    {
        DB::table('account_activity_logs')->insert([
            'account_type' => 'personal',
            'account_id' => '42',
            'actor_type' => 'admin',
            'actor_id' => '7',
            'event' => 'profile_updated',
            'description' => 'Updated profile information',
            'metadata' => json_encode(['changed_fields' => ['email']]),
            'created_at' => '2026-01-03 12:00:00',
            'updated_at' => '2026-01-03 12:00:00',
        ]);

        DB::table('login_activities')->insert([
            'user_id' => 42,
            'personal_id' => 42,
            'ip_address' => '192.0.2.10',
            'device' => 'Desktop',
            'browser' => 'Browser',
            'os' => 'Windows',
            'location' => 'Example City',
            'login_time' => '2026-01-02 12:00:00',
            'created_at' => '2026-01-02 12:00:00',
            'updated_at' => '2026-01-02 12:00:00',
        ]);

        DB::table('transactions_history')->insert([
            'personal_id' => 42,
            'type' => 'credit',
            'method' => 'transfer',
            'status' => 'success',
            'amount' => 125.50,
            'currency' => 'CAD',
            'reference' => 'txn-42',
            'mode' => 'live',
            'created_at' => '2026-01-01 12:00:00',
            'updated_at' => '2026-01-01 12:00:00',
        ]);

        $timeline = app(AdminAccountActivityTimelineService::class)
            ->forAccount('personal', 42);

        $this->assertSame(
            ['Profile updated', 'Successful sign-in', 'Credit'],
            $timeline->pluck('title')->all()
        );
        $this->assertSame('Admin #7', $timeline[0]['actor']);
        $this->assertSame('Email', $timeline[0]['details'][0]['value']);
        $this->assertSame('192.0.2.10', $timeline[1]['ip_address']);
        $this->assertSame('125.50', $timeline[2]['amount']);
        $this->assertSame('CAD', $timeline[2]['currency']);
    }

    public function test_it_records_changed_field_names_without_storing_field_values(): void
    {
        $account = new Personal();
        $account->setRawAttributes([
            'id' => 42,
            'email' => 'old@example.com',
            'transaction_pin' => '1234',
        ], true);
        $account->setAttribute('email', 'new@example.com');
        $account->setAttribute('transaction_pin', '9876');
        $account->syncChanges();

        app(AccountActivityLogger::class)->recordModelChanges($account);

        $activity = DB::table('account_activity_logs')->first();
        $metadata = json_decode($activity->metadata, true);

        $this->assertSame('security_updated', $activity->event);
        $this->assertSame(['email', 'transaction_pin'], $metadata['changed_fields']);
        $this->assertStringNotContainsString('9876', $activity->metadata);
        $this->assertStringNotContainsString('new@example.com', $activity->metadata);
    }
}
