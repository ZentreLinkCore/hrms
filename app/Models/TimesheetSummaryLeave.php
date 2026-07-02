<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Normalized per-leave-type breakdown for a processed timesheet period.
 * One row per (employee, pay period, leave type, is_carryover flag).
 */
class TimesheetSummaryLeave extends Model
{
    protected $table = 'timesheet_summary_leaves';

    protected $fillable = [
        'idacct',
        'idpayperiod',
        'idleave',
        'leave_alias',
        'leave_type',
        'days',
        'is_carryover',
    ];

    protected $casts = [
        'days'        => 'decimal:2',
        'is_carryover' => 'integer',
    ];

    /**
     * The account (employee) this leave summary belongs to.
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }

    /**
     * The pay period this leave summary belongs to.
     */
    public function payPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }

    /**
     * The leave type definition.
     */
    public function leaveType()
    {
        return $this->belongsTo(Leave::class, 'idleave', 'id');
    }
}
