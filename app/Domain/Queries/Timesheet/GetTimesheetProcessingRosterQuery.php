<?php

namespace App\Domain\Queries\Timesheet;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\TimesheetSummary;
use App\Models\TimesheetSummaryLeave;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;

class GetTimesheetProcessingRosterQuery extends Query
{
    public static function execute($params = [])
    {
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if (!$cutoff_period || empty($cutoff_period['id'])) {
            return [
                'employees' => [],
                'count' => 0
            ];
        }

        $periodId = $cutoff_period['id'];
        $periodIsLocked = isset($cutoff_period['tk_process_status']) && $cutoff_period['tk_process_status'] == 1;

        // Fetch active employees
        $activeEmployees = AccountDetailVW::leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.status',
                'employee_status.type as employee_type'
            )
            ->where('vw_accounts_details.status', 1)
            ->get();

        // Fetch timesheet summaries for this period
        $summaries = TimesheetSummary::where('idpayperiod', $periodId)
            ->get()
            ->keyBy('idacct');

        // Fetch per-leave-type breakdown rows for this period in one query
        $leaveBreakdownRows = TimesheetSummaryLeave::where('idpayperiod', $periodId)
            ->get()
            ->groupBy('idacct');  // grouped by employee account ID

        $list = [];
        foreach ($activeEmployees as $employee) {
            $summary = $summaries->get($employee->id);

            $hasSummary = !empty($summary);

            $reg_hrs = $hasSummary ? (float) $summary->reg_hrs : 0.0;
            $worked_hrs = $hasSummary ? (float) $summary->worked_hrs : 0.0;
            $ot_hrs = $hasSummary ? (float) $summary->ot_hrs : 0.0;
            $late_hrs = $hasSummary ? (float) $summary->late_hrs : 0.0;
            $ut_hrs = $hasSummary ? (float) $summary->ut_hrs : 0.0;
            $leaves_count = $hasSummary ? (float) $summary->leaves : 0.0;
            $absents = $hasSummary ? (float) $summary->absents : 0.0;

            // Determine individual processing status
            if ($periodIsLocked) {
                $processing_status = "Locked";
            } elseif ($hasSummary) {
                $processing_status = $summary->is_locked == 1 ? "Locked" : "Processed";
            } else {
                $processing_status = "Pending";
            }

            // Find last processed timestamp
            $last_processed = null;
            if ($hasSummary && $summary->updated_at) {
                $last_processed = $summary->updated_at->format('Y-m-d H:i:s');
            }

            // Build leave_breakdown array for this employee from the child table
            $empLeaveRows    = $leaveBreakdownRows->get($employee->id, collect());
            $leaveBreakdown  = $empLeaveRows->map(function ($row) {
                return [
                    'idleave'      => $row->idleave,
                    'leave_alias'  => $row->leave_alias,
                    'leave_type'   => $row->leave_type,
                    'days'         => (float) $row->days,
                    'is_carryover' => (int) $row->is_carryover,
                ];
            })->values()->toArray();

            $entry = [
                'empid'             => $employee->empid,
                'fullname'          => $employee->fullname,
                'position'          => $employee->position ?? 'N/A',
                'unit'              => $employee->unit ?? 'General',
                'employee_type'     => $employee->employee_type ?? 'Regular',
                'status'            => (int) $employee->status,
                'reg_hrs'           => round($reg_hrs, 2),
                'worked_hrs'        => round($worked_hrs, 2),
                'ot_hrs'            => round($ot_hrs, 2),
                'late_hrs'          => round($late_hrs, 2),
                'ut_hrs'            => round($ut_hrs, 2),
                'leaves'            => round($leaves_count, 2),
                'absents'           => round($absents, 2),
                'leave_breakdown'   => $leaveBreakdown,
                // Quick flag for the UI to show a carryover badge without looping
                'has_carryover_leaves' => collect($leaveBreakdown)->contains('is_carryover', 1),
                'processing_status' => $processing_status,
                'last_processed'    => $last_processed,
                'profile'           => ''
            ];

            foreach ([
                'h_sh', 'h_shrd', 'h_lh', 'h_lhrd', 'h_lsh', 'h_lshrd',
                'ot_reg', 'ot_rd', 'ot_sh', 'ot_shrd', 'ot_lh', 'ot_lhrd', 'ot_lsh', 'ot_lshrd',
                'np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd',
                'npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd'
            ] as $field) {
                $entry[$field] = $hasSummary && !is_null($summary->$field) ? round((float) $summary->$field, 2) : 0.00;
            }

            $list[] = $entry;
        }

        return [
            'employees' => $list,
            'count' => count($list)
        ];
    }
}
