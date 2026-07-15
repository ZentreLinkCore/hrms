<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TkFinalPayAudit extends Model
{
    use SoftDeletes;

    protected $table = 'tk_final_pay_audits';

    protected $fillable = [
        'account_id',
        'status',
        'separation_type',
        'effective_date',
        'daily_rate',
        'attendance_verified',
        'leave_balances_verified',
        'missing_logs_resolved',
        'payroll_adjustments_reviewed',
        'employee_cleared',
        'ready_for_endorsement',
    ];

    protected $casts = [
        'id' => 'integer',
        'account_id' => 'integer',
        'effective_date' => 'date:Y-m-d',
        'daily_rate' => 'float',
        'attendance_verified' => 'boolean',
        'leave_balances_verified' => 'boolean',
        'missing_logs_resolved' => 'boolean',
        'payroll_adjustments_reviewed' => 'boolean',
        'employee_cleared' => 'boolean',
        'ready_for_endorsement' => 'boolean',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id', 'id');
    }
}
