<?php

namespace App\Domain\Queries\Timesheet;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\TimesheetSummary;
use App\Domain\Handlers\Timesheet\HandleTimesheet;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;

/**
 * Shared builder for the timesheet report pages (tardiness, undertime, overtime,
 * absences, night premium).
 *
 * Instead of reading the persisted `timesheet_summary` table (which is only
 * populated once a period has been processed), this computes each active
 * employee's totals LIVE from the raw timesheet data using the exact same
 * routine that Timesheet Details and the processing step use
 * (HandleTimesheet::timesheet_details). This guarantees the reports reflect the
 * same numbers a user sees on the Timesheet Details page, whether or not the
 * period has been processed.
 *
 * Each report query calls build() to get the full per-employee row set and then
 * applies its own metric filter (e.g. late_hrs > 0).
 */
class BuildTimesheetReportRowsQuery extends Query
{
    /**
     * The detailed breakdown / adjustment columns carried on every row.
     */
    private const BREAKDOWN_FIELDS = [
        'h_sh', 'h_shrd', 'h_lh', 'h_lhrd', 'h_lsh', 'h_lshrd',
        'ot_reg', 'ot_rd', 'ot_sh', 'ot_shrd', 'ot_lh', 'ot_lhrd', 'ot_lsh', 'ot_lshrd',
        'np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd',
        'npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd',
        'adj_aa_reg', 'adj_aa_rd', 'adj_aa_sh', 'adj_aa_shrd', 'adj_aa_lh', 'adj_aa_lhrd', 'adj_aa_lsh', 'adj_aa_lshrd',
        'adj_ot_reg', 'adj_ot_rd', 'adj_ot_sh', 'adj_ot_shrd', 'adj_ot_lh', 'adj_ot_lhrd', 'adj_ot_lsh', 'adj_ot_lshrd',
        'adj_np_reg', 'adj_np_rd', 'adj_np_sh', 'adj_np_shrd', 'adj_np_lh', 'adj_np_lhrd', 'adj_np_lsh', 'adj_np_lshrd',
        'adj_npot_reg', 'adj_npot_rd', 'adj_npot_sh', 'adj_npot_shrd', 'adj_npot_lh', 'adj_npot_lhrd', 'adj_npot_lsh', 'adj_npot_lshrd',
    ];

    /**
     * Build the full live-computed row set for a period.
     *
     * @return array{period: array|null, employees: array}
     */
    public static function build($params = [])
    {
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if (!is_array($cutoff_period) || empty($cutoff_period['period_start']) || empty($cutoff_period['period_end'])) {
            return ['period' => null, 'employees' => []];
        }

        $periodIsLocked = isset($cutoff_period['tk_process_status']) && $cutoff_period['tk_process_status'] == 1;

        // Active employees with the fields the report tables & filters need.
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

        // Persisted summaries are used ONLY to surface processing status /
        // last-processed timestamp; the numeric totals are always computed live.
        $summaries = collect();
        if (!empty($cutoff_period['id'])) {
            $summaries = TimesheetSummary::where('idpayperiod', $cutoff_period['id'])
                ->get()
                ->keyBy('idacct');
        }

        // Resolve period-scoped data (holidays + prior period) once for the whole batch.
        $sharedPeriodData = HandleTimesheet::buildSharedPeriodData($cutoff_period);

        $rows = [];
        foreach ($activeEmployees as $employee) {
            $details = HandleTimesheet::timesheet_details($cutoff_period, $employee->empid, $sharedPeriodData);
            $grandtotal = is_array($details) ? ($details['grandtotal'] ?? null) : null;

            // calculateGrandTotals returns a non-array (JsonResponse) when there
            // are no timesheet rows; skip such employees — nothing to report.
            if (!is_array($grandtotal)) {
                continue;
            }

            $summary = $summaries->get($employee->id);
            $hasSummary = !empty($summary);

            if ($periodIsLocked) {
                $processing_status = "Locked";
            } elseif ($hasSummary) {
                $processing_status = $summary->is_locked == 1 ? "Locked" : "Processed";
            } else {
                $processing_status = "Pending";
            }

            $last_processed = null;
            if ($hasSummary && $summary->updated_at) {
                $last_processed = $summary->updated_at->format('Y-m-d H:i:s');
            }

            $leaveBreakdown = is_array($grandtotal['leave_breakdown'] ?? null)
                ? $grandtotal['leave_breakdown']
                : [];

            $entry = [
                'empid'                => $employee->empid,
                'fullname'             => $employee->fullname,
                'position'             => $employee->position ?? 'N/A',
                'unit'                 => $employee->unit ?? 'General',
                'employee_type'        => $employee->employee_type ?? 'Regular',
                'status'               => (int) $employee->status,
                'reg_hrs'              => round((float) ($grandtotal['reghrs'] ?? 0), 2),
                'worked_hrs'           => round((float) ($grandtotal['acthrs'] ?? 0), 2),
                'ot_hrs'               => round((float) ($grandtotal['ot'] ?? 0), 2),
                'late_hrs'             => round((float) ($grandtotal['late'] ?? 0), 2),
                'ut_hrs'               => round((float) ($grandtotal['ut'] ?? 0), 2),
                'leaves'               => round((float) ($grandtotal['leaves'] ?? 0), 2),
                'absents'              => round((float) ($grandtotal['absent'] ?? 0), 2),
                'leave_breakdown'      => $leaveBreakdown,
                'has_carryover_leaves' => collect($leaveBreakdown)->contains('is_carryover', 1),
                'processing_status'    => $processing_status,
                'last_processed'       => $last_processed,
                'profile'              => '',
            ];

            foreach (self::BREAKDOWN_FIELDS as $field) {
                $entry[$field] = round((float) ($grandtotal[$field] ?? 0), 2);
            }

            $rows[] = $entry;
        }

        return ['period' => $cutoff_period, 'employees' => $rows];
    }
}
