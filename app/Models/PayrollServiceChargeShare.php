<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollServiceChargeShare extends Model
{
    protected $table = 'payroll_service_charge_share';

    protected $fillable = [
        'idsvcharge',
        'idacct',
        'hours',
        'weight',
        'share_amount',
    ];

    protected $casts = [
        'idsvcharge'   => 'integer',
        'idacct'       => 'integer',
        'hours'        => 'float',
        'weight'       => 'float',
        'share_amount' => 'float',
    ];

    /**
     * The parent service-charge pool.
     */
    public function serviceCharge()
    {
        return $this->belongsTo(PayrollServiceCharge::class, 'idsvcharge', 'id');
    }
}
