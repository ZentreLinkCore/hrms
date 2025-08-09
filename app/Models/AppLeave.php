<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\global\GlobalController;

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
        'approvers',
    ];

    public static function app_leave($idacct) {
        $appLeave = self::where('idacct', $idacct)
        ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
        ->leftJoin('shift', 'app_leave.idshift', '=', 'shift.id')
        ->select('app_leave.*', 'leaves.type', 'leaves.color', 'shift.type as shift')
        ->get();
            
        return $appLeave;
    }

    public static function getLeaveByCutoff($idacct, $cutoff) {
        $leave = self::select(
            'app_leave.id',
            'accounts.fname',
            'accounts.lname',
            'accounts.mname',
            'app_leave.docnumber',
            'leaves.type',
            'app_leave.date',
            'app_leave.stime',
            'app_leave.etime',
            'app_leave.hrs',
            'app_leave.days',
            'app_leave.remarks',
            'app_leave.approvers',
            'app_leave.file',
            'app_leave.date_approve',
            'app_leave.created_at',
            'app_leave.updated_at',
            'app_leave.status',
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_leave.idshift) as shift_str')
            ->where('app_leave.idacct', $idacct)
            ->whereBetween('app_leave.date', [$cutoff['period_start'], $cutoff['period_end']])
            ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->leftJoin('accounts', 'app_leave.idacct', '=', 'accounts.id')
            ->paginate(3);
            
        foreach ($leave as $item) {
            $item->approver = GlobalController::getApproverName($item->approvers);
            unset($item->approvers);
        }

        return [
            'data' => $leave,
        ];
    }

    public static function getLeaveDetails($id) {
        $leave_details = self::select(
            'app_leave.id',
            'accounts.fname',
            'accounts.lname',
            'accounts.mname',
            'app_leave.docnumber',
            'leaves.type',
            'app_leave.date',
            'app_leave.stime',
            'app_leave.etime',
            'app_leave.hrs',
            'app_leave.days',
            'app_leave.remarks',
            'app_leave.approvers',
            'app_leave.file',
            'app_leave.date_approve',
            'app_leave.created_at',
            'app_leave.updated_at',
            'app_leave.status',
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_leave.idshift) as shift_str')
            ->where('app_leave.id', $id)
            ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->leftJoin('accounts', 'app_leave.idacct', '=', 'accounts.id')
            ->first();
            
        if ($leave_details) {
            $leave_details->approver = GlobalController::getApproverName($leave_details->approvers);
        }

        unset($leave_details->approvers);

        return $leave_details;
    }
    
    public static function pendingApproval($cutoff_period) {
        if (empty($cutoff_period)) {
            return [
                'message' => 'No cutoff period provided.',
                'data' => []
            ];
        }
        $userId = Auth::id();
        
        $pendingLeaves = self::select([
            'app_leave.id',
            'app_leave.docnumber',
            'shift.type as shift',
            'leaves.type as leave_type',
            DB::raw("CONCAT(accounts.empid, ' ', accounts.fname, ' ', accounts.lname) as name"),
            'accounts.pic as pic',
            'app_leave.date',
            'app_leave.idtimeleavetype',
            'app_leave.stime',
            'app_leave.etime',
            'app_leave.hrs',
            'app_leave.days',
            'app_leave.remarks',
            'app_leave.file',
            'app_leave.idpayperiod',
            'app_leave.approvers',
            'app_leave.status',
            ])
            ->leftJoin('shift', 'app_leave.idshift', '=', 'shift.id')
            ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->leftJoin('accounts', 'app_leave.idacct', '=', 'accounts.id')
            ->join(DB::raw("
                JSON_TABLE(
                    app_leave.approvers,
                    '$[*]' COLUMNS (
                        approver INT PATH '$.approver',
                        status INT PATH '$.status',
                        sub_approver JSON PATH '$.sub_approver'
                    )
                ) as approver_data
            "), function ($join) {
                $join->on(DB::raw('1'), '=', DB::raw('1'));
            })
            ->where('app_leave.status', 0)
            ->whereBetween('app_leave.date', [$cutoff_period['period_start'], $cutoff_period['period_end']])
            ->where(function ($query) use ($userId) {
                $query->where(function ($q) use ($userId) {
                    $q->where('approver_data.approver', $userId)
                    ->where('approver_data.status', 0);
                })->orWhere(function ($q) use ($userId) {
                    $q->where('approver_data.status', 0)
                    ->whereRaw("JSON_CONTAINS(approver_data.sub_approver, '$userId', '$')");
                });
            })->get();
            
            if($pendingLeaves->isNotEmpty() && $pendingLeaves) {
                $pendingLeaves = $pendingLeaves->map(function ($item) use ($userId) {  
                    $item->idacct = $userId;                  
                    $item->approvers = json_decode($item->approvers);
                    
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
                    
                    $formattedDate = \Carbon\Carbon::parse($item->date)->format('M d, Y');
                    $item->content = 
                    '<li class="d-flex align-items-center">
                        <span class="fw-bold">'.$item->leave_type.' filed for ' .$formattedDate. '</span>
                    </li>
                    ';
                    $item->type = 'Leave';
                    $item->alias = 'leave';
                    return $item;
                });
            }

        return $pendingLeaves;
    }

    public static function application($cutoff_period) {
        if (empty($cutoff_period)) {
            return [
                'message' => 'No cutoff period provided.',
                'data' => []
            ];
        }
        $userId = Auth::id();
        
        $appLeave = self::select([
            'app_leave.id',
            'app_leave.docnumber',
            'shift.type as shift',
            'leaves.type as leave_type',
            DB::raw("CONCAT(accounts.empid, ' ', accounts.fname, ' ', accounts.lname) as name"),
            'accounts.pic as pic',
            'app_leave.date',
            'app_leave.idtimeleavetype',
            'app_leave.stime',
            'app_leave.etime',
            'app_leave.hrs',
            'app_leave.days',
            'app_leave.remarks',
            'app_leave.file',
            'app_leave.idpayperiod',
            'app_leave.approvers',
            'app_leave.status',
            ])
            ->leftJoin('shift', 'app_leave.idshift', '=', 'shift.id')
            ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->leftJoin('accounts', 'app_leave.idacct', '=', 'accounts.id')
            ->join(DB::raw("
                JSON_TABLE(
                    app_leave.approvers,
                    '$[*]' COLUMNS (
                        approver INT PATH '$.approver',
                        status INT PATH '$.status',
                        sub_approver JSON PATH '$.sub_approver'
                    )
                ) as approver_data
            "), function ($join) {
                $join->on(DB::raw('1'), '=', DB::raw('1'));
            })
            ->whereBetween('app_leave.date', [$cutoff_period['period_start'], $cutoff_period['period_end']])
            ->get();
            
            if($appLeave->isNotEmpty() && $appLeave) {
                $appLeave = $appLeave->map(function ($item) use ($userId) {  
                    $item->idacct = $userId;                  
                    $item->approvers = json_decode($item->approvers);
                    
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

                    $stime = date('g:i A', strtotime($item->stime));
                    $etime = date('g:i A', strtotime($item->etime));

                    $item->message = $item->pending === 0 && $firstPendingOrder !== null
                        ? 'Pending Approver ' . $firstPendingOrder
                        : null;
                    $item->actualtime = 
                    '<li class="d-flex align-items-center">
                        <span class="fw-bold">'.$item->leave_type.' : &nbsp; </span>' .$stime . ' - ' . $etime. '
                    </li>
                    ';
                    $item->type = $item->leave_type;
                    $item->alias = 'leave';
                    return $item;
                });
            }

        return $appLeave;
    }
}
