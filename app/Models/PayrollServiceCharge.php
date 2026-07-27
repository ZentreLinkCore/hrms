<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollServiceCharge extends Model
{
    protected $table = 'payroll_service_charge';

    protected $fillable = [
        'idpayperiod',
        'idtranstype',
        'pool_amount',
        'method',
        'total_weight',
        'total_workhours',
        'sc_hourly_rate',
        'headcount',
        'status',
        'created_by',
    ];

    protected $casts = [
        'idpayperiod'     => 'integer',
        'idtranstype'     => 'integer',
        'pool_amount'     => 'float',
        'total_weight'    => 'float',
        'total_workhours' => 'float',
        'sc_hourly_rate'  => 'float',
        'headcount'       => 'integer',
        'status'       => 'integer',
        'created_by'   => 'integer',
    ];

    /**
     * The payroll period this service-charge pool belongs to.
     */
    public function payPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }

    /**
     * The earning transaction type the shares are posted under.
     */
    public function transactionType()
    {
        return $this->belongsTo(TransactionTypes::class, 'idtranstype', 'id');
    }

    /**
     * Per-employee audit shares for this pool.
     */
    public function shares()
    {
        return $this->hasMany(PayrollServiceChargeShare::class, 'idsvcharge', 'id');
    }

    /**
     * The payroll entries produced by this pool (source='service_charge').
     */
    public function entries()
    {
        return $this->hasMany(PayrollEntry::class, 'source_ref', 'id')
            ->where('source', 'service_charge');
    }

    /**
     * The account (HR/Payroll user) that created this pool.
     */
    public function creator()
    {
        return $this->belongsTo(Account::class, 'created_by', 'id');
    }
}
