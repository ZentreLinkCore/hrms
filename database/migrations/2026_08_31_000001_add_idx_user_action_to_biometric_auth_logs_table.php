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
        Schema::table('biometric_auth_logs', function (Blueprint $table) {
            $table->index(['user_id', 'action'], 'idx_user_action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('biometric_auth_logs', function (Blueprint $table) {
            $table->dropIndex('idx_user_action');
        });
    }
};
