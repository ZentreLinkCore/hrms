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
        Schema::create('biometric_auth_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('accounts')->cascadeOnDelete();
            $table->string('device_id');
            $table->enum('action', ['register', 'login_success', 'login_failed', 'revoke'])->default('login_success');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('location')->nullable()->comment('Geo-location if available');
            $table->string('failure_reason')->nullable()->comment('Reason for failed attempts');
            $table->timestamp('created_at')->useCurrent();

            // Indexes
            $table->index('user_id');
            $table->index('device_id');
            $table->index('action');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biometric_auth_logs');
    }
};
