<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Actions\Payroll\ComputeWithholdingTaxAction;
use App\Actions\Payroll\ComputeDailyRateAction;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Queries\Separation\GetClearanceAccountabilitiesQuery;
use App\Models\AccountDetailVW;
use App\Models\AccountLeave;
use App\Models\AppLeave;
use App\Models\PayPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\EmployeeSeparation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ProcessFinalPayHandler extends Handler
{
    /**
     * Assemble and persist final-pay components for one or more separating employees.
     *
     * Computes:
     *   Earnings:
     *     ① last_salary               = worked_hrs in final cutoff × hourly_rate
     *     ② thirteenth_month_prorated = Σ basic pay (regular-cycle run_details this year) ÷ 12
     *     ③ leave_conversion          = convertible unused leave balance × daily_rate
     *     ④ separation_pay            = 0 (policy-driven; defaults to 0; HR adjusts externally)
     *     gross_pay = ① + ② + ③ + ④
     *
     *   Deductions:
     *     ⑤ accountability_deduction = GetClearanceAccountabilitiesQuery (employee_clearance)
     *     ⑥ loan_payoff              = 0 (TODO: wire payroll_loan.balance when loans.md is live)
     *     ⑦ SSS / PhilHealth / Pag-IBIG = full month amounts from accountjob
     *     ⑧ withholding_tax          = BIR Train Law table applied to taxable components
     *     total_deductions = ⑤ + ⑥ + ⑦ + ⑧
     *
     *   net_pay = gross_pay − total_deductions  (may be negative; surface for HR review)
     *
     * Gates:
     *   - Reject if pay_process_status = 1 (period closed/locked)
     *   - Skip employee if clearance_status ≠ Cleared (not endorsed by TK)
     *
     * Written to: payroll_run (cycle='final') + payroll_run_detail (including final-pay columns).
     *
     * @param array $params { emp_ids: string[], period: array, idacct: int }
     */
    public static function execute($params = [])
    {
        $tStart     = microtime(true);
        $queryCount = 0;
        $queryTimeMs = 0.0;
        DB::listen(function ($q) use (&$queryCount, &$queryTimeMs) {
            $queryCount++;
            $queryTimeMs += $q->time;
        });

        $empIds      = $params['emp_ids'] ?? [];
        $periodParams = $params['period']  ?? [];

        if (empty($empIds)) {
            throw new Exception('No employees specified for final pay processing.');
        }

        Log::info('[FINAL-PAY-PROCESS] Start', ['requested' => count($empIds)]);

        // Map period keys (frontend sends period_start/end; HandlePayPeriodQuery expects from/to)
        if (isset($periodParams['id']) && !isset($periodParams['idperiod'])) {
            $periodParams['idperiod'] = $periodParams['id'];
        }
        if (isset($periodParams['period_start']) && !isset($periodParams['from'])) {
            $periodParams['from'] = $periodParams['period_start'];
        }
        if (isset($periodParams['period_end']) && !isset($periodParams['to'])) {
            $periodParams['to'] = $periodParams['period_end'];
        }

        // Resolve period
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($periodParams);
        if (!$cutoff_period || empty($cutoff_period['id'])) {
            throw new Exception('Target pay period not found.');
        }

        $periodId  = $cutoff_period['id'];
        $payPeriod = PayPeriod::find($periodId);
        if (!$payPeriod) {
            throw new Exception('Target pay period not found in database.');
        }

        // Gate: period must not be locked
        if ($payPeriod->pay_process_status == 1) {
            throw new Exception('This pay period\'s payroll is already closed and locked.');
        }

        $tSetup = microtime(true);

        // Fetch separated employees matching requested empIds
        $latestSep = DB::table('employee_separation')
            ->select('idacct', DB::raw('MAX(id) as sep_id'))
            ->whereNull('deleted_at')
            ->groupBy('idacct');

        $employees = AccountDetailVW::query()
            ->leftJoinSub($latestSep, 'ls', 'ls.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('employee_separation as sep', 'sep.id', '=', 'ls.sep_id')
            ->leftJoin('tk_final_pay_audits', 'vw_accounts_details.id', '=', 'tk_final_pay_audits.account_id')
            ->whereIn('vw_accounts_details.empid', $empIds)
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.salary',
                'vw_accounts_details.daysmonth',
                'sep.separation_type as separation_reason',
                'sep.last_working_day as last_day',
                'sep.status as separation_status',
                'tk_final_pay_audits.ready_for_endorsement',
                'tk_final_pay_audits.daily_rate as audit_daily_rate'
            )
            ->get();

        $employeeDbIds = $employees->pluck('id')->toArray();

        // Rate data
        $accountJobs = DB::table('accountjob')
            ->whereIn('idacct', $employeeDbIds)
            ->get()
            ->keyBy('idacct');

        // Pre-fetch paygroup periods for BIR frequency resolution.
        $paygroupPeriods    = DB::table('paygroup')->pluck('period', 'id');
        $employeePaygroupId = $employees->pluck('idpaygrp', 'id');

        // Final cutoff timesheet summaries
        $summaries = DB::table('timesheet_summary')
            ->where('idpayperiod', $periodId)
            ->whereIn('idacct', $employeeDbIds)
            ->get()
            ->keyBy('idacct');

        // Resolve or create the final-pay payroll_run header
        $run = PayrollRun::firstOrCreate(
            ['idpayperiod' => $periodId, 'cycle' => 'final'],
            ['status' => 0, 'headcount' => 0, 'total_gross' => 0.00, 'total_net' => 0.00]
        );

        $setupMs = round((microtime(true) - $tSetup) * 1000);

        $processed           = 0;
        $skippedNoTimesheet  = 0;
        $skippedNoAccountJob = 0;
        $skippedNoSalary     = 0;
        $skippedNotCleared   = 0;
        $empTimings          = [];

        DB::transaction(function () use (
            $employees, $summaries, $accountJobs, $run, $periodId, $cutoff_period,
            $paygroupPeriods, $employeePaygroupId,
            &$processed, &$skippedNoTimesheet, &$skippedNoAccountJob,
            &$skippedNoSalary, &$skippedNotCleared, &$empTimings, $params
        ) {
            foreach ($employees as $employee) {
                $tEmp = microtime(true);

                // --- Clearance gate ---
                $sepStatus = $employee->separation_status ?? null;
                $isCleared = in_array($sepStatus, ['Cleared', 'Endorsed', 'Completed'], true)
                    || (bool) ($employee->ready_for_endorsement ?? false);

                if (!$isCleared) {
                    $skippedNotCleared++;
                    Log::info('[FINAL-PAY-PROCESS] Skipped — not cleared', ['empid' => $employee->empid]);
                    continue;
                }

                // --- Data checks ---
                $summary = $summaries->get($employee->id);
                if (!$summary) {
                    $skippedNoTimesheet++;
                    continue;
                }

                $job = $accountJobs->get($employee->id);
                if (!$job) {
                    $skippedNoAccountJob++;
                    continue;
                }

                $salary = (float) ($job->salary ?? $employee->salary ?? 0);
                if ($salary <= 0) {
                    $skippedNoSalary++;
                    continue;
                }

                // --- Rate resolution ---
                $dailyRate  = $employee->audit_daily_rate
                    ? (float) $employee->audit_daily_rate
                    : ComputeDailyRateAction::execute($salary, $job->daysmonth ?? null)['daily'];
                $hourlyRate = ComputeDailyRateAction::hourlyFromDaily($dailyRate);

                // --- Attendance (final cutoff) ---
                $worked_hrs   = (float) $summary->worked_hrs;
                $late_hrs     = (float) $summary->late_hrs;
                $ut_hrs       = (float) $summary->ut_hrs;
                $leaves_count = (float) $summary->leaves;
                $absents      = (float) $summary->absents;

                // ① last_salary: unpaid worked hours in the final cutoff × hourly rate
                $last_salary = round($worked_hrs * $hourlyRate, 2);

                // ② thirteenth_month_prorated: Σ basic_pay from regular-cycle run_details
                //    for the current calendar year, then ÷ 12.
                //    Falls back to monthly salary ÷ 12 if no prior regular-cycle records exist.
                $yearBasicSum = PayrollRunDetail::query()
                    ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
                    ->where('payroll_run.cycle', 'regular')
                    ->where('payroll_run_detail.idacct', $employee->id)
                    ->whereYear('payroll_run_detail.created_at', now()->year)
                    ->sum('payroll_run_detail.basic_pay');

                $thirteenth_month_prorated = $yearBasicSum > 0
                    ? round($yearBasicSum / 12, 2)
                    : round($salary / 12, 2); // fallback: 1 month's salary ÷ 12

                // ③ leave_conversion: convertible unused leave balance × daily_rate
                //    Reads only leaves flagged is_final_pay_convertible = true.
                $convertibleBalance = self::computeConvertibleLeaveBalance($employee->id);
                $leave_conversion   = round($convertibleBalance * $dailyRate, 2);

                // ④ separation_pay: 0 by default (policy-driven; HR enters via adjustment)
                $separation_pay = 0.00;

                // --- Gross pay ---
                $gross_pay = round($last_salary + $thirteenth_month_prorated + $leave_conversion + $separation_pay, 2);

                // ⑤ accountability_deduction: from employee_clearance (HR-owned)
                $acct = GetClearanceAccountabilitiesQuery::execute(['idacct' => $employee->id]);
                $accountability_deduction = round((float) $acct['total'], 2);

                // ⑥ loan_payoff: 0 until payroll_loan table is implemented (loans.md)
                // TODO(loans): replace with PayrollLoan::where('idacct', ...)->sum('balance') when live
                $loan_payoff = 0.00;

                // ⑦ Statutory deductions — full month amounts (Final Pay is a terminal payment)
                //    Use accountjob amounts directly; period_type gating not applied on final pay
                //    as this is the employee's last statutory contribution month.
                $sss        = round((float) ($job->sss_amount ?? 0), 2);
                $philhealth = round((float) ($job->philhealth_amount ?? 0), 2);
                $pagibig    = round((float) ($job->ibig_amount ?? 0), 2);

                // ⑧ Withholding tax (BIR Periodic Tax Table — TRAIN Law RR 2-2023)
                // Resolve employee's payroll frequency from paygroup.period → BIR frequency code.
                $paygroupId     = $employeePaygroupId->get($employee->id);
                $paygroupPeriod = $paygroupPeriods->get($paygroupId);
                $birFrequency   = ComputeWithholdingTaxAction::resolveFrequency($paygroupPeriod);

                $taxableIncome = $gross_pay - ($sss + $philhealth + $pagibig);
                $withholding_tax = ComputeWithholdingTaxAction::execute(
                    $taxableIncome,
                    ($job->internal_revenue ?? '') === 'Table-Based',
                    $birFrequency,
                    $cutoff_period['to'] ?? null
                );

                // --- Total deductions & net ---
                $total_deductions = round(
                    $accountability_deduction + $loan_payoff +
                    $sss + $philhealth + $pagibig + $withholding_tax,
                    2
                );
                $net_pay = round($gross_pay - $total_deductions, 2);
                // Note: net_pay may be negative; we persist it and surface for HR review (spec §5).

                // --- Write to payroll_run_detail ---
                PayrollRunDetail::updateOrCreate(
                    ['idpayrun' => $run->id, 'idacct' => $employee->id],
                    [
                        'idpayperiod'               => $periodId,
                        'salary'                    => $salary,
                        'daily_rate'                => $dailyRate,
                        'hourly_rate'               => $hourlyRate,
                        'worked_hrs'                => round($worked_hrs, 2),
                        'late_hrs'                  => round($late_hrs, 2),
                        'ut_hrs'                    => round($ut_hrs, 2),
                        'absent_days'               => round($absents, 2),
                        'leave_days'                => round($leaves_count, 2),

                        // Final-pay earnings breakdown
                        'last_salary'               => $last_salary,
                        'thirteenth_month_prorated' => $thirteenth_month_prorated,
                        'leave_conversion'          => $leave_conversion,
                        'separation_pay'            => $separation_pay,

                        // Standard earnings columns — map final-pay components onto existing schema
                        'basic_pay'                 => $last_salary,
                        'ot_pay'                    => 0.00,
                        'night_diff_pay'            => 0.00,
                        'holiday_pay'               => 0.00,
                        'leave_pay'                 => $leave_conversion,
                        'adjustments'               => $thirteenth_month_prorated + $separation_pay,
                        'gross_pay'                 => $gross_pay,

                        // Attendance deductions (no late/ut/absent deductions on final pay — last pay is settlement)
                        'late_deduction'            => 0.00,
                        'undertime_deduction'       => 0.00,
                        'absent_deduction'          => 0.00,

                        // Statutory
                        'sss'                       => $sss,
                        'sss_wisp'                  => 0.00,
                        'philhealth'                => $philhealth,
                        'pagibig'                   => $pagibig,
                        'withholding_tax'           => $withholding_tax,

                        // Final-pay deductions
                        'loan_payoff'               => $loan_payoff,
                        'accountability_deduction'  => $accountability_deduction,

                        // Other/aggregate deductions
                        'loans'                     => $loan_payoff,
                        'hdmf_loan'                 => 0.00,
                        'sss_loan'                  => 0.00,
                        'other_deductions'          => $accountability_deduction,
                        'total_deductions'          => $total_deductions,

                        'net_pay'                   => $net_pay,
                        'breakdown_json'            => [
                            'cycle'      => 'final',
                            'attendance' => [
                                'worked_hrs'  => round($worked_hrs, 2),
                                'late_hrs'    => round($late_hrs, 2),
                                'ut_hrs'      => round($ut_hrs, 2),
                                'absent_days' => round($absents, 2),
                                'leave_days'  => round($leaves_count, 2),
                            ],
                            'earnings'   => [
                                'last_salary'               => $last_salary,
                                'thirteenth_month_prorated' => $thirteenth_month_prorated,
                                'leave_conversion'          => $leave_conversion,
                                'separation_pay'            => $separation_pay,
                                'gross_pay'                 => $gross_pay,
                            ],
                            'deductions' => [
                                'accountability_deduction'  => $accountability_deduction,
                                'accountability_items'      => $acct['items'],
                                'loan_payoff'               => $loan_payoff,
                                'sss'                       => $sss,
                                'philhealth'                => $philhealth,
                                'pagibig'                   => $pagibig,
                                'withholding_tax'           => $withholding_tax,
                                'total_deductions'          => $total_deductions,
                            ],
                            'net_pay'       => $net_pay,
                            'negative_flag' => $net_pay < 0,
                        ],
                    ]
                );

                // Close the HR loop: final pay committed → separation 'Completed'.
                $sep = EmployeeSeparation::where('idacct', $employee->id)->latest('id')->first();
                if ($sep && $sep->status !== 'Completed') {
                    $sep->update(['status' => 'Completed']);
                }

                $empTimings[$employee->empid] = round((microtime(true) - $tEmp) * 1000);
                $processed++;
            }

            // Update payroll_run header totals
            if ($processed > 0) {
                $run->headcount    = PayrollRunDetail::where('idpayrun', $run->id)->count();
                $run->total_gross  = PayrollRunDetail::where('idpayrun', $run->id)->sum('gross_pay');
                $run->total_net    = PayrollRunDetail::where('idpayrun', $run->id)->sum('net_pay');
                $run->processed_by = $params['idacct'] ?? null;
                $run->processed_at = now();
                $run->save();
            }
        });

        $totalMs = round((microtime(true) - $tStart) * 1000);
        arsort($empTimings);
        $slowest = array_slice($empTimings, 0, 3, true);

        Log::info('[FINAL-PAY-PROCESS] Done', [
            'requested'             => count($empIds),
            'processed'             => $processed,
            'skipped_no_timesheet'  => $skippedNoTimesheet,
            'skipped_no_accountjob' => $skippedNoAccountJob,
            'skipped_no_salary'     => $skippedNoSalary,
            'skipped_not_cleared'   => $skippedNotCleared,
            'total_ms'              => $totalMs,
            'setup_ms'              => $setupMs,
            'db_queries'            => $queryCount,
            'db_time_ms'            => round($queryTimeMs),
            'slowest_emp_ms'        => $slowest,
        ]);

        return [
            'idpayrun'              => $run->id,
            'processed'             => $processed,
            'total_gross'           => (float) $run->total_gross,
            'total_net'             => (float) $run->total_net,
            'skipped_no_timesheet'  => $skippedNoTimesheet,
            'skipped_no_accountjob' => $skippedNoAccountJob,
            'skipped_no_salary'     => $skippedNoSalary,
            'skipped_not_cleared'   => $skippedNotCleared,
        ];
    }

    /**
     * Compute the total convertible unused leave balance for an employee.
     *
     * Only includes leave types where leaves.is_final_pay_convertible = true.
     * Balance = entitlement − used (approved) leaves.
     * Floors at 0 (no negative balance conversion).
     *
     * @param int $idacct
     * @return float  Total convertible leave days remaining
     */
    private static function computeConvertibleLeaveBalance(int $idacct): float
    {
        // Count used (approved) leaves per leave type
        $usedCounts = DB::table('app_leave')
            ->select('idleave', DB::raw('SUM(1) as used'))
            ->where('idacct', $idacct)
            ->where('status', 1)  // approved
            ->groupBy('idleave')
            ->pluck('used', 'idleave');

        // Fetch entitlements for convertible leave types only
        $entitlements = DB::table('account_leaves as a')
            ->join('leaves as l', 'a.idleave', '=', 'l.id')
            ->where('a.idacct', $idacct)
            ->where('l.is_final_pay_convertible', true)
            ->select('a.idleave', 'a.entitle')
            ->get();

        $totalConvertible = 0.0;
        foreach ($entitlements as $row) {
            $used    = (float) ($usedCounts[$row->idleave] ?? 0);
            $balance = max((float) $row->entitle - $used, 0.0);
            $totalConvertible += $balance;
        }

        return $totalConvertible;
    }
}
