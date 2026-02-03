<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_biometric_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('accounts')->cascadeOnDelete();
            $table->boolean('biometric_enabled')->default(false);
            $table->unsignedTinyInteger('max_devices')->default(3)->comment('Max devices allowed per user');
            $table->unsignedSmallInteger('require_password_days')->default(30)->comment('Force password auth after X days');
            $table->timestamp('last_password_auth_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_biometric_settings');
    }
};
