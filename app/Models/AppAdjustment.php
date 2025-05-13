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
        'approvers',
        'file',
    ];
    
    public static function checkApproved($date, $idacct){
        $approved = self::whereRaw("idacct = '".$idacct."' AND date = '".$date['startDate']."' AND status = 1")->first();
        
        return $approved ?? null;
    }
    
    public static function getAdjustmentByCutoff($idacct, $cutoff){
        $adjustment = self::select(
            'app_adjustment.id', 
            'accounts.fname',
            'accounts.lname',
            'accounts.mname',
            'app_adjustment.docnumber', 
            'app_adjustment.date',
            'app_adjustment.stime',
            'app_adjustment.etime',
            'app_adjustment.hrs',
            'app_adjustment.remarks',
            'app_adjustment.file',
            'app_adjustment.date_approve',
            'app_adjustment.status',
            'app_adjustment.created_at',
            'app_adjustment.updated_at',
        )->where('app_adjustment.idacct', $idacct)
        ->whereBetween('app_adjustment.date', [$cutoff['period_start'], $cutoff['period_end']])
        ->leftJoin('accounts', 'app_adjustment.idacct', '=', 'accounts.id')
        ->paginate(3);
        
        return [
            'data' => $adjustment,
        ];
    }
    
    public static function getAdjustmentDetails($id) {
        $app_adjustment_details = self::select(
                'app_adjustment.id', 
                'accounts.fname',
                'accounts.lname',
                'accounts.mname',
                'app_adjustment.docnumber', 
                'app_adjustment.date',
                'app_adjustment.stime',
                'app_adjustment.etime',
                'app_adjustment.hrs',
                'app_adjustment.remarks',
                'app_adjustment.file',
                'app_adjustment.date_approve',
                'app_adjustment.status',
                'app_adjustment.created_at',
                'app_adjustment.updated_at',
             )->where('app_adjustment.id', $id)
             ->leftJoin('accounts', 'app_adjustment.idacct', '=', 'accounts.id')
             ->first();
             
        return $app_adjustment_details;
    }
}
