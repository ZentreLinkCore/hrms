<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class AnnualPeriod extends Model
{
    protected $table = 'payroll_annual_period';

    protected $fillable = [
        'year',
        'period_start',
        'period_end',
        'paydate_13th',
        'pay_process_status_13th',
        'pay_process_idacct_13th',
        'pay_process_date_13th',
        'paydate_yearend',
        'pay_process_status_yearend',
        'pay_process_idacct_yearend',
        'pay_process_date_yearend',
        'status',
    ];

    protected $casts = [
        'year' => 'integer',
        'pay_process_status_13th' => 'integer',
        'pay_process_idacct_13th' => 'integer',
        'pay_process_date_13th' => 'datetime',
        'pay_process_status_yearend' => 'integer',
        'pay_process_idacct_yearend' => 'integer',
        'pay_process_date_yearend' => 'datetime',
        'status' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
}
