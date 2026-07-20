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
        Schema::create('payroll_annual_period', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->year('year')->unique()->index('idx_annual_period_year');
            $table->date('period_start');
            $table->date('period_end');

            // 13th Month Pay Period Tracking
            $table->date('paydate_13th')->nullable();
            $table->tinyInteger('pay_process_status_13th')->default(0)->comment('0: Open, 1: Closed');
            $table->unsignedInteger('pay_process_idacct_13th')->nullable()->index('idx_annual_period_13th_processed_by');
            $table->timestamp('pay_process_date_13th')->nullable();

            // Year-End Tax Annualization Tracking
            $table->date('paydate_yearend')->nullable();
            $table->tinyInteger('pay_process_status_yearend')->default(0)->comment('0: Open, 1: Closed');
            $table->unsignedInteger('pay_process_idacct_yearend')->nullable()->index('idx_annual_period_yearend_processed_by');
            $table->timestamp('pay_process_date_yearend')->nullable();

            $table->tinyInteger('status')->default(1)->comment('1: Active, 0: Inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_annual_period');
    }
};
