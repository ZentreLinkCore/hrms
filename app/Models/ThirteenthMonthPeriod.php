<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class ThirteenthMonthPeriod extends Model
{
    protected $table = 'payroll_13th_month_period';

    protected $fillable = [
        'year',
        'period_start',
        'period_end',
        'paydate',
        'pay_process_status',
        'pay_process_idacct',
        'pay_process_date',
        'status',
    ];

    protected $casts = [
        'year' => 'integer',
        'pay_process_status' => 'integer',
        'pay_process_idacct' => 'integer',
        'pay_process_date' => 'datetime',
        'status' => 'integer',
    ];

    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
}
