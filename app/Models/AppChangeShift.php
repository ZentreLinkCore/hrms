<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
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
    
    public static function pendingApproval() {
        $userId = Auth::id();
        
        $pendingShift = self::select([
            'app_shift.id',
            'app_shift.docnumber',
            'old_shift.type as old_shift',
            'new_shift.type as new_shift',
            DB::raw("CONCAT(accounts.empid, ' ', accounts.fname, ' ', accounts.lname) as name"),
            'accounts.pic as pic',
            'app_shift.date',
            'app_shift.remarks',
            'app_shift.file',
            'app_shift.idpayperiod',
            'app_shift.approvers',
            'app_shift.status',
            ])
            ->leftJoin('shift as old_shift', 'app_shift.oldshiftid', '=', 'old_shift.id')
            ->leftJoin('shift as new_shift', 'app_shift.newshiftid', '=', 'new_shift.id')
            ->leftJoin('accounts', 'app_shift.idacct', '=', 'accounts.id')
            ->where('app_shift.status', 0)
            ->where(function ($query) use ($userId) {
                $query->whereRaw("
                    JSON_CONTAINS(JSON_EXTRACT(app_shift.approvers, '$[*].approver'), CAST(? AS JSON))
                ", [$userId])
                ->orWhereRaw("
                    JSON_SEARCH(JSON_EXTRACT(app_shift.approvers, '$[*].sub_approver'), 'one', CAST(? AS CHAR)) IS NOT NULL
                ", [$userId]);
            })->get();
            
            if($pendingShift->isNotEmpty() && $pendingShift) {
                $pendingShift = $pendingShift->map(function ($item) {                    
                    $item->approvers = json_decode($item->approvers);
                    $item->content = 
                    '<li class="d-flex align-items-center">
                        <span class="fw-bold">Change Shift:</span>
                        <span class="mx-1 me-2 text-danger">'. $item->old_shift .'</span>
                        <span class="me-2">→</span>
                        <span class="text-success">'. $item->new_shift .'</span>
                    </li>
                    ';
                    $item->type = 'Change Shift';
                    return $item;
                });
            }

        return $pendingShift;
    }
}
