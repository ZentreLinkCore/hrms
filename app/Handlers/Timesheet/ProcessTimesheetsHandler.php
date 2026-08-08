<?php

namespace App\Handlers\Timesheet;

use App\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\TimesheetSummary;
use App\Models\TimesheetSummaryLeave;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Handlers\Timesheet\HandleTimesheet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ProcessTimesheetsHandler extends Handler
{
    public static function execute($params = [])
    {
        // --- Performance instrumentation -------------------------------------
        // Wall-clock + DB usage for this processing run. Grep the log for
        // "[TIMESHEET-PROCESS]" to see timing breakdowns.
        $tStart = microtime(true);
        $queryCount = 0;
        $queryTimeMs = 0.0;
        DB::listen(function ($q) use (&$queryCount, &$queryTimeMs) {
            $queryCount++;
            $queryTimeMs += $q->time; // milliseconds
        });
        // ---------------------------------------------------------------------

        $empIds = $params['emp_ids'] ?? [];
        $periodParams = $params['period'] ?? [];

        if (empty($empIds)) {
            throw new Exception("No employees specified for processing.");
        }

        Log::info('[TIMESHEET-PROCESS] Start', [
            'requested' => count($empIds),
        ]);

        $cutoff_period = HandlePayPeriodQuery::handlePeriod($periodParams);
        if (!$cutoff_period || empty($cutoff_period['id'])) {
            throw new Exception("Target pay period not found.");
        }

        $periodId = $cutoff_period['id'];

        $tSetup = microtime(true);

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

        // Period-scoped data (holidays + prior period) is identical for every
        // employee in this cutoff — resolve it once instead of per iteration.
        $sharedPeriodData = HandleTimesheet::buildSharedPeriodData($cutoff_period);

        $setupMs = round((microtime(true) - $tSetup) * 1000);

        // Per-run counters/timings for the summary log.
        $processed = 0;
        $skippedLocked = 0;
        $empTimings = []; // empid => ms spent calculating+saving

        // 3. Process inside a DB transaction to speed up disk commits
        DB::transaction(function () use ($employees, $lockedEmployeeIds, $cutoff_period, $periodId, $existingSummaries, $sharedPeriodData, &$processed, &$skippedLocked, &$empTimings) {
            foreach ($employees as $employee) {
                if (in_array($employee->id, $lockedEmployeeIds)) {
                    // Skip locked employee timesheets
                    $skippedLocked++;
                    continue;
                }

                $tEmp = microtime(true);

                // Calculate details using existing HandleTimesheet details routine
                $timesheetDetails = HandleTimesheet::timesheet_details($cutoff_period, $employee->empid, $sharedPeriodData);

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

                $empTimings[$employee->empid] = round((microtime(true) - $tEmp) * 1000);
                $processed++;
            }
        });

        // --- Summary log -----------------------------------------------------
        $totalMs = round((microtime(true) - $tStart) * 1000);
        arsort($empTimings); // slowest first
        $slowest = array_slice($empTimings, 0, 3, true);

        Log::info('[TIMESHEET-PROCESS] Done', [
            'requested'      => count($empIds),
            'processed'      => $processed,
            'skipped_locked' => $skippedLocked,
            'total_ms'       => $totalMs,
            'setup_ms'       => $setupMs,
            'avg_per_emp_ms' => $processed > 0 ? round(array_sum($empTimings) / $processed) : 0,
            'slowest_emp_ms' => $slowest,   // [empid => ms] top 3
            'db_queries'     => $queryCount,
            'db_time_ms'     => round($queryTimeMs),
        ]);

        // Record or update audit trail entry in translog (consolidates batch runs into 1 single log entry)
        if ($processed > 0) {
            $pStart = $cutoff_period['period_start'] ?? '';
            $pEnd = $cutoff_period['period_end'] ?? '';
            $userId = \Illuminate\Support\Facades\Auth::id() ?: ($params['user_id'] ?? null);
            $resolvedUserId = \App\Models\TransLog::resolveUserId($userId);

            $totalInPeriod = \App\Models\TimesheetSummary::where('idpayperiod', $periodId)->count();

            $recentLog = \App\Models\TransLog::where('module', \App\Models\TransLog::MODULE_TIMESHEET_PROCESSING)
                ->where('createdby', $resolvedUserId)
                ->where('created_at', '>=', now()->subMinutes(3))
                ->orderBy('id', 'desc')
                ->first();

            if ($recentLog) {
                $recentLog->update([
                    'action' => "Calculated & processed timesheets for {$totalInPeriod} employee(s) (Period: {$pStart} - {$pEnd})",
                    'updated_at' => now(),
                ]);
            } else {
                \App\Models\TransLog::logAction(
                    "Calculated & processed timesheets for {$totalInPeriod} employee(s) (Period: {$pStart} - {$pEnd})",
                    [],
                    ['processed_count' => $totalInPeriod, 'period_id' => $periodId],
                    \App\Models\TransLog::MODULE_TIMESHEET_PROCESSING,
                    request(),
                    \App\Models\TransLog::ACTION_UPDATE,
                    $resolvedUserId
                );
            }
        }

        // Invalidate dashboard cache for this pay period so progress bar reflects immediately
        \Illuminate\Support\Facades\Cache::forget("tk_dashboard:{$periodId}:" . date('Y-m-d'));

        return true;
    }
}
