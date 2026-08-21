<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Demo seed data has been moved to Database\Seeders\Biometric\BiometricDeviceSeeder
     * so it does not reach every `migrate` run on every environment.
     */
    public function up(): void
    {
        if (!Schema::hasTable('biometric_devices')) {
            Schema::create('biometric_devices', function (Blueprint $table) {
                $table->id();
                $table->string('location')->index('idx_biometric_devices_location');
                $table->string('serial_no')->unique()->index('idx_biometric_devices_serial_no');
                $table->string('status')->default('online')->index('idx_biometric_devices_status');
                $table->timestamp('last_update')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biometric_devices');
    }
};
