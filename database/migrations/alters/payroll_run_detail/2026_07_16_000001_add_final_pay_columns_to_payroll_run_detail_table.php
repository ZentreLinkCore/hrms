<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add final-pay-specific earnings and deduction columns to payroll_run_detail.
     *
     * These columns are populated only when payroll_run.cycle = 'final'.
     * Regular-cycle rows leave them null so no data pollution occurs.
     *
     * Columns added:
     *   Earnings
     *   - last_salary              : unpaid days in final cutoff × daily_rate
     *   - thirteenth_month_prorated: Σ basic this year ÷ 12 (pro-rate)
     *   - leave_conversion         : convertible unused leave balance × daily_rate
     *   - separation_pay           : policy-driven; defaults 0; HR adjusts when applicable
     *
     *   Deductions (final-pay-specific — stored separately from statutory amounts)
     *   - loan_payoff              : full outstanding payroll_loan.balance at separation
     *                                (0.00 until loans.md payroll_loan table is live)
     *   - accountability_deduction : total from GetClearanceAccountabilitiesQuery
     *                                (employee_clearance WHERE status='With Accountability')
     */
    public function up(): void
    {
        Schema::table('payroll_run_detail', function (Blueprint $table) {
            // Final-pay earnings breakdown (after gross_pay column)
            $table->decimal('last_salary', 12, 2)->nullable()->after('gross_pay')
                ->comment('Unpaid days in final cutoff × daily_rate');
            $table->decimal('thirteenth_month_prorated', 12, 2)->nullable()->after('last_salary')
                ->comment('Pro-rated 13th month: Σ basic this year ÷ 12');
            $table->decimal('leave_conversion', 12, 2)->nullable()->after('thirteenth_month_prorated')
                ->comment('Convertible unused leave balance × daily_rate');
            $table->decimal('separation_pay', 12, 2)->nullable()->after('leave_conversion')
                ->comment('Separation pay if applicable; 0 = not applicable');

            // Final-pay deductions (after other_deductions column)
            $table->decimal('loan_payoff', 12, 2)->nullable()->after('other_deductions')
                ->comment('Full outstanding payroll_loan.balance at separation (0 until loans module)');
            $table->decimal('accountability_deduction', 12, 2)->nullable()->after('loan_payoff')
                ->comment('Total from employee_clearance WHERE status=With Accountability');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payroll_run_detail', function (Blueprint $table) {
            $table->dropColumn([
                'last_salary',
                'thirteenth_month_prorated',
                'leave_conversion',
                'separation_pay',
                'loan_payoff',
                'accountability_deduction',
            ]);
        });
    }
};
