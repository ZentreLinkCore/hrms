<?php

namespace App\Queries\AttendanceAdjustment;

use App\Queries\Query;
use App\Models\AppAdjustment;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Handlers\HandleGlobal;
use Exception;

class HandleAttendanceAdjustmentQuery extends Query
{
    public static function checkApproved($date, $idacct)
    {
        $approved = AppAdjustment::where('idacct', $idacct)
            ->where('date', $date)
            ->where('status', 1)
            ->first();

        return $approved ?: null;
    }
    
    public static function getAdjustmentByCutoff($idacct, $cutoff, $paginate = false, $lightweight = false) {
        $adjustment = AppAdjustment::select(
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
            'app_adjustment.approvers',
            'app_adjustment.file',
            'app_adjustment.cancelby',
            'app_adjustment.cancel_at',
            'app_adjustment.date_approve',
            'app_adjustment.status',
            'app_adjustment.created_at',
            'app_adjustment.updated_at',
        )
        ->selectRaw('(SELECT type FROM shift WHERE id = app_adjustment.idshift) as shift_str')
        ->where('app_adjustment.idacct', $idacct)
        ->whereBetween('app_adjustment.date', [$cutoff['period_start'], $cutoff['period_end']])
        ->leftJoin('accounts', 'app_adjustment.idacct', '=', 'accounts.id');

        $adjustment = $paginate ? $adjustment->paginate(3) : $adjustment->get();

        // Approver-name enrichment hits the DB per row; skip it for calculation-only
        // callers (e.g. timesheet processing) that never read the approver.
        foreach ($adjustment as $item) {
            if (!$lightweight) {
                $item->approver = HandleGlobal::getApproverName($item->approvers);
                unset($item->approvers);
            }
            $item->statusStr = $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Disapproved' : 'Pending');
        }

        return [
            'data' => $adjustment,
        ];
    }

    /**
     * Fetch late-approved attendance adjustments from the immediately prior cutoff.
     */
    public static function getCarryoverAdjustmentsByCutoff($idacct, $currentCutoff, $priorCutoff = null)
    {
        if (empty($priorCutoff) || empty($priorCutoff['period_start'])) {
            return collect();
        }

        $adjustments = AppAdjustment::select(
            'app_adjustment.id',
            'app_adjustment.date',
            'app_adjustment.stime',
            'app_adjustment.etime',
            'app_adjustment.hrs',
            'app_adjustment.date_approve',
            'app_adjustment.status',
            'app_adjustment.idpayperiod'
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_adjustment.idshift) as shift_str')
            ->where('app_adjustment.idacct', $idacct)
            ->whereBetween('app_adjustment.date', [$priorCutoff['period_start'], $priorCutoff['period_end']])
            ->where('app_adjustment.status', 1)
                        ->where(function ($q) use ($priorCutoff) {
                                $q->where('app_adjustment.idpayperiod', $priorCutoff['id'] ?? 0)
                                    ->orWhereNull('app_adjustment.idpayperiod');
                        })
            ->where(function ($q) use ($currentCutoff) {
                $q->where('app_adjustment.date_approve', '>=', $currentCutoff['period_start'])
                  ->orWhereNull('app_adjustment.date_approve');
            })
            ->get();

        foreach ($adjustments as $item) {
            $item->statusStr = $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Disapproved' : 'Pending');
        }

        return $adjustments;
    }
    
    public static function getAdjustmentDetails($id) {
        $app_adjustment_details = AppAdjustment::select(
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
                'app_adjustment.approvers',
                'app_adjustment.file',
                'app_adjustment.cancelby',
                'app_adjustment.cancel_at',
                'app_adjustment.date_approve',
                'app_adjustment.status',
                'app_adjustment.created_at',
                'app_adjustment.updated_at',
             )->where('app_adjustment.id', $id)
             ->leftJoin('accounts', 'app_adjustment.idacct', '=', 'accounts.id')
             ->first();
             
        if ($app_adjustment_details) {
            $app_adjustment_details->approver = HandleGlobal::getApproverName($app_adjustment_details->approvers);
        }

        unset($app_adjustment_details->approvers);
             
        return $app_adjustment_details;
    }
    
