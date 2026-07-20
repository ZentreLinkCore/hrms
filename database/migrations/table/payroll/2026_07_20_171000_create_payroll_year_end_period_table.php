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
        Schema::create('payroll_year_end_period', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->year('year')->unique()->index('idx_year_end_period_year');
            $table->date('period_start');
            $table->date('period_end');
            $table->date('paydate');
            $table->tinyInteger('pay_process_status')->default(0)->comment('0: Open, 1: Closed');
            $table->unsignedInteger('pay_process_idacct')->nullable()->index('idx_year_end_period_processed_by');
            $table->timestamp('pay_process_date')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1: Active, 0: Inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_year_end_period');
    }
};
