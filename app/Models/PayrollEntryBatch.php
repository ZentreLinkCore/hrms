<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollEntryBatch extends Model
{
    protected $table = 'payroll_entry_batch';

    protected $fillable = [
        'idpayperiod',
        'filename',
        'total_rows',
        'posted_rows',
        'valid_rows_count',
        'invalid_rows_count',
        'total_amount',
        'status',
        'created_by',
    ];

    protected $casts = [
        'idpayperiod'        => 'integer',
        'total_rows'         => 'integer',
        'posted_rows'        => 'integer',
        'valid_rows_count'   => 'integer',
        'invalid_rows_count' => 'integer',
        'total_amount'       => 'float',
        'created_by'         => 'integer',
    ];

    public function payPeriod()
    {
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(AccountDetailVW::class, 'created_by', 'id');
    }

    public function entries()
    {
        return $this->hasMany(PayrollEntry::class, 'source_ref', 'id')
            ->where('source', 'batch');
    }
}
