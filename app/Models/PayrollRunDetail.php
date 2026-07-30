<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollRunDetail extends Model
{
    protected $table = 'payroll_run_detail';

    protected $fillable = [
        'idpayrun',
        'idpayperiod',
        'idacct',
        'salary',
        'daily_rate',
        'hourly_rate',

        // Attendance quantities
        'worked_hrs',
        'late_hrs',
        'ut_hrs',
        'absent_days',
        'leave_days',

        // Earnings
        'basic_pay',
        'ot_pay',
        'night_diff_pay',
        'holiday_pay',
        'leave_pay',
        'adjustments',
        'retro',
        'gross_pay',
        'last_salary',
        'thirteenth_month_prorated',
        'leave_conversion',
        'separation_pay',

        // Deductions
        'late_deduction',
        'undertime_deduction',
        'absent_deduction',
        
        // Statutory
        'sss',
        'sss_wisp',
        'philhealth',
        'pagibig',
        'pagibig_contributable_salary',
        'pagibig_salary_basis',
        'pagibig_ee_rate',
        'pagibig_er_rate',
        'pagibig_ee',
        'pagibig_er',
        'pagibig_total',
        'withholding_tax',

        // Other
        'loans',
        'hdmf_loan',
        'sss_loan',
        'other_deductions',
        'total_deductions',
        'loan_payoff',
        'accountability_deduction',

        // Summary
        'net_pay',
        'breakdown_json',
        'released_at',
        'released_by',
    ];

    protected $casts = [
        'idpayrun' => 'integer',
        'idpayperiod' => 'integer',
        'idacct' => 'integer',
        'salary' => 'decimal:5',
        'daily_rate' => 'decimal:4',
        'hourly_rate' => 'decimal:4',

        'worked_hrs' => 'decimal:2',
        'late_hrs' => 'decimal:2',
        'ut_hrs' => 'decimal:2',
        'absent_days' => 'decimal:2',
        'leave_days' => 'decimal:2',

        'basic_pay' => 'decimal:2',
        'ot_pay' => 'decimal:2',
        'night_diff_pay' => 'decimal:2',
        'holiday_pay' => 'decimal:2',
        'leave_pay' => 'decimal:2',
        'adjustments' => 'decimal:2',
        'retro' => 'decimal:2',
        'gross_pay' => 'decimal:2',
        'last_salary' => 'decimal:2',
        'thirteenth_month_prorated' => 'decimal:2',
        'leave_conversion' => 'decimal:2',
        'separation_pay' => 'decimal:2',

        'late_deduction' => 'decimal:2',
        'undertime_deduction' => 'decimal:2',
        'absent_deduction' => 'decimal:2',

        'sss' => 'decimal:2',
        'sss_wisp' => 'decimal:2',
        'philhealth' => 'decimal:2',
        'pagibig' => 'decimal:2',
        'pagibig_contributable_salary' => 'decimal:2',
        'pagibig_salary_basis' => 'decimal:2',
        'pagibig_ee_rate' => 'decimal:4',
        'pagibig_er_rate' => 'decimal:4',
        'pagibig_ee' => 'decimal:2',
        'pagibig_er' => 'decimal:2',
        'pagibig_total' => 'decimal:2',
        'withholding_tax' => 'decimal:2',

        'loans' => 'decimal:2',
        'hdmf_loan' => 'decimal:2',
        'sss_loan' => 'decimal:2',
        'other_deductions' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'loan_payoff' => 'decimal:2',
        'accountability_deduction' => 'decimal:2',

        'net_pay' => 'decimal:2',
        'breakdown_json' => 'array',
        'released_at' => 'datetime',
        'released_by' => 'integer',
    ];

    /**
     * Get the payroll run header
     */
    public function payrollRun()
    {
        return $this->belongsTo(PayrollRun::class, 'idpayrun', 'id');
    }

    /**
     * Get the account/employee record
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }
}
