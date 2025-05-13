<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppOvertime extends Model
{
    protected $table = 'app_overtime';
    
    protected $fillable = [
        'docnumber',
        'idacct',
        'idshift',
        'date',
        'date_from',
        'date_to',
        'stime',
        'etime',
        'planhrs',
        'hrs',
        'remarks',
        'idpayperiod',
        'approvers',
    ];

    public static function getOvertimeByCutoff($idacct, $cutoff) {        
       $overtime = self::select(
                'app_overtime.id', 
                'accounts.fname',
                'accounts.lname',
                'accounts.mname',
                'app_overtime.docnumber', 
                'app_overtime.date', 
                'app_overtime.date_from',
                'app_overtime.date_to',
                'app_overtime.stime',
                'app_overtime.etime',
                'app_overtime.planhrs',
                'app_overtime.hrs',
                'app_overtime.remarks',
                'app_overtime.date_approve',
                'app_overtime.created_at',
                'app_overtime.updated_at',
                'app_overtime.status',
            )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_overtime.idshift) as shift_str')
            ->where('app_overtime.idacct', $idacct)
            ->whereBetween('app_overtime.date', [$cutoff['period_start'], $cutoff['period_end']])
            ->leftJoin('accounts', 'app_overtime.idacct', '=', 'accounts.id')
            ->paginate(3);
            
            
        return [
            'data' => $overtime,
        ];
    }
    
    public static function getOvertimeDetails($id) {
        $overtime_details = self::select(
                'app_overtime.id', 
                'accounts.fname',
                'accounts.lname',
                'accounts.mname',
                'app_overtime.docnumber', 
                'app_overtime.date', 
                'app_overtime.date_from',
                'app_overtime.date_to',
                'app_overtime.stime',
                'app_overtime.etime',
                'app_overtime.planhrs',
                'app_overtime.hrs',
                'app_overtime.remarks',
                'app_overtime.date_approve',
                'app_overtime.created_at',
                'app_overtime.updated_at',
                'app_overtime.status',
             )
             ->selectRaw('(SELECT type FROM shift WHERE id = app_overtime.idshift) as shift_str')
             ->where('app_overtime.id', $id)
             ->leftJoin('accounts', 'app_overtime.idacct', '=', 'accounts.id')
             ->first();
             
        return $overtime_details;
    }
}