    public static function pendingApproval($cutoff_period) {
        if (empty($cutoff_period)) {
            return [
                'message' => 'No cutoff period provided.',
                'data' => []
            ];
        }
        
        $userId = Auth::id();
        
        $pendingAdjustment = AppAdjustment::select([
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
            ->join(DB::raw("
                JSON_TABLE(
                    app_adjustment.approvers,
                    '$[*]' COLUMNS (
                        approver INT PATH '$.approver',
                        status INT PATH '$.status',
                        sub_approver JSON PATH '$.sub_approver'
                    )
                ) as approver_data
            "), function ($join) {
                $join->on(DB::raw('1'), '=', DB::raw('1'));
            })
            ->where('app_adjustment.status', 0)
            ->whereBetween('app_adjustment.date', [$cutoff_period['period_start'], $cutoff_period['period_end']])
            ->where(function ($query) use ($userId) {
                $query->where(function ($q) use ($userId) {
                    $q->where('approver_data.approver', $userId)
                    ->where('approver_data.status', 0);
                })->orWhere(function ($q) use ($userId) {
                    $q->where('approver_data.status', 0)
                    ->whereRaw("JSON_CONTAINS(approver_data.sub_approver, '$userId', '$')");
                });
            })->get();
            
            if ($pendingAdjustment->isNotEmpty() && $pendingAdjustment) {
                $pendingAdjustment = $pendingAdjustment->map(function ($item) use ($userId) {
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
                    
                    
                    $stime = date('g:i A', strtotime($item->stime));
                    $etime = date('g:i A', strtotime($item->etime));

                    $item->content =
                        '<li class="d-flex align-items-center">
                            <span class="fw-bold">Time adjusted:</span>
                            <span class="mx-1 me-2">' . $stime . ' to ' . $etime . ' (' . $item->hrs . ' hrs) </span>
                        </li>
                        ';
                    $item->type = 'Attendance Adjustment';
                    $item->alias = 'aa';
                    return $item;
                });
            }

        return $pendingAdjustment;
    }
    
    public static function checkAdjustmentLogs($date, $idacct) {
        $adjustmentLogs = AppAdjustment::select(
                'app_adjustment.idacct',
                'app_adjustment.date',
                'app_adjustment.stime as timein',
                'app_adjustment.etime as timeout',
                'shift.stime',
                'shift.ftime',
                'shift.break',
                'shift.reghrs')
            ->where('idacct', $idacct)->where('date', $date)->where('app_adjustment.status', 1)
            ->leftJoin('shift', 'app_adjustment.idshift', '=', 'shift.id')
            ->first();

        return $adjustmentLogs ?? [];
    }

    /**
     * Shared creation path for an attendance-adjustment record, used both by the
     * employee-portal filing flow (TKApplicationController) and by Resolution
     * Center's Timekeeper-initiated corrections. Callers must pass a `docnumber`
     * (kept caller-supplied so each already knows its own uniqueness scheme) and
     * `idacct`/`date`; `idpayperiod` is resolved from the date when omitted.
     */
    public static function createAdjustment(array $data): AppAdjustment
    {
        $idacct = $data['idacct'];
        $date = $data['date'];

        $exists = AppAdjustment::where('idacct', $idacct)
            ->where('date', $date)
            ->whereIn('status', [0, 1])
            ->exists();

        if ($exists) {
            throw new Exception('Attendance adjustment already exists for this date. Cancel the existing request first.');
        }

        $idpayperiod = $data['idpayperiod'] ?? null;
        if (!$idpayperiod) {
            $period = PayPeriod::where('period_start', '<=', $date)
                ->where('period_end', '>=', $date)
                ->first();
            $idpayperiod = $period->id ?? 0;
        }

        $adjustment = AppAdjustment::create([
            'docnumber' => $data['docnumber'],
            'idacct' => $idacct,
            'idshift' => $data['idshift'] ?? 0,
            'date' => $date,
            'stime' => $data['stime'] ?? null,
            'etime' => $data['etime'] ?? null,
            'hrs' => $data['hrs'] ?? 0.00,
            'remarks' => $data['remarks'] ?? null,
            'idpayperiod' => $idpayperiod,
            'approvers' => json_encode($data['approvers'] ?? []),
        ]);

        if (!empty($data['status'])) {
            $adjustment->status = $data['status'];
            $adjustment->save();
        }

        return $adjustment;
    }
}