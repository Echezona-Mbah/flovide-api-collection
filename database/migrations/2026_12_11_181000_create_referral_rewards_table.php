<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_rewards', function (Blueprint $table) {
            $table->id();
            $table->string('referrer_type', 20);
            $table->string('referrer_id');
            $table->string('referred_type', 20);
            $table->string('referred_id');
            $table->string('trigger_transaction_id')->nullable();
            $table->decimal('reward_amount', 18, 4);
            $table->string('reward_currency', 10);
            $table->string('reward_balance_id')->nullable();
            $table->string('reward_transaction_history_id')->nullable();
            $table->string('status', 20)->default('pending');
            $table->unsignedBigInteger('reviewed_by_admin_id')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['referred_type', 'referred_id']);
            $table->index(['referrer_type', 'referrer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_rewards');
    }
};
