<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

            $table->index(['account_type', 'account_id', 'created_at'], 'account_activity_lookup_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_activity_logs');
    }
};
