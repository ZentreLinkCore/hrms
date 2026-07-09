<?php

namespace App\Domain\Handlers\Timesheet;

use App\Domain\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\TimesheetSummary;
use App\Models\TimesheetSummaryLeave;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Domain\Handlers\Timesheet\HandleTimesheet;
use Illuminate\Support\Facades\DB;
use Exception;

class ProcessTimesheetsHandler extends Handler
{
    public static function execute($params = [])
    {
        $empIds = $params['emp_ids'] ?? [];
        $periodParams = $params['period'] ?? [];

        if (empty($empIds)) {
            throw new Exception("No employees specified for processing.");
        }

        $cutoff_period = HandlePayPeriodQuery::handlePeriod($periodParams);
        if (!$cutoff_period || empty($cutoff_period['id'])) {
            throw new Exception("Target pay period not found.");
        }

        if (isset($cutoff_period['tk_process_status']) && $cutoff_period['tk_process_status'] == 1) {
            throw new Exception("This pay period is locked. Cannot process timesheets.");
        }

        $periodId = $cutoff_period['id'];

        // Fetch active accounts matching empIds
        $employees = AccountDetailVW::whereIn('empid', $empIds)
            ->where('status', 1)
            ->get();

        $employeeIds = $employees->pluck('id')->toArray();

        // 1. Bulk check which employees have locked summaries
        $lockedEmployeeIds = TimesheetSummary::whereIn('idacct', $employeeIds)
            ->where('idpayperiod', $periodId)
            ->where('is_locked', 1)
            ->pluck('idacct')
            ->toArray();

        // 2. Fetch all existing summaries in bulk
        $existingSummaries = TimesheetSummary::whereIn('idacct', $employeeIds)
            ->where('idpayperiod', $periodId)
            ->get()
            ->keyBy('idacct');

        // 3. Process inside a DB transaction to speed up disk commits
        DB::transaction(function () use ($employees, $lockedEmployeeIds, $cutoff_period, $periodId, $existingSummaries) {
            foreach ($employees as $employee) {
                if (in_array($employee->id, $lockedEmployeeIds)) {
                    // Skip locked employee timesheets
                    continue;
                }

                // Calculate details using existing HandleTimesheet details routine
                $timesheetDetails = HandleTimesheet::timesheet_details($cutoff_period, $employee->empid);

                if (empty($timesheetDetails) || empty($timesheetDetails['grandtotal'])) {
                    continue;
                }

                $grandtotal = $timesheetDetails['grandtotal'];

                $summaryRecord = $existingSummaries->get($employee->id);
                if (!$summaryRecord) {
                    $summaryRecord = new TimesheetSummary();
                    $summaryRecord->idacct = $employee->id;
                    $summaryRecord->idpayperiod = $periodId;
                }

                // Eagerly map calculation totals to summary record columns
                $summaryRecord->reg_hrs = is_numeric($grandtotal['reghrs'] ?? null) ? (float) $grandtotal['reghrs'] : 0.0;
                $summaryRecord->worked_hrs = is_numeric($grandtotal['acthrs'] ?? null) ? (float) $grandtotal['acthrs'] : 0.0;
                $summaryRecord->ot_hrs = is_numeric($grandtotal['ot'] ?? null) ? (float) $grandtotal['ot'] : 0.0;
                $summaryRecord->late_hrs = is_numeric($grandtotal['late'] ?? null) ? (float) $grandtotal['late'] : 0.0;
                $summaryRecord->ut_hrs = is_numeric($grandtotal['ut'] ?? null) ? (float) $grandtotal['ut'] : 0.0;
                $summaryRecord->leaves = is_numeric($grandtotal['leaves'] ?? null) ? (float) $grandtotal['leaves'] : 0.0;
                $summaryRecord->absents = is_numeric($grandtotal['absent'] ?? null) ? (float) $grandtotal['absent'] : 0.0;

                // Map detailed breakdown columns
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
                    $summaryRecord->$field = is_numeric($grandtotal[$field] ?? null) ? (float) $grandtotal[$field] : null;
                }

                $summaryRecord->save();

                // Upsert per-leave-type breakdown into the child table.
                // Delete existing rows first, then re-insert from fresh grandtotal data.
                TimesheetSummaryLeave::where('idacct', $employee->id)
                    ->where('idpayperiod', $periodId)
                    ->delete();

                $leaveBreakdown = $grandtotal['leave_breakdown'] ?? [];
                foreach ($leaveBreakdown as $lb) {
                    if (empty($lb['idleave']) && empty($lb['leave_alias'])) {
                        continue;
                    }
                    TimesheetSummaryLeave::create([
                        'idacct'       => $employee->id,
                        'idpayperiod'  => $periodId,
                        'idleave'      => $lb['idleave'] ?? null,
                        'leave_alias'  => $lb['leave_alias'] ?? null,
                        'leave_type'   => $lb['leave_type'] ?? null,
                        'days'         => round((float) ($lb['days'] ?? 0), 2),
                        'is_carryover' => (int) ($lb['is_carryover'] ?? 0),
                    ]);
                }
            }
        });

        return true;
    }
}
