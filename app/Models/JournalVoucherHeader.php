<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalVoucherHeader extends Model
{
    protected $table = 'journal_voucher_header';

    protected $fillable = [
        'jv_number',
        'idpayrun',
        'idpayperiod',
        'posting_date',
        'document_date',
        'reference',
        'total_debit',
        'total_credit',
        'status',
        'created_by',
    ];

    protected $casts = [
        'total_debit' => 'float',
        'total_credit' => 'float',
        'status' => 'integer',
        'posting_date' => 'date:Y-m-d',
        'document_date' => 'date:Y-m-d',
    ];

    /**
     * Relationship with JV Detail line items.
     */
    public function details()
    {
        return $this->hasMany(JournalVoucherDetail::class, 'idjv', 'id');
    }

    /**
     * Relationship with Payroll Run.
     */
    public function payRun()
    {
        return $this->belongsTo(PayrollRun::class, 'idpayrun', 'id');
    }

    /**
     * Relationship with Pay Period.
     */
    public function payPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }
}
