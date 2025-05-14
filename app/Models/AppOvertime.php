<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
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
    
    public static function pendingApproval() {
        $userId = Auth::id();
        
        $pendingOvertime = self::select([
            'app_overtime.id',
            'app_overtime.docnumber',
            'shift.type as shift',
            DB::raw("CONCAT(accounts.empid, ' ', accounts.fname, ' ', accounts.lname) as name"),
            'accounts.pic as pic',
            'app_overtime.date',
            'app_overtime.date_from',
            'app_overtime.date_to',
            'app_overtime.stime',
            'app_overtime.etime',
            'app_overtime.planhrs',
            'app_overtime.hrs',
            'app_overtime.remarks',
            'app_overtime.file',
            'app_overtime.idpayperiod',
            'app_overtime.approvers',
            'app_overtime.eto_stat',
            'app_overtime.status',
            ])
            ->leftJoin('shift', 'app_overtime.idshift', '=', 'shift.id')
            ->leftJoin('accounts', 'app_overtime.idacct', '=', 'accounts.id')
            ->where('app_overtime.status', 0)
            ->where(function ($query) use ($userId) {
                $query->whereRaw("
                    JSON_CONTAINS(JSON_EXTRACT(app_overtime.approvers, '$[*].approver'), CAST(? AS JSON))
                ", [$userId])
                ->orWhereRaw("
                    JSON_SEARCH(JSON_EXTRACT(app_overtime.approvers, '$[*].sub_approver'), 'one', CAST(? AS CHAR)) IS NOT NULL
                ", [$userId]);
            })->get();
            
            if($pendingOvertime->isNotEmpty() && $pendingOvertime) {
                $pendingOvertime = $pendingOvertime->map(function ($item) {
                    
                    $stime = date('g:i A', strtotime($item->stime));
                    $etime = date('g:i A', strtotime($item->etime));
                    
                    $item->approvers = json_decode($item->approvers);
                    $item->content = 
                    '<li class="d-flex align-items-center">
                        <span class="fw-bold">Overtime recorded:</span>
                        <span class="mx-1 me-2">' . $stime . ' to ' . $etime . ' (' . $item->planhrs . ' hrs) </span>
                    </li>
                    ';
                    $item->type = 'Overtime';
                    return $item;
                });
            }

        return $pendingOvertime;
    }
}
