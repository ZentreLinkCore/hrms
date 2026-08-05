<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use App\Models\AttendanceDispute;

class GetDisputesQuery extends Query
{
    public static function execute($params = [])
    {
        $query = AttendanceDispute::with('accountDetail');

        // Apply search filter (fullname, empid, or DIS-id)
        if (!empty($params['search'])) {
            $search = strtolower($params['search']);
            $query->where(function ($q) use ($search) {
                if (str_starts_with($search, 'dis-')) {
                    $idVal = (int)str_replace('dis-', '', $search);
                    $q->where('id', $idVal);
                } else {
                    $q->whereHas('accountDetail', function ($sq) use ($search) {
                        $sq->where('empid', 'like', "%{$search}%")
                           ->orWhere('fullname', 'like', "%{$search}%");
                    })->orWhere('id', 'like', "%{$search}%");
                }
            });
        }

        // Apply department/unit filter
        if (!empty($params['unit']) && $params['unit'] !== 'All') {
            $unit = $params['unit'];
            $query->whereHas('accountDetail', function ($sq) use ($unit) {
                $sq->where('unit', $unit);
            });
        }

        // Apply status filter
        if (!empty($params['status']) && $params['status'] !== 'All') {
            $query->where('status', $params['status']);
        }

        // Apply pay period / cutoff filter
        if (!empty($params['pay_period_id']) && $params['pay_period_id'] !== 'all') {
            $payPeriod = \App\Models\PayPeriod::find($params['pay_period_id']);
            if ($payPeriod && $payPeriod->period_start && $payPeriod->period_end) {
                $query->whereBetween('date', [$payPeriod->period_start, $payPeriod->period_end]);
            }
        }

        $disputes = $query->orderBy('created_at', 'desc')->get();

        return $disputes->map(function ($disp) {
            return [
                'id' => 'DIS-' . $disp->id,
                'empid' => $disp->accountDetail ? $disp->accountDetail->empid : 'EMP-000',
                'fullname' => $disp->accountDetail ? $disp->accountDetail->fullname : 'Unknown',
                'position' => $disp->accountDetail ? $disp->accountDetail->position : 'Employee',
                'unit' => $disp->accountDetail ? $disp->accountDetail->unit : 'Operations',
                'issue_type' => $disp->issue_type,
                'date' => $disp->date ? $disp->date->format('Y-m-d') : null,
                'description' => $disp->description,
                'status' => $disp->status,
                'submitted_at' => $disp->created_at->format('Y-m-d H:i:s'),
                'attachments' => $disp->attachments ?? [],
                'timeline' => $disp->timeline ?? [],
            ];
        });
    }
}
