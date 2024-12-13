<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppAdjustment extends Model
{
    protected $table = 'app_adjustment';

    protected $fillable = [
        'docnumber',
        'idacct',
        'idshift',
        'date',
        'stime',
        'etime',
        'hrs',
        'remarks',
        'idpayperiod',
        'file',
    ];
    
    public static function checkApproved($date){
        $approveAA = self::whereRaw("date = '".$date['startDate']."' AND status = 1")->first();
        
        return $approveAA;
    }
}
