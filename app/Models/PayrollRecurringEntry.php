<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollRecurringEntry extends Model
{
    protected $table = 'payroll_recurring_entry';

    protected $fillable = [
        'idacct',
        'idtranstype',
        'kind',
        'amount',
        'frequency',
        'start_period',
        'end_period',
        'active',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'idacct'       => 'integer',
        'idtranstype'  => 'integer',
        'amount'       => 'float',
        'start_period' => 'integer',
        'end_period'   => 'integer',
        'active'       => 'integer',
        'created_by'   => 'integer',
    ];

    /**
     * Account / Employee relationship.
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }

    /**
     * Transaction type relationship.
     */
    public function transactionType()
    {
        return $this->belongsTo(TransactionTypes::class, 'idtranstype', 'id');
    }

    /**
     * Start pay period relationship.
     */
    public function startPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'start_period', 'id');
    }

    /**
     * End pay period relationship.
     */
    public function endPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'end_period', 'id');
    }

    /**
     * Creator relationship.
     */
    public function creator()
    {
        return $this->belongsTo(Account::class, 'created_by', 'id');
    }
}
