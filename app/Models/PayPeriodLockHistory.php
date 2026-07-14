<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayPeriodLockHistory extends Model
{
    protected $table = 'pay_period_lock_history';

    protected $fillable = [
        'idpayperiod',
        'action',
        'comments',
        'created_by'
    ];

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
