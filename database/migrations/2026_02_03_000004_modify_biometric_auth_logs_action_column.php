<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify enum to include attendance actions
        DB::statement("ALTER TABLE `biometric_auth_logs` MODIFY COLUMN `action` ENUM('register', 'login_success', 'login_failed', 'revoke', 'attendance_time_in', 'attendance_time_out') DEFAULT 'login_success'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `biometric_auth_logs` MODIFY COLUMN `action` ENUM('register', 'login_success', 'login_failed', 'revoke') DEFAULT 'login_success'");
    }
};
