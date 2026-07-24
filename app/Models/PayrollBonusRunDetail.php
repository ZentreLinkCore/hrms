<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollBonusRunDetail extends Model
{
    protected $table = 'payroll_bonus_run_detail';

    protected $fillable = [
        'idbonusrun',
        'idacct',
        'idpayperiod',
        'idtranstype',
        'gross_amount',
        'taxable_amount',
        'tax_amount',
        'net_amount',
        'status',
    ];

    protected $casts = [
        'idbonusrun'     => 'integer',
        'idacct'         => 'integer',
        'idpayperiod'    => 'integer',
        'idtranstype'    => 'integer',
        'gross_amount'   => 'float',
        'taxable_amount' => 'float',
        'tax_amount'     => 'float',
        'net_amount'     => 'float',
        'status'         => 'integer',
    ];

    /**
     * Parent bonus run header.
     */
    public function bonusRun()
    {
        return $this->belongsTo(PayrollBonusRun::class, 'idbonusrun', 'id');
    }

    /**
     * Employee account.
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }

    /**
     * Pay period.
     */
    public function payPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }

    /**
     * Transaction type.
     */
    public function transactionType()
    {
        return $this->belongsTo(TransactionTypes::class, 'idtranstype', 'id');
    }
}
