<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\DB;

class GetPayrollExceptionsQuery extends Query
{
    public static function execute($params = [])
    {
        // 1. Resolve period
        if (empty($params['from']) && empty($params['to'])
            && !empty($params['period_key']) && str_contains($params['period_key'], '_')) {
            [$params['from'], $params['to']] = explode('_', $params['period_key']);
        }

        $cutoff = HandlePayPeriodQuery::handlePeriod($params);
        if (!is_array($cutoff) || empty($cutoff['id'])) {
            return [];
        }

        $periodId = $cutoff['id'];
        $tk_process_status = $cutoff['tk_process_status'] ?? 0;
        
        // Add support for UI review simulation
        if (isset($params['tk_open']) && ($params['tk_open'] === 'true' || $params['tk_open'] === true)) {
            $tk_process_status = 0;
        }

        $exceptions = [];

        // Exception 1: Timekeeping not closed
        if ($tk_process_status != 1) {
            $exceptions[] = [
                'issue_type' => 'Timekeeping',
                'description' => 'Timekeeping cutoff period is still open. Timesheets must be locked before payroll can close.',
                'resolve_link' => '/timekeeping/timesheet-closing'
            ];
        }

        // Fetch active employees
        $activeEmployees = AccountDetailVW::where('status', 1)->get();
        $employeeIds = $activeEmployees->pluck('id')->toArray();

        if (empty($employeeIds)) {
            return $exceptions;
        }

        // Fetch accountjobs
        $accountJobs = DB::table('accountjob')
            ->whereIn('idacct', $employeeIds)
            ->get()
            ->keyBy('idacct');

        // Fetch regular payroll run for the period
        $run = PayrollRun::where('idpayperiod', $periodId)
            ->where('cycle', 'regular')
            ->first();

        $runDetails = collect();
        if ($run) {
            $runDetails = PayrollRunDetail::where('idpayrun', $run->id)
                ->whereIn('idacct', $employeeIds)
                ->get()
                ->keyBy('idacct');
        }

        foreach ($activeEmployees as $emp) {
            $job = $accountJobs->get($emp->id);
            $detail = $runDetails->get($emp->id);

            // Exception 2: Unprocessed Employee
            if (!$detail) {
                $exceptions[] = [
                    'empid' => $emp->empid,
                    'fullname' => $emp->fullname,
                    'position' => $emp->position ?? 'N/A',
                    'unit' => $emp->unit ?? 'General',
                    'issue_type' => 'Unprocessed',
                    'description' => 'Calculations not yet processed for this cutoff.',
                    'resolve_link' => '/payroll/regular-cycle'
                ];
            }

            // Exception 3: No basic salary rate configured
            if (!$job || empty($job->salary) || (float) $job->salary <= 0) {
                $exceptions[] = [
                    'empid' => $emp->empid,
                    'fullname' => $emp->fullname,
                    'position' => $emp->position ?? 'N/A',
                    'unit' => $emp->unit ?? 'General',
                    'issue_type' => 'No Rate',
                    'description' => 'Employee has worked hours but has no basic salary rate configured.',
                    'resolve_link' => '/payroll/pay-groups'
                ];
            }

            // Exception 4: Negative Net Pay
            if ($detail && (float) $detail->net_pay < 0) {
                $exceptions[] = [
                    'empid' => $emp->empid,
                    'fullname' => $emp->fullname,
                    'position' => $emp->position ?? 'N/A',
                    'unit' => $emp->unit ?? 'General',
                    'issue_type' => 'Negative Net',
                    'description' => 'Anomalous net pay output detected (₱' . number_format($detail->net_pay, 2) . ') due to excess deductions.',
                    'resolve_link' => '/payroll/regular-cycle'
                ];
            }
        }

        return $exceptions;
    }
}
