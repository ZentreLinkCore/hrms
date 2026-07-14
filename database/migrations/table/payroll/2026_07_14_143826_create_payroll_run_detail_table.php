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
        Schema::create('payroll_run_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idpayrun')->index('idx_payroll_run_detail_idpayrun');
            $table->unsignedBigInteger('idpayperiod')->index('idx_payroll_run_detail_idpayperiod');
            $table->unsignedInteger('idacct')->index('idx_payroll_run_detail_idacct');
            $table->decimal('daily_rate', 12, 4);
            $table->decimal('hourly_rate', 12, 4);

            // Earnings
            $table->decimal('basic_pay', 12, 2)->default(0.00);
            $table->decimal('ot_pay', 12, 2)->default(0.00);
            $table->decimal('night_diff_pay', 12, 2)->default(0.00);
            $table->decimal('holiday_pay', 12, 2)->default(0.00);
            $table->decimal('leave_pay', 12, 2)->default(0.00);
            $table->decimal('adjustments', 12, 2)->default(0.00);
            $table->decimal('gross_pay', 12, 2)->default(0.00);

            // Attendance Deductions
            $table->decimal('late_deduction', 12, 2)->default(0.00);
            $table->decimal('undertime_deduction', 12, 2)->default(0.00);
            $table->decimal('absent_deduction', 12, 2)->default(0.00);

            // Statutory Deductions
            $table->decimal('sss', 12, 2)->default(0.00);
            $table->decimal('philhealth', 12, 2)->default(0.00);
            $table->decimal('pagibig', 12, 2)->default(0.00);
            $table->decimal('withholding_tax', 12, 2)->default(0.00);

            // Other Deductions
            $table->decimal('loans', 12, 2)->default(0.00);
            $table->decimal('other_deductions', 12, 2)->default(0.00);
            $table->decimal('total_deductions', 12, 2)->default(0.00);

            // Result
            $table->decimal('net_pay', 12, 2)->default(0.00);
            $table->json('breakdown_json')->nullable();
            $table->timestamps();

            $table->unique(['idpayrun', 'idacct'], 'uq_payroll_run_detail_run_acct');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_run_detail');
    }
};
