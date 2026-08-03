<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\TimesheetSummary;
use App\Models\TimesheetSummaryLeave;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\DB;

class GetTimesheetProcessingRosterQuery extends Query
{
    public static function execute($params = [])
    {
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if (!$cutoff_period || empty($cutoff_period['id'])) {
            return [
                'period' => $cutoff_period,
                'employees' => [],
                'count' => 0
            ];
        }

        $periodId = $cutoff_period['id'];
        $periodIsLocked = isset($cutoff_period['tk_process_status']) && $cutoff_period['tk_process_status'] == 1;

        // Fetch active employees
        $activeEmployees = AccountDetailVW::leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->leftJoin('paygroup', 'vw_accounts_details.idpaygrp', '=', 'paygroup.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.profile',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.status',
                'employee_status.type as employee_type',
                'paygroup.group as paygroup'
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
            ->groupBy('idacct');

        // Pre-fetch live fallback: approved leaves from app_leave for the period,
        // grouped by employee + leave type. Used only for employees whose child
        // table rows are missing (e.g., processed before the migration ran).
        $liveLeaveFallback = DB::table('app_leave')
            ->join('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->select(
                'app_leave.idacct',
                'app_leave.idleave',
                'leaves.alias as leave_alias',
                'leaves.type as leave_type',
                DB::raw('SUM(app_leave.days) as days')
            )
            ->whereBetween('app_leave.date', [
                $cutoff_period['period_start'],
                $cutoff_period['period_end']
            ])
            ->where('app_leave.status', 1)
            ->groupBy('app_leave.idacct', 'app_leave.idleave', 'leaves.alias', 'leaves.type')
            ->get()
            ->groupBy('idacct');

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

            // Determine individual processing status:
            // If employee summary exists, respect summary->is_locked (allowing single employee unlock)
            if ($hasSummary) {
                $processing_status = ((int) $summary->is_locked === 1) ? "Locked" : "Processed";
            } else {
                $processing_status = $periodIsLocked ? "Locked" : "Pending";
            }

            // Find last processed timestamp
            $last_processed = null;
            if ($hasSummary && $summary->updated_at) {
                $last_processed = $summary->updated_at->format('Y-m-d H:i:s');
            }

            // Build leave_breakdown from the child table
            $empLeaveRows = $leaveBreakdownRows->get($employee->id, collect());
            $leaveBreakdown = $empLeaveRows->map(function ($row) {
                return [
                    'idleave'      => $row->idleave,
                    'leave_alias'  => $row->leave_alias,
                    'leave_type'   => $row->leave_type,
                    'days'         => (float) $row->days,
                    'is_carryover' => (int) $row->is_carryover,
                ];
            })->values()->toArray();

            // Live fallback: if child table is empty but employee has leaves,
            // use the pre-fetched bulk map (avoids N+1 queries).
            // Covers employees processed before the timesheet_summary_leaves table existed.
            if (empty($leaveBreakdown) && $leaves_count > 0 && $hasSummary) {
                $leaveBreakdown = ($liveLeaveFallback->get($employee->id, collect()))
                    ->map(fn($r) => [
                        'idleave'      => $r->idleave,
                        'leave_alias'  => $r->leave_alias,
                        'leave_type'   => $r->leave_type,
                        'days'         => (float) $r->days,
                        'is_carryover' => 0,
                    ])
                    ->values()
                    ->toArray();
            }

            $entry = [
                'empid'             => $employee->empid,
                'fullname'          => $employee->fullname,
                'position'          => $employee->position ?? 'N/A',
                'unit'              => $employee->unit ?? 'General',
                'employee_type'     => $employee->employee_type ?? 'Regular',
                'paygroup'          => $employee->paygroup ?? 'General',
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
                'profile'           => $employee->profile ?? ''
            ];

            foreach ([
                'h_sh', 'h_shrd', 'h_lh', 'h_lhrd', 'h_lsh', 'h_lshrd',
                'ot_reg', 'ot_rd', 'ot_sh', 'ot_shrd', 'ot_lh', 'ot_lhrd', 'ot_lsh', 'ot_lshrd',
                'np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd',
                'npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd',
                'adj_aa_reg', 'adj_aa_rd', 'adj_aa_sh', 'adj_aa_shrd', 'adj_aa_lh', 'adj_aa_lhrd', 'adj_aa_lsh', 'adj_aa_lshrd',
                'adj_ot_reg', 'adj_ot_rd', 'adj_ot_sh', 'adj_ot_shrd', 'adj_ot_lh', 'adj_ot_lhrd', 'adj_ot_lsh', 'adj_ot_lshrd',
                'adj_np_reg', 'adj_np_rd', 'adj_np_sh', 'adj_np_shrd', 'adj_np_lh', 'adj_np_lhrd', 'adj_np_lsh', 'adj_np_lshrd',
                'adj_npot_reg', 'adj_npot_rd', 'adj_npot_sh', 'adj_npot_shrd', 'adj_npot_lh', 'adj_npot_lhrd', 'adj_npot_lsh', 'adj_npot_lshrd'
            ] as $field) {
                $entry[$field] = $hasSummary && !is_null($summary->$field) ? round((float) $summary->$field, 2) : 0.00;
            }

            $list[] = $entry;
        }

        return [
            'period' => $cutoff_period,
            'employees' => $list,
            'count' => count($list)
        ];
    }
}
