<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds register-style breakdown columns to the payroll summary snapshot:
     *  - salary            : monthly gross salary at time of processing
     *  - worked/late/ut hrs, absent/leave days : attendance quantities behind the amounts
     *  - sss_wisp          : SSS WISP (MPF) employee share, split out from sss
     *  - hdmf_loan/sss_loan: loan amortizations, split out from the aggregate loans column
     */
    public function up(): void
    {
        Schema::table('payroll_run_detail', function (Blueprint $table) {
            // Monthly salary snapshot
            $table->decimal('salary', 15, 5)->default(0.00)->after('idacct');

            // Attendance quantities (mirror timesheet_summary at process time)
            $table->decimal('worked_hrs', 10, 2)->default(0.00)->after('hourly_rate');
            $table->decimal('late_hrs', 10, 2)->default(0.00)->after('worked_hrs');
            $table->decimal('ut_hrs', 10, 2)->default(0.00)->after('late_hrs');
            $table->decimal('absent_days', 10, 2)->default(0.00)->after('ut_hrs');
            $table->decimal('leave_days', 10, 2)->default(0.00)->after('absent_days');

            // Statutory split: WISP (MPF) employee share carved out of SSS
            $table->decimal('sss_wisp', 12, 2)->default(0.00)->after('sss');

            // Loan split: HDMF (Pag-IBIG) loan and SSS salary loan amortizations
            $table->decimal('hdmf_loan', 12, 2)->default(0.00)->after('loans');
            $table->decimal('sss_loan', 12, 2)->default(0.00)->after('hdmf_loan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payroll_run_detail', function (Blueprint $table) {
            $table->dropColumn([
                'salary',
                'worked_hrs',
                'late_hrs',
                'ut_hrs',
                'absent_days',
                'leave_days',
                'sss_wisp',
                'hdmf_loan',
                'sss_loan',
            ]);
        });
    }
};
