<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppChangeShift extends Model
{
    protected $table = 'app_shift';
    
    protected $fillable = [
        'docnumber', 'idacct', 'oldshiftid', 'newshiftid', 'date', 'remarks', 'idpayperiod'
    ];
    
    public static function app_shift($idacct) {
        $appShift = self::where('idacct', $idacct)
            ->leftJoin('shift', 'app_shift.newshiftid', '=', 'shift.id')
            ->select('app_shift.*', 'shift.type')
            ->where('app_shift.idacct', $idacct)
            ->get();
            
        return $appShift;
    }
    
    public static function checkApproved($date, $idacct){        
        $approved = self::whereRaw("idacct = '".$idacct."' AND date = '".$date."' AND status = 1")->first();
        
        return $approved;
    }
}
