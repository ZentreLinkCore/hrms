<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollEntry extends Model
{
    protected $table = 'payroll_entry';

    protected $fillable = [
        'idacct',
        'idpayperiod',
        'description',
        'kind',
        'source',
        'source_ref',
        'idtranstype',
        'amount',
        'taxable',
        'remarks',
        'status',
        'created_by',
    ];

    protected $casts = [
        'idacct'      => 'integer',
        'idpayperiod' => 'integer',
        'source_ref'  => 'integer',
        'idtranstype' => 'integer',
        'amount'      => 'float',
        'taxable'     => 'boolean',
        'status'      => 'integer',
        'created_by'  => 'integer',
    ];

    public function account()
    {
        return $this->belongsTo(AccountDetailVW::class, 'idacct', 'id');
    }

    public function payPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }
}
