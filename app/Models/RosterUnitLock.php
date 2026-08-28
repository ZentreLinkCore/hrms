<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RosterUnitLock extends Model
{
    protected $table = 'roster_unit_lock';

    protected $fillable = [
        'idunit',
        'idpayperiod',
        'is_locked',
        'lock_source',
        'locked_by',
        'locked_at',
        'comments'
    ];

    protected $casts = [
        'idunit'      => 'integer',
        'idpayperiod' => 'integer',
        'is_locked'   => 'integer',
        'locked_by'   => 'integer',
        'locked_at'   => 'datetime',
    ];

    /**
     * Get the unit associated with this lock
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'idunit', 'id');
    }

    /**
     * Get the account that performed the lock/unlock
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'locked_by', 'id');
    }

    /**
     * Get the pay period associated with this lock
     */
    public function payPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }
}
