<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use Illuminate\Support\Facades\DB;

class GetTimesheetAdjustmentsQuery extends Query
{
    public static function execute($params = [])
    {
        $search = $params['search'] ?? null;
        $status = $params['status'] ?? null;
        $adjustmentType = $params['adjustment_type'] ?? null;

        // Base queries for each type
        $qAdjustment = DB::table('app_adjustment')
            ->select('id', DB::raw("'Logsheet' as adjustment_type"), 'idacct', 'date', 'remarks', 'status', 'created_at', 'date_approve', 'cancel_reason');

        $qShift = DB::table('app_shift')
            ->select('id', DB::raw("'Change Shift' as adjustment_type"), 'idacct', 'date', 'remarks', 'status', 'created_at', 'date_approve', 'cancel_reason');

        $qOvertime = DB::table('app_overtime')
            ->select('id', DB::raw("'Overtime' as adjustment_type"), 'idacct', 'date', 'remarks', 'status', 'created_at', 'date_approve', 'cancel_reason');

        $qObt = DB::table('app_obt')
            ->select('id', DB::raw("'Official Business Trip' as adjustment_type"), 'idacct', 'date', 'remarks', 'status', 'created_at', 'date_approve', 'cancel_reason');

        $qLeave = DB::table('app_leave')
            ->select('id', DB::raw("'Leaves' as adjustment_type"), 'idacct', 'date', 'remarks', 'status', 'created_at', 'date_approve', 'cancel_reason');

        // Apply type filtering early if a single type is selected (optimizes SQL query execution)
        if ($adjustmentType && $adjustmentType !== 'All') {
            if ($adjustmentType === 'Logsheet') {
                $unionQuery = $qAdjustment;
            } elseif ($adjustmentType === 'Change Shift') {
                $unionQuery = $qShift;
            } elseif ($adjustmentType === 'Overtime') {
                $unionQuery = $qOvertime;
            } elseif ($adjustmentType === 'Official Business Trip') {
                $unionQuery = $qObt;
            } elseif ($adjustmentType === 'Leaves') {
                $unionQuery = $qLeave;
            } else {
                // Return empty if invalid type
                return [];
            }
        } else {
            // Union all 5 tables
            $unionQuery = $qAdjustment
                ->unionAll($qShift)
                ->unionAll($qOvertime)
                ->unionAll($qObt)
                ->unionAll($qLeave);
        }

        // Wrap the union in a subquery and join with vw_accounts_details
        $query = DB::table(DB::raw("({$unionQuery->toSql()}) as adj"))
            ->mergeBindings($unionQuery)
            ->leftJoin('vw_accounts_details', 'adj.idacct', '=', 'vw_accounts_details.id')
            ->select(
                'adj.id',
                'adj.adjustment_type',
                'adj.idacct',
                'adj.date',
                'adj.remarks',
                'adj.status',
                'adj.created_at',
                'adj.date_approve',
                'adj.cancel_reason',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.unit',
                'vw_accounts_details.position'
            );

        // Apply status filter
        if ($status && $status !== 'All') {
            $statusMap = [
                'Pending' => 0,
                'Approved' => 1,
                'Rejected' => 2,
            ];
            if (isset($statusMap[$status])) {
                $query->where('adj.status', $statusMap[$status]);
            }
        }

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('adj.remarks', 'like', "%{$search}%");
            });
        }

        // Sort by created_at desc
        $query->orderBy('adj.created_at', 'desc');

        $results = $query->get();

        // Unique ID Prefixes Map
        $prefixMap = [
            'Logsheet' => 'AA',
            'Change Shift' => 'CS',
            'Overtime' => 'OT',
            'Official Business Trip' => 'OB',
            'Leaves' => 'LV',
        ];

        // Status names map
        $statusNamesMap = [
            0 => 'Pending',
            1 => 'Approved',
            2 => 'Rejected',
        ];

        return $results->map(function ($row) use ($prefixMap, $statusNamesMap) {
            $prefix = $prefixMap[$row->adjustment_type] ?? 'ADJ';
            
            return [
                'id' => "{$prefix}-{$row->id}",
                'empid' => $row->empid ?? '',
                'fullname' => $row->fullname ?? 'Employee',
                'unit' => $row->unit ?? 'Operations',
                'adjustment_type' => $row->adjustment_type,
                'date' => $row->date,
                'details' => $row->remarks ?? '',
                'status' => $statusNamesMap[$row->status] ?? 'Pending',
                'submitted_at' => $row->created_at ? date('Y-m-d H:i:s', strtotime($row->created_at)) : '',
                'reason' => '',
                'approved_by' => $row->status != 0 ? 'Timekeeper Admin' : null,
                'approved_at' => $row->date_approve ? date('Y-m-d H:i:s', strtotime($row->date_approve)) : null,
                'comments' => $row->cancel_reason ?? '',
            ];
        });
    }
}
