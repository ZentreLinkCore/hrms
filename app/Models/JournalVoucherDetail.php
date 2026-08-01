<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalVoucherDetail extends Model
{
    protected $table = 'journal_voucher_detail';

    protected $fillable = [
        'idjv',
        'coaid',
        'sapid',
        'account_code',
        'sap_code',
        'account_desc',
        'account_type',
        'debit_amount',
        'credit_amount',
        'cost_center',
        'remarks',
    ];

    protected $casts = [
        'debit_amount' => 'float',
        'credit_amount' => 'float',
    ];

    /**
     * Parent JV Header.
     */
    public function header()
    {
        return $this->belongsTo(JournalVoucherHeader::class, 'idjv', 'id');
    }

    /**
     * Chart of Account mapping.
     */
    public function chartOfAccount()
    {
        return $this->belongsTo(ChartofAccount::class, 'coaid', 'id');
    }

    /**
     * SAP GL Code mapping.
     */
    public function sapCode()
    {
        return $this->belongsTo(SAPCodes::class, 'sapid', 'id');
    }
}
