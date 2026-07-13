<?php

namespace App\Domain\Queries\Overtime;

use App\Domain\Queries\Query;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Domain\Handlers\HandleGlobal;
use App\Models\AppOvertime;

class HandleOvertimeQuery extends Query
{
    public static function getOvertimeByCutoff($idacct, $cutoff, $paginate = false, $lightweight = false) {
       $overtime = AppOvertime::select(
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
                'app_overtime.approvers',
                'app_overtime.cancelby',
                'app_overtime.cancel_at',
                'app_overtime.date_approve',
                'app_overtime.created_at',
                'app_overtime.updated_at',
                'app_overtime.status',
            )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_overtime.idshift) as shift_str')
            ->where('app_overtime.idacct', $idacct)
            ->whereBetween('app_overtime.date', [$cutoff['period_start'], $cutoff['period_end']])
            ->leftJoin('accounts', 'app_overtime.idacct', '=', 'accounts.id');

            $overtime = $paginate ? $overtime->paginate(3) : $overtime->get();

            // Approver-name enrichment hits the DB per row; skip it for calculation-only
            // callers (e.g. timesheet processing) that never read the approver.
            foreach ($overtime as $item) {
                if (!$lightweight) {
                    $item->approver = HandleGlobal::getApproverName($item->approvers);
                    unset($item->approvers);
                }
                $item->statusStr = $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Disapproved' : 'Pending');
            }

        return [
            'data' => $overtime,
        ];
    }

    /**
     * Fetch late-approved overtime applications from the immediately prior cutoff.
     */
    public static function getCarryoverOvertimeByCutoff($idacct, $currentCutoff, $priorCutoff = null)
    {
        if (empty($priorCutoff) || empty($priorCutoff['period_start'])) {
            return collect();
        }

        $overtimes = AppOvertime::select(
            'app_overtime.id',
            'app_overtime.date',
            'app_overtime.stime',
            'app_overtime.etime',
            'app_overtime.planhrs',
            'app_overtime.hrs',
            'app_overtime.date_approve',
            'app_overtime.status',
            'app_overtime.idpayperiod'
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_overtime.idshift) as shift_str')
            ->where('app_overtime.idacct', $idacct)
            ->whereBetween('app_overtime.date', [$priorCutoff['period_start'], $priorCutoff['period_end']])
            ->where('app_overtime.status', 1)
                        ->where(function ($q) use ($priorCutoff) {
                                $q->where('app_overtime.idpayperiod', $priorCutoff['id'] ?? 0)
                                    ->orWhereNull('app_overtime.idpayperiod');
                        })
            ->where(function ($q) use ($currentCutoff) {
                $q->where('app_overtime.date_approve', '>=', $currentCutoff['period_start'])
                  ->orWhereNull('app_overtime.date_approve');
            })
            ->get();

        foreach ($overtimes as $item) {
            $item->statusStr = $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Disapproved' : 'Pending');
        }

        return $overtimes;
    }
    
    public static function getOvertimeDetails($id) {
        $overtime_details = AppOvertime::select(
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
                'app_overtime.approvers',
                'app_overtime.cancelby',
                'app_overtime.cancel_at',
                'app_overtime.date_approve',
                'app_overtime.created_at',
                'app_overtime.updated_at',
                'app_overtime.status',
             )
             ->selectRaw('(SELECT type FROM shift WHERE id = app_overtime.idshift) as shift_str')
             ->where('app_overtime.id', $id)
             ->leftJoin('accounts', 'app_overtime.idacct', '=', 'accounts.id')
             ->first();
             
        if ($overtime_details) {
            $overtime_details->approver = HandleGlobal::getApproverName($overtime_details->approvers);
        }

        unset($overtime_details->approvers);
             
        return $overtime_details;
    }
    
    public static function pendingApproval($cutoff_period) {
        if (empty($cutoff_period)) {
            return [
                'message' => 'No cutoff period provided.',
                'data' => []
            ];
        }
        $userId = Auth::id();
        
        $pendingOvertime = AppOvertime::select([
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
            ->join(DB::raw("
                JSON_TABLE(
                    app_overtime.approvers,
                    '$[*]' COLUMNS (
                        approver INT PATH '$.approver',
                        status INT PATH '$.status',
                        sub_approver JSON PATH '$.sub_approver'
                    )
                ) as approver_data
            "), function ($join) {
                $join->on(DB::raw('1'), '=', DB::raw('1'));
            })
            ->where('app_overtime.status', 0)
            ->whereBetween('app_overtime.date', [$cutoff_period['period_start'], $cutoff_period['period_end']])
            ->where(function ($query) use ($userId) {
                $query->where(function ($q) use ($userId) {
                    $q->where('approver_data.approver', $userId)
                    ->where('approver_data.status', 0);
                })->orWhere(function ($q) use ($userId) {
                    $q->where('approver_data.status', 0)
                    ->whereRaw("JSON_CONTAINS(approver_data.sub_approver, '$userId', '$')");
                });
            })->get();
            
            if($pendingOvertime->isNotEmpty() && $pendingOvertime) {
                $pendingOvertime = $pendingOvertime->map(function ($item) use ($userId) {
                    
                    $stime = date('g:i A', strtotime($item->stime));
                    $etime = date('g:i A', strtotime($item->etime));
                    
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
                    
                    $item->content = 
                    '<li class="d-flex align-items-center">
                        <span class="fw-bold">Overtime recorded:</span>
                        <span class="mx-1 me-2">' . $stime . ' to ' . $etime . ' (' . $item->planhrs . ' hrs) </span>
                    </li>
                    ';
                    $item->type = 'Overtime';
                    $item->alias = 'ot';
                    return $item;
                });
            }

        return $pendingOvertime;
    }
}