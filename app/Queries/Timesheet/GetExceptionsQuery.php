<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use App\Models\AttendanceException;

class GetExceptionsQuery extends Query
{
    public static function execute($params = [])
    {
        $query = AttendanceException::with('accountDetail');

        // Apply search filter (fullname, empid, or EXC-id)
        if (!empty($params['search'])) {
            $search = strtolower($params['search']);
            $query->where(function ($q) use ($search) {
                if (str_starts_with($search, 'exc-')) {
                    $idVal = (int)str_replace('exc-', '', $search);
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

        // Apply severity filter
        if (!empty($params['severity']) && $params['severity'] !== 'All') {
            $query->where('severity', $params['severity']);
        }

        // Apply issue type filter
        if (!empty($params['issue_type']) && $params['issue_type'] !== 'All') {
            $query->where('issue_type', $params['issue_type']);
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

        $exceptions = $query->orderBy('created_at', 'desc')->get();

        return $exceptions->map(function ($exc) {
            return [
                'id' => 'EXC-' . $exc->id,
                'empid' => $exc->accountDetail ? $exc->accountDetail->empid : 'EMP-000',
                'fullname' => $exc->accountDetail ? $exc->accountDetail->fullname : 'Unknown',
                'position' => $exc->accountDetail ? $exc->accountDetail->position : 'Employee',
                'unit' => $exc->accountDetail ? $exc->accountDetail->unit : 'Operations',
                'issue_type' => $exc->issue_type,
                'date' => $exc->date ? $exc->date->format('Y-m-d') : null,
                'description' => $exc->description,
                'severity' => $exc->severity,
                'status' => $exc->status,
                'resolved_by' => $exc->resolved_by,
                'resolved_at' => $exc->resolved_at ? $exc->resolved_at->format('Y-m-d H:i:s') : null,
                'resolution_details' => $exc->resolution_details,
                'created_at' => $exc->created_at->format('Y-m-d H:i:s'),
            ];
        });
    }
}
