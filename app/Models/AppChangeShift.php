<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppChangeShift extends Model
{
    protected $table = 'app_shift';
    
    protected $fillable = [
        'docnumber', 'idacct', 'oldshiftid', 'newshiftid', 'date', 'remarks', 'idpayperiod', 'approvers',
    ];
    
    public static function app_shift($idacct) {
        $appShift = self::where('app_shift.idacct', $idacct)
            ->leftJoin('shift', 'app_shift.newshiftid', '=', 'shift.id')
            ->select('app_shift.*', 'shift.type')
            ->get();
            
        return $appShift;
    }
    
    public static function checkApproved($date, $idacct){        
        $approved = self::whereRaw("idacct = '".$idacct."' AND date = '".$date."' AND status = 1")->first();
        
        return $approved;
    }
    
    public static function getShiftByCutoff($idacct, $cutoff) {
       $shift = self::select(
                'app_shift.id', 
                'accounts.fname',
                'accounts.lname',
                'accounts.mname',
                'app_shift.docnumber', 
                'app_shift.date', 
                'app_shift.oldshiftid',
                'app_shift.newshiftid',
                'app_shift.remarks',
                'app_shift.date_approve',
                'app_shift.created_at',
                'app_shift.updated_at',
                'app_shift.status',
            )
            ->selectRaw('
                (SELECT type FROM shift WHERE id = app_shift.newshiftid) as newshift_str,
                (SELECT type FROM shift WHERE id = app_shift.oldshiftid) as oldshift_str'
             )
            ->where('app_shift.idacct', $idacct)
            ->whereBetween('app_shift.date', [$cutoff['period_start'], $cutoff['period_end']])
            ->leftJoin('accounts', 'app_shift.idacct', '=', 'accounts.id')
            ->paginate(10);
            
            
        return [
            'data' => $shift,
        ];
    }
    
    public static function getShiftDetails($id) {
        $shift_details = self::select(
                 'app_shift.id', 
                 'accounts.fname',
                 'accounts.lname',
                 'accounts.mname',
                 'app_shift.docnumber', 
                 'app_shift.date', 
                 'app_shift.oldshiftid',
                 'app_shift.newshiftid',
                 'app_shift.remarks',
                 'app_shift.date_approve',
                 'app_shift.created_at',
                 'app_shift.updated_at',
                 'app_shift.status',
             )
             ->selectRaw('
                 (SELECT type FROM shift WHERE id = app_shift.newshiftid) as newshift_str,
                 (SELECT type FROM shift WHERE id = app_shift.oldshiftid) as oldshift_str'
              )
             ->where('app_shift.id', $id)
             ->leftJoin('accounts', 'app_shift.idacct', '=', 'accounts.id')
             ->first();
             
        return $shift_details;
    }
}
