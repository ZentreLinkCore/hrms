<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\global\GlobalController;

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
            'app_adjustment.approvers',
            'app_adjustment.file',
            'app_adjustment.date_approve',
            'app_adjustment.status',
            'app_adjustment.created_at',
            'app_adjustment.updated_at',
        )->where('app_adjustment.idacct', $idacct)
        ->whereBetween('app_adjustment.date', [$cutoff['period_start'], $cutoff['period_end']])
        ->leftJoin('accounts', 'app_adjustment.idacct', '=', 'accounts.id')
        ->paginate(3);
        
        foreach ($adjustment as $item) {
            $item->approver = GlobalController::getApproverName($item->approvers);
            unset($item->approvers);
        }
        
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
                'app_adjustment.approvers',
                'app_adjustment.file',
                'app_adjustment.date_approve',
                'app_adjustment.status',
                'app_adjustment.created_at',
                'app_adjustment.updated_at',
             )->where('app_adjustment.id', $id)
             ->leftJoin('accounts', 'app_adjustment.idacct', '=', 'accounts.id')
             ->first();
             
        if ($app_adjustment_details) {
            $app_adjustment_details->approver = GlobalController::getApproverName($app_adjustment_details->approvers);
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

    public static function application($cutoff_period) {
        if (empty($cutoff_period)) {
            return [
                'message' => 'No cutoff period provided.',
                'data' => []
            ];
        }
        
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
            ->whereBetween('app_adjustment.date', [$cutoff_period['period_start'], $cutoff_period['period_end']])
            ->get();
            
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
}
