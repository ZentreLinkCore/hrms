<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkPeriodLockHistory extends Model
{
    protected $table = 'tk_period_lock_history';

    protected $fillable = [
        'idpayperiod',
        'idunit',
        'action',
        'comments',
        'created_by'
    ];

    /**
     * Get the unit associated with this lock history entry
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'idunit', 'id');
    }

    /**
     * Get the account that performed the action
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'created_by', 'id');
    }

    /**
     * Get the pay period associated with the lock history
     */
    public function payPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }
}
