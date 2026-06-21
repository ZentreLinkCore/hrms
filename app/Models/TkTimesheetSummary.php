<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkTimesheetSummary extends Model
{
    protected $table = 'tk_timesheet_summary';

    protected $fillable = [
        'idpayperiod',
        'idacct',
        'reg_hrs',
        'worked_hrs',
        'ot_hrs',
        'late_hrs',
        'ut_hrs',
        'leaves',
        'absents',
        'is_locked'
    ];

    protected $casts = [
        'reg_hrs' => 'decimal:2',
        'worked_hrs' => 'decimal:2',
        'ot_hrs' => 'decimal:2',
        'late_hrs' => 'decimal:2',
        'ut_hrs' => 'decimal:2',
        'leaves' => 'decimal:2',
        'absents' => 'decimal:2',
        'is_locked' => 'integer'
    ];

    /**
     * Get the account associated with the summary
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }

    /**
     * Get the pay period associated with the summary
     */
    public function payPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }
}
