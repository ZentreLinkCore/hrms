<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollRun extends Model
{
    protected $table = 'payroll_run';

    protected $fillable = [
        'idpayperiod',
        'cycle',
        'status',
        'headcount',
        'total_gross',
        'total_net',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'idpayperiod' => 'integer',
        'status' => 'integer',
        'headcount' => 'integer',
        'total_gross' => 'decimal:2',
        'total_net' => 'decimal:2',
        'processed_by' => 'integer',
        'processed_at' => 'datetime',
    ];

    /**
     * Get the pay period associated with this run
     */
    public function payPeriod()
    {
        if ($this->cycle === '13th') {
            return $this->belongsTo(ThirteenthMonthPeriod::class, 'idpayperiod', 'id');
        }
        if ($this->cycle === 'year_end') {
            return $this->belongsTo(YearEndPeriod::class, 'idpayperiod', 'id');
        }
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }

    /**
     * Get details for this payroll run
     */
    public function details()
    {
        return $this->hasMany(PayrollRunDetail::class, 'idpayrun', 'id');
    }
}
