<?php

namespace App\Domain\Queries\Leave;

use App\Domain\Queries\Query;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Domain\Handlers\HandleGlobal;
use App\Models\AppLeave;

class HandleLeavesQuery extends Query
{
    public static function app_leave($idacct) {
        $appLeave = AppLeave::where('idacct', $idacct)
        ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
        ->leftJoin('shift', 'app_leave.idshift', '=', 'shift.id')
        ->select('app_leave.*', 'leaves.type', 'leaves.color', 'shift.type as shift')
        ->get();
            
        return $appLeave;
    }

    public static function getLeaveByCutoff($idacct, $cutoff, $paginate = false, $lightweight = false) {
        $leave = AppLeave::select(
            'app_leave.id',
            'app_leave.idleave',          // needed for leave_breakdown keying
            'accounts.fname',
            'accounts.lname',
            'accounts.mname',
            'app_leave.docnumber',
            'leaves.type',
            'leaves.alias as leave_alias', // SL, VL, LWOP, etc.
            'app_leave.date',
            'app_leave.stime',
            'app_leave.etime',
            'app_leave.hrs',
            'app_leave.days',
            'app_leave.remarks',
            'app_leave.approvers',
            'app_leave.file',
            'app_leave.cancelby',
            'app_leave.cancel_at',
            'app_leave.date_approve',
            'app_leave.created_at',
            'app_leave.updated_at',
            'app_leave.status',
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_leave.idshift) as shift_str')
            ->where('app_leave.idacct', $idacct)
            ->whereBetween('app_leave.date', [$cutoff['period_start'], $cutoff['period_end']])
            ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->leftJoin('accounts', 'app_leave.idacct', '=', 'accounts.id');
        $leave = $paginate ? $leave->paginate(3) : $leave->get();

        // Approver-name enrichment hits the DB per row; skip it for calculation-only
        // callers (e.g. timesheet processing) that never read the approver.
        foreach ($leave as $item) {
            if (!$lightweight) {
                $item->approver = HandleGlobal::getApproverName($item->approvers);
                unset($item->approvers);
            }
            $item->statusStr = $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Disapproved' : 'Pending');
        }

        return [
            'data' => $leave,
        ];
    }

    /**
     * Fetch late-approved leaves from the immediately prior cutoff.
     *
     * Scenario: An employee filed a leave in Cutoff A (e.g. June 10) but it
     * was still pending when Cutoff A was processed. The leave was approved
     * during Cutoff B. When Cutoff B is processed, we carry it forward so
     * it is not silently lost.
     *
     * We look back only 1 cutoff (the immediately prior period) to avoid
     * a retroactive avalanche of unprocessed historical records.
     *
     * @param int   $idacct          Employee account ID
     * @param array $currentCutoff   Current period: ['period_start', 'period_end', 'id']
     * @param array|null $priorCutoff Prior period: ['period_start', 'period_end', 'id'] — null skips lookup
     * @return \Illuminate\Support\Collection  Flat collection keyed by leave date
     */
    public static function getCarryoverLeavesByCutoff($idacct, $currentCutoff, $priorCutoff = null)
    {
        if (empty($priorCutoff) || empty($priorCutoff['period_start'])) {
            return collect();
        }

        $leaves = AppLeave::select(
            'app_leave.id',
            'app_leave.idleave',
            'leaves.type',
            'leaves.alias as leave_alias',
            'app_leave.date',
            'app_leave.stime',
            'app_leave.etime',
            'app_leave.hrs',
            'app_leave.days',
            'app_leave.remarks',
            'app_leave.date_approve',
            'app_leave.status',
            'app_leave.idpayperiod',
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_leave.idshift) as shift_str')
            ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->where('app_leave.idacct', $idacct)
            // Leave date must fall in the PRIOR cutoff's range
            ->whereBetween('app_leave.date', [$priorCutoff['period_start'], $priorCutoff['period_end']])
            // Must be fully approved now
            ->where('app_leave.status', 1)
                        // Was filed/associated to that prior period
                        ->where(function ($q) use ($priorCutoff) {
                                $q->where('app_leave.idpayperiod', $priorCutoff['id'] ?? 0)
                                    ->orWhereNull('app_leave.idpayperiod'); // some legacy records may not have idpayperiod set
                        })
            // Was approved DURING or AFTER the current cutoff starts (truly late-approved)
            ->where(function ($q) use ($currentCutoff) {
                $q->where('app_leave.date_approve', '>=', $currentCutoff['period_start'])
                  ->orWhereNull('app_leave.date_approve');
            })
            ->get();

        foreach ($leaves as $item) {
            $item->statusStr = $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Disapproved' : 'Pending');
        }

        // Key by date so HandleTimesheet can look them up per-day
        return $leaves->keyBy('date');
    }

    public static function getLeaveDetails($id) {
        $leave_details = AppLeave::select(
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
            'app_leave.cancelby',
            'app_leave.cancel_at',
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
            $leave_details->approver = HandleGlobal::getApproverName($leave_details->approvers);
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
        
        $pendingLeaves = AppLeave::select([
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
}