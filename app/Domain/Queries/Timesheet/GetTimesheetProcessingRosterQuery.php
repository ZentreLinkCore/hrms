<?php

namespace App\Domain\Queries\Timesheet;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\TkTimesheetSummary;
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
        $summaries = TkTimesheetSummary::where('idpayperiod', $periodId)
            ->get()
            ->keyBy('idacct');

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

            $list[] = [
                'empid' => $employee->empid,
                'fullname' => $employee->fullname,
                'position' => $employee->position ?? 'N/A',
                'unit' => $employee->unit ?? 'General',
                'employee_type' => $employee->employee_type ?? 'Regular',
                'status' => (int) $employee->status,
                'reg_hrs' => round($reg_hrs, 2),
                'worked_hrs' => round($worked_hrs, 2),
                'ot_hrs' => round($ot_hrs, 2),
                'late_hrs' => round($late_hrs, 2),
                'ut_hrs' => round($ut_hrs, 2),
                'leaves' => round($leaves_count, 2),
                'absents' => round($absents, 2),
                'processing_status' => $processing_status,
                'last_processed' => $last_processed,
                'profile' => ''
            ];
        }

        return [
            'employees' => $list,
            'count' => count($list)
        ];
    }
}
