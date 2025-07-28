<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Console\DumpCommand;
use App\Http\Controllers\global\GlobalController;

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
                'app_shift.approvers',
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
            ->paginate(3);
            
            
        foreach ($shift as $item) {
            $item->approver = GlobalController::getApproverName($item->approvers);
            unset($item->approvers);
        }
            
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
                 'app_shift.approvers',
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

        if ($shift_details) {
            $shift_details->approver = GlobalController::getApproverName($shift_details->approvers);
        }

        unset($shift_details->approvers);

        return $shift_details;
    }
    
    public static function pendingApproval($cutoff_period) {
        if (empty($cutoff_period)) {
            return [
                'message' => 'No cutoff period provided.',
                'data' => []
            ];
        }
        
        // Get the authenticated user's ID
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
            'payroll_period.status as pay_period_status',
            'app_shift.approvers',
            'app_shift.status',
        ])
        ->leftJoin('shift as old_shift', 'app_shift.oldshiftid', '=', 'old_shift.id')
        ->leftJoin('shift as new_shift', 'app_shift.newshiftid', '=', 'new_shift.id')
        ->leftJoin('accounts', 'app_shift.idacct', '=', 'accounts.id')
        ->leftJoin('payroll_period', 'app_shift.idpayperiod', '=', 'payroll_period.id')
        ->join(DB::raw("
            JSON_TABLE(
                app_shift.approvers,
                '$[*]' COLUMNS (
                    approver INT PATH '$.approver',
                    status INT PATH '$.status',
                    sub_approver JSON PATH '$.sub_approver'
                )
            ) as approver_data
        "), function ($join) {
            $join->on(DB::raw('1'), '=', DB::raw('1'));
        })
        ->where('app_shift.status', 0)
        ->whereBetween('app_shift.date', [$cutoff_period['period_start'], $cutoff_period['period_end']])
        ->where(function ($query) use ($userId) {
            $query->where(function ($q) use ($userId) {
                $q->where('approver_data.approver', $userId)
                ->where('approver_data.status', 0);
            })->orWhere(function ($q) use ($userId) {
                $q->where('approver_data.status', 0)
                ->whereRaw("JSON_CONTAINS(approver_data.sub_approver, '$userId', '$')");
            });
        })->get();
            
        if($pendingShift->isNotEmpty() && $pendingShift) {
            $pendingShift = $pendingShift->map(function ($item) use ($userId) {
                $item->idacct = $userId;
                $item->approvers = json_decode($item->approvers ?? '[]');
                $firstPendingOrder = null;
                $item->pending = 0;
                $item->count = 0;

                foreach ($item->approvers as $approver) {
                    if ($approver->status === 0) {
                        $item->count++;
                        if ($firstPendingOrder === null) {
                            $firstPendingOrder = $approver->order;
                        }
                                                
                        if ($approver->order === $firstPendingOrder && $approver->approver == $userId) {
                            $item->pending = 1;
                        }
                        
                        if (!empty($approver->sub_approver) && is_array($approver->sub_approver)) {
                            foreach ($approver->sub_approver as $subApprover) {
                                if ($subApprover == $userId) {
                                    $item->pending = 1;
                                }
                            }
                        }
                    }
                }

                $item->message = $item->pending === 0 && $firstPendingOrder !== null
                    ? 'Pending Approver ' . $firstPendingOrder
                    : null;
                
                $item->content = 
                '<li class="d-flex align-items-center">
                    <span class="fw-bold">Change Shift:</span>
                    <span class="mx-1 me-2 text-danger">'. $item->old_shift .'</span>
                    <span class="me-2">→</span>
                    <span class="text-success">'. $item->new_shift .'</span>
                </li>
                ';
                $item->type = 'Change Shift';
                $item->alias = 'cs';
                return $item;
            });
        }

        return $pendingShift;
    }

    public static function application($cutoff_period) {
        if (empty($cutoff_period)) {
            return [
                'message' => 'No cutoff period provided.',
                'data' => []
            ];
        }
        
        // Get the authenticated user's ID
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
            'payroll_period.status as pay_period_status',
            'app_shift.approvers',
            'app_shift.status',
        ])
        ->leftJoin('shift as old_shift', 'app_shift.oldshiftid', '=', 'old_shift.id')
        ->leftJoin('shift as new_shift', 'app_shift.newshiftid', '=', 'new_shift.id')
        ->leftJoin('accounts', 'app_shift.idacct', '=', 'accounts.id')
        ->leftJoin('payroll_period', 'app_shift.idpayperiod', '=', 'payroll_period.id')
        ->join(DB::raw("
            JSON_TABLE(
                app_shift.approvers,
                '$[*]' COLUMNS (
                    approver INT PATH '$.approver',
                    status INT PATH '$.status',
                    sub_approver JSON PATH '$.sub_approver'
                )
            ) as approver_data
        "), function ($join) {
            $join->on(DB::raw('1'), '=', DB::raw('1'));
        })
        ->whereBetween('app_shift.date', [$cutoff_period['period_start'], $cutoff_period['period_end']])
        ->get();
            
        if($pendingShift->isNotEmpty() && $pendingShift) {
            $pendingShift = $pendingShift->map(function ($item) use ($userId) {
                $item->idacct = $userId;
                $item->approvers = json_decode($item->approvers ?? '[]');
                $firstPendingOrder = null;
                $item->pending = 0;
                $item->count = 0;

                foreach ($item->approvers as $approver) {
                    if ($approver->status === 0) {
                        $item->count++;
                        if ($firstPendingOrder === null) {
                            $firstPendingOrder = $approver->order;
                        }
                                                
                        if ($approver->order === $firstPendingOrder && $approver->approver == $userId) {
                            $item->pending = 1;
                        }
                        
                        if (!empty($approver->sub_approver) && is_array($approver->sub_approver)) {
                            foreach ($approver->sub_approver as $subApprover) {
                                if ($subApprover == $userId) {
                                    $item->pending = 1;
                                }
                            }
                        }
                    }
                }

                $item->message = $item->pending === 0 && $firstPendingOrder !== null
                    ? 'Pending Approver ' . $firstPendingOrder
                    : null;
                
                $item->content = 
                '<li class="d-flex align-items-center">
                    <span class="fw-bold">Change Shift:</span>
                    <span class="mx-1 me-2 text-danger">'. $item->old_shift .'</span>
                    <span class="me-2">→</span>
                    <span class="text-success">'. $item->new_shift .'</span>
                </li>
                ';
                $item->type = 'Change Shift';
                $item->alias = 'cs';
                return $item;
            });
        }

        return $pendingShift;
    }
}
