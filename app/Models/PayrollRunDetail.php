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
        'daily_rate',
        'hourly_rate',
        
        // Earnings
        'basic_pay',
        'ot_pay',
        'night_diff_pay',
        'holiday_pay',
        'leave_pay',
        'adjustments',
        'gross_pay',

        // Deductions
        'late_deduction',
        'undertime_deduction',
        'absent_deduction',
        
        // Statutory
        'sss',
        'philhealth',
        'pagibig',
        'withholding_tax',

        // Other
        'loans',
        'other_deductions',
        'total_deductions',

        // Summary
        'net_pay',
        'breakdown_json',
    ];

    protected $casts = [
        'idpayrun' => 'integer',
        'idpayperiod' => 'integer',
        'idacct' => 'integer',
        'daily_rate' => 'decimal:4',
        'hourly_rate' => 'decimal:4',
        
        'basic_pay' => 'decimal:2',
        'ot_pay' => 'decimal:2',
        'night_diff_pay' => 'decimal:2',
        'holiday_pay' => 'decimal:2',
        'leave_pay' => 'decimal:2',
        'adjustments' => 'decimal:2',
        'gross_pay' => 'decimal:2',

        'late_deduction' => 'decimal:2',
        'undertime_deduction' => 'decimal:2',
        'absent_deduction' => 'decimal:2',

        'sss' => 'decimal:2',
        'philhealth' => 'decimal:2',
        'pagibig' => 'decimal:2',
        'withholding_tax' => 'decimal:2',

        'loans' => 'decimal:2',
        'other_deductions' => 'decimal:2',
        'total_deductions' => 'decimal:2',

        'net_pay' => 'decimal:2',
        'breakdown_json' => 'array',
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
