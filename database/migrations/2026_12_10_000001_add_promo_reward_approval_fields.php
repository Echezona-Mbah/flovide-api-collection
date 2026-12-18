<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('balances', function (Blueprint $table) {
            $table->decimal('promo_locked_amount', 20, 2)->default(0);
        });

        Schema::table('promo_codes', function (Blueprint $table) {
            $table->decimal('minimum_spend_amount', 18, 4)->nullable();
            $table->string('minimum_spend_currency', 10)->nullable();
            $table->string('reward_balance_id')->nullable();
        });

        Schema::table('promo_code_redemptions', function (Blueprint $table) {
            $table->string('reward_balance_id')->nullable();
            $table->string('reward_transaction_history_id')->nullable();
            $table->string('status')->default('approved');
            $table->unsignedBigInteger('reviewed_by_admin_id')->nullable();
            $table->timestamp('reviewed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('promo_code_redemptions', function (Blueprint $table) {
            $table->dropColumn([
                'reward_balance_id',
                'reward_transaction_history_id',
                'status',
                'reviewed_by_admin_id',
                'reviewed_at',
            ]);
        });

        Schema::table('promo_codes', function (Blueprint $table) {
            $table->dropColumn([
                'minimum_spend_amount',
                'minimum_spend_currency',
                'reward_balance_id',
            ]);
        });

        Schema::table('balances', function (Blueprint $table) {
            $table->dropColumn('promo_locked_amount');
        });
    }
};
