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

    public static function current_payperiod($req = array()) {
        
        $payperiod = self::where('status', 0)->first();
        
        if(isset($req['idperiod']) && $req['idperiod'] && empty($req['prev']) && empty($req['next'])) {
            $payperiod = self::where('id', $req['idperiod'])->first();
        }
        
        if (isset($req['prev'])) {
            $payperiod = self::where('id', '<', $req['idperiod'])
                ->orderBy('id', 'desc')
                ->first();            
        } elseif (isset($req['next'])) {
            $payperiod = self::where('id', '>', $req['idperiod'])
                ->orderBy('id', 'asc')
                ->first();
        }

        return $payperiod;
    }
}
