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
        Schema::table('payroll_run_detail', function (Blueprint $table) {
            $table->timestamp('released_at')->nullable()->after('breakdown_json');
            $table->unsignedInteger('released_by')->nullable()->after('released_at')->index('idx_payroll_run_detail_released_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payroll_run_detail', function (Blueprint $table) {
            $table->dropIndex('idx_payroll_run_detail_released_by');
            $table->dropColumn(['released_at', 'released_by']);
        });
    }
};
