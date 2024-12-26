<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppLeave extends Model
{
    protected $table = 'app_leave';

    protected $fillable = [
        'docnumber',
        'idacct',
        'idleave',
        'idshift',
        'date',
        'idtimeleavetype',
        'stime',
        'etime',
        'hrs',
        'days',
        'remarks',
        'file',
        'idpayperiod',
    ];

    public static function app_leave($idacct) {
        $appLeave = self::where('idacct', $idacct)
        ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
        ->leftJoin('shift', 'app_leave.idshift', '=', 'shift.id')
        ->select('app_leave.*', 'leaves.type', 'leaves.color', 'shift.type as shift')
        ->get();
            
        return $appLeave;
    }
}
