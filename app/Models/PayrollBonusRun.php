<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayrollBonusRun extends Model
{
    protected $table = 'payroll_bonus_run';

    protected $fillable = [
        'idpayperiod',
        'idtranstype',
        'name',
        'kind',
        'mode',
        'total_amount',
        'headcount',
        'status',
        'created_by',
    ];

    protected $casts = [
        'idpayperiod'  => 'integer',
        'idtranstype'  => 'integer',
        'total_amount' => 'float',
        'headcount'    => 'integer',
        'status'       => 'integer',
        'created_by'   => 'integer',
    ];

    /**
     * The payroll period this bonus run belongs to.
     */
    public function payPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }

    /**
     * The transaction type (e.g. Performance Bonus, 13th Month Pay).
     */
    public function transactionType()
    {
        return $this->belongsTo(TransactionTypes::class, 'idtranstype', 'id');
    }

    /**
     * The individual payroll entries generated for this bonus run.
     * Each entry has source='bonus' and source_ref=this->id.
     */
    public function entries()
    {
        return $this->hasMany(PayrollEntry::class, 'source_ref', 'id')
            ->where('source', 'bonus');
    }

    /**
     * Employee-level details for this bonus run.
     */
    public function details()
    {
        return $this->hasMany(PayrollBonusRunDetail::class, 'idbonusrun', 'id');
    }

    /**
     * The account (HR user) that created this run.
     */
    public function creator()
    {
        return $this->belongsTo(Account::class, 'created_by', 'id');
    }
}
