<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PayPeriod extends Model
{
    protected $table = 'payroll_period';

    protected $fillable = [
        'period',
        'period_start',
        'period_end',
        'paydate',
        'month_end',
        'year_end',
        'hascontri',
        'period_type',
        'grace_hour',
        'daysno',
        'headno',
        'tk_process_idacct',
        'tk_process_date',
        'tk_process_status',
        'pay_process_idacct',
        'pay_process_date',
        'pay_process_status',
        'status',
    ];

    public $timestamps = false;

    protected static function boot() {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
}
