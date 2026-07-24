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
            $table->decimal('daily_rate', 12, 4)->default(0.0000)->change();
            $table->decimal('hourly_rate', 12, 4)->default(0.0000)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payroll_run_detail', function (Blueprint $table) {
            $table->decimal('daily_rate', 12, 4)->default(null)->change();
            $table->decimal('hourly_rate', 12, 4)->default(null)->change();
        });
    }
};
