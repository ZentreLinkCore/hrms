<?php

namespace App\Domain\Queries\OfficialBusinessTrip;

use App\Domain\Queries\Query;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Domain\Handlers\HandleGlobal;
use App\Models\AppOfficialBusinessTrip;

class HandleOfficialBusinessTripQuery extends Query
{
    public static function getOBTByCutoff($idacct, $cutoff, $paginate = false, $lightweight = false) {
        $obt = AppOfficialBusinessTrip::select(
            'app_obt.id',
            'accounts.fname',
            'accounts.lname',
            'accounts.mname',
            'app_obt.docnumber',
            'app_obt.date',
            'app_obt.stime',
            'app_obt.etime',
            'app_obt.obt_type',
            'app_obt.hrs',
            'app_obt.remarks',
            'app_obt.approvers',
            'app_obt.file',
            'app_obt.cancelby',
            'app_obt.cancel_at',
            'app_obt.date_approve',
            'app_obt.created_at',
            'app_obt.updated_at',
            'app_obt.status',
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_obt.idshift) as shift_str')
            ->where('app_obt.idacct', $idacct)
            ->whereBetween('app_obt.date', [$cutoff['period_start'], $cutoff['period_end']])
            ->leftJoin('accounts', 'app_obt.idacct', '=', 'accounts.id');
            
         $obt = $paginate ? $obt->paginate(3) : $obt->get();

        // Approver-name enrichment hits the DB per row; skip it for calculation-only
        // callers (e.g. timesheet processing) that never read the approver/statusStr.
        if (!$lightweight) {
            foreach ($obt as $item) {
                $item->approver = HandleGlobal::getApproverName($item->approvers);
                $statusStr = $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Disapproved' : 'Pending');
                $item->statusStr = $statusStr;
                unset($item->approvers);
            }
        }

        return [
            'data' => $obt,
        ];
    }

    public static function getOBTDetails($id) {
        $obt_details = AppOfficialBusinessTrip::select(
            'app_obt.id',
            'accounts.fname',
            'accounts.lname',
            'accounts.mname',
            'app_obt.docnumber',
            'app_obt.date',
            'app_obt.stime',
            'app_obt.etime',
            'app_obt.obt_type',
            'app_obt.hrs',
            'app_obt.remarks',
            'app_obt.approvers',
            'app_obt.file',
            'app_obt.cancelby',
            'app_obt.cancel_at',
            'app_obt.date_approve',
            'app_obt.created_at',
            'app_obt.updated_at',
            'app_obt.status',
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_obt.idshift) as shift_str')
            ->where('app_obt.id', $id)
            ->leftJoin('accounts', 'app_obt.idacct', '=', 'accounts.id')
            ->first();
            
        if ($obt_details) {
            $obt_details->approver = HandleGlobal::getApproverName($obt_details->approvers);
        }

        unset($obt_details->approvers);

        return $obt_details;
    }
    
    public static function pendingApproval($cutoff_period) {
        if (empty($cutoff_period)) {
            return [
                'message' => 'No cutoff period provided.',
                'data' => []
            ];
        }
        $userId = Auth::id();
        
        $pendingOBT = AppOfficialBusinessTrip::select([
            'app_obt.id',
            'app_obt.docnumber',
            'shift.type as shift',
            DB::raw("CONCAT(accounts.empid, ' ', accounts.fname, ' ', accounts.lname) as name"),
            'accounts.pic as pic',
            'app_obt.date',
            'app_obt.stime',
            'app_obt.etime',
            'app_obt.obt_type',
            'app_obt.hrs',
            'app_obt.remarks',
            'app_obt.file',
            'app_obt.idpayperiod',
            'app_obt.approvers',
            'app_obt.status',
            ])
            ->leftJoin('shift', 'app_obt.idshift', '=', 'shift.id')
            ->leftJoin('accounts', 'app_obt.idacct', '=', 'accounts.id')
            ->join(DB::raw("
                JSON_TABLE(
                    app_obt.approvers,
                    '$[*]' COLUMNS (
                        approver INT PATH '$.approver',
                        status INT PATH '$.status',
                        sub_approver JSON PATH '$.sub_approver'
                    )
                ) as approver_data
            "), function ($join) {
                $join->on(DB::raw('1'), '=', DB::raw('1'));
            })
            ->where('app_obt.status', 0)
            ->whereBetween('app_obt.date', [$cutoff_period['period_start'], $cutoff_period['period_end']])
            ->where(function ($query) use ($userId) {
                $query->where(function ($q) use ($userId) {
                    $q->where('approver_data.approver', $userId)
                    ->where('approver_data.status', 0);
                })->orWhere(function ($q) use ($userId) {
                    $q->where('approver_data.status', 0)
                    ->whereRaw("JSON_CONTAINS(approver_data.sub_approver, '$userId', '$')");
                });
            })->get();
            
            if($pendingOBT->isNotEmpty() && $pendingOBT) {
                $pendingOBT = $pendingOBT->map(function ($item) use ($userId) {        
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
                        <span class="fw-bold">OBT filed:</span>
                        <span class="mx-1 me-2">for ' . $item->obt_type . ' on ' .$item->date. ' </span>
                    </li>
                    ';
                    $item->type = 'Official Business Trip';
                    $item->alias = 'obt';
                    return $item;
                });
            }

        return $pendingOBT;
    }
}