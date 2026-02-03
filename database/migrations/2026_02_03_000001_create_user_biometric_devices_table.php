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
        Schema::create('user_biometric_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('accounts')->cascadeOnDelete();
            $table->string('device_id');
            $table->string('device_name')->nullable();
            $table->enum('device_platform', ['ios', 'android', 'web'])->default('android');
            $table->enum('biometric_type', ['fingerprint', 'face_id', 'iris', 'other'])->default('fingerprint');
            $table->text('public_key')->nullable()->comment('For advanced challenge-response auth');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('registered_at')->useCurrent();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->unique(['user_id', 'device_id'], 'unique_user_device');
            $table->index('device_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_biometric_devices');
    }
};
