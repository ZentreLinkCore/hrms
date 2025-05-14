<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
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
    
    public static function pendingApproval() {
        $userId = Auth::id();
        
        $pendingAdjustment = self::select([
            'app_adjustment.id',
            'app_adjustment.docnumber',
            'shift.type as shift',
            DB::raw("CONCAT(accounts.empid, ' ', accounts.fname, ' ', accounts.lname) as name"),
            'accounts.pic as pic',
            'app_adjustment.date',
            'app_adjustment.stime',
            'app_adjustment.etime',
            'app_adjustment.hrs',
            'app_adjustment.remarks',
            'app_adjustment.file',
            'app_adjustment.idpayperiod',
            'app_adjustment.approvers',
            'app_adjustment.status',
            ])
            ->leftJoin('shift', 'app_adjustment.idshift', '=', 'shift.id')
            ->leftJoin('accounts', 'app_adjustment.idacct', '=', 'accounts.id')
            ->where('app_adjustment.status', 0)
            ->where(function ($query) use ($userId) {
                $query->whereRaw("
                    JSON_CONTAINS(JSON_EXTRACT(app_adjustment.approvers, '$[*].approver'), CAST(? AS JSON))
                ", [$userId])
                ->orWhereRaw("
                    JSON_SEARCH(JSON_EXTRACT(app_adjustment.approvers, '$[*].sub_approver'), 'one', CAST(? AS CHAR)) IS NOT NULL
                ", [$userId]);
            })->get();
            
            if ($pendingAdjustment->isNotEmpty() && $pendingAdjustment) {
                $pendingAdjustment = $pendingAdjustment->map(function ($item) {
                    $item->approvers = json_decode($item->approvers);
                    
                    $stime = date('g:i A', strtotime($item->stime));
                    $etime = date('g:i A', strtotime($item->etime));

                    $item->content =
                        '<li class="d-flex align-items-center">
                            <span class="fw-bold">Time adjusted:</span>
                            <span class="mx-1 me-2">' . $stime . ' to ' . $etime . ' (' . $item->hrs . ' hrs) </span>
                        </li>
                        ';
                    $item->type = 'Attendance Adjustment';
                    return $item;
                });
            }

        return $pendingAdjustment;
    }
}
