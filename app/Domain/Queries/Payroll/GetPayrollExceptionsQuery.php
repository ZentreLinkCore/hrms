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

        $cycle = $params['cycle'] ?? 'regular';

        if ($cycle === '13th') {
            $year = date('Y');
            if (!empty($params['from'])) {
                $year = \Carbon\Carbon::parse($params['from'])->year;
            } elseif (!empty($params['year'])) {
                $year = (int)$params['year'];
            }

            $payPeriod = \App\Models\ThirteenthMonthPeriod::where('year', $year)->first();
            if (!$payPeriod) {
                return [];
            }
            $periodId = $payPeriod->id;
            $tk_process_status = 1; // Always closed for 13th month
        } else {
            $cutoff = HandlePayPeriodQuery::handlePeriod($params);
            if (!is_array($cutoff) || empty($cutoff['id'])) {
                return [];
            }
            $periodId = $cutoff['id'];
            $tk_process_status = $cutoff['tk_process_status'] ?? 0;
        }
        
        // Add support for UI review simulation
        if (isset($params['tk_open']) && ($params['tk_open'] === 'true' || $params['tk_open'] === true) && $cycle !== '13th') {
            $tk_process_status = 0;
        }

        $exceptions = [];

        // Exception 1: Timekeeping not closed.
        // While tk is still open, payroll-side exceptions (unprocessed/no rate/negative net) are not
        // meaningful yet — the period gate blocker is the only thing that should surface until tk closes.
        if ($tk_process_status != 1) {
            $exceptions[] = [
                'issue_type' => 'Timekeeping',
                'description' => 'Timekeeping cutoff period is still open. Timesheets must be locked before payroll can close.',
                'resolve_link' => '/timekeeping/timesheet-closing'
            ];
        } else {
            // Fetch unprocessed employees (status = 1 and no payroll run detail exists for this run)
            $unprocessedEmployees = AccountDetailVW::where('status', 1)
                ->whereNotExists(function ($query) use ($periodId, $cycle) {
                    $query->select(DB::raw(1))
                        ->from('payroll_run_detail')
                        ->join('payroll_run', 'payroll_run.id', '=', 'payroll_run_detail.idpayrun')
                        ->whereColumn('payroll_run_detail.idacct', 'vw_accounts_details.id')
                        ->where('payroll_run.idpayperiod', $periodId)
                        ->where('payroll_run.cycle', $cycle);
                })
                ->get();

            // Fetch employees with No Rate configured (salary is null or <= 0)
            $noRateEmployees = AccountDetailVW::where('status', 1)
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('accountjob')
                        ->whereColumn('accountjob.idacct', 'vw_accounts_details.id')
                        ->where('accountjob.salary', '>', 0);
                })
                ->get();

            // Fetch negative net pay run details for active employees
            $negativeNetDetails = PayrollRunDetail::select('payroll_run_detail.*', 'vw_accounts_details.empid', 'vw_accounts_details.fullname', 'vw_accounts_details.position', 'vw_accounts_details.unit')
                ->join('payroll_run', 'payroll_run.id', '=', 'payroll_run_detail.idpayrun')
                ->join('vw_accounts_details', 'vw_accounts_details.id', '=', 'payroll_run_detail.idacct')
                ->where('vw_accounts_details.status', 1)
                ->where('payroll_run.idpayperiod', $periodId)
                ->where('payroll_run.cycle', $cycle)
                ->where('payroll_run_detail.net_pay', '<', 0)
                ->get();

            // Add Unprocessed
            foreach ($unprocessedEmployees as $emp) {
                $exceptions[] = [
                    'empid' => $emp->empid,
                    'fullname' => $emp->fullname,
                    'position' => $emp->position ?? 'N/A',
                    'unit' => $emp->unit ?? 'General',
                    'issue_type' => 'Unprocessed',
                    'description' => $cycle === '13th'
                        ? '13th Month Pay calculations not yet processed for this year.'
                        : 'Calculations not yet processed for this cutoff.',
                    'resolve_link' => $cycle === '13th' ? '/payroll/13th-month-pay' : '/payroll/regular-cycle'
                ];
            }

            // Add No Rate
            foreach ($noRateEmployees as $emp) {
                $exceptions[] = [
                    'empid' => $emp->empid,
                    'fullname' => $emp->fullname,
                    'position' => $emp->position ?? 'N/A',
                    'unit' => $emp->unit ?? 'General',
                    'issue_type' => 'No Rate',
                    'description' => $cycle === '13th'
                        ? 'Employee has no basic salary rate configured to compute 13th month basics.'
                        : 'Employee has worked hours but has no basic salary rate configured.',
                    'resolve_link' => '/payroll/pay-groups'
                ];
            }

            // Add Negative Net
            foreach ($negativeNetDetails as $detail) {
                $exceptions[] = [
                    'empid' => $detail->empid,
                    'fullname' => $detail->fullname,
                    'position' => $detail->position ?? 'N/A',
                    'unit' => $detail->unit ?? 'General',
                    'issue_type' => 'Negative Net',
                    'description' => $cycle === '13th'
                        ? 'Anomalous net pay output detected (₱' . number_format($detail->net_pay, 2) . ').'
                        : 'Anomalous net pay output detected (₱' . number_format($detail->net_pay, 2) . ') due to excess deductions.',
                    'resolve_link' => $cycle === '13th' ? '/payroll/13th-month-pay' : '/payroll/regular-cycle'
                ];
            }
        }

        $page = isset($params['page']) ? (int)$params['page'] : null;
        $perPage = isset($params['per_page']) ? (int)$params['per_page'] : null;

        if ($page && $perPage) {
            $total = count($exceptions);
            $sliced = array_slice($exceptions, ($page - 1) * $perPage, $perPage);
            return [
                'data' => $sliced,
                'total' => $total,
                'current_page' => $page,
                'per_page' => $perPage
            ];
        }

        return $exceptions;
    }
}
