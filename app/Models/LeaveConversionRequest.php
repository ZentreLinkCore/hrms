<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveConversionRequest extends Model
{
    protected $table = 'leave_conversion_requests';

    protected $fillable = [
        'idacct',
        'idleave',
        'credits_to_convert',
        'daily_rate',
        'gross_amount',
        'deductions',
        'net_amount',
        'remarks',
        'status',
        'approved_by',
        'admin_remarks',
        'payment_date',
    ];

    protected $casts = [
        'credits_to_convert' => 'decimal:2',
        'daily_rate' => 'decimal:2',
        'gross_amount' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct');
    }

    public function leave()
    {
        return $this->belongsTo(Leave::class, 'idleave');
    }
}
