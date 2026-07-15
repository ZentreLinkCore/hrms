<?php

namespace App\Domain\Handlers\Payroll;

use App\Domain\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\TimesheetSummary;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ProcessPayrollHandler extends Handler
{
    public static function execute($params = [])
    {
        // --- Performance instrumentation -------------------------------------
        $tStart = microtime(true);
        $queryCount = 0;
        $queryTimeMs = 0.0;
        DB::listen(function ($q) use (&$queryCount, &$queryTimeMs) {
            $queryCount++;
            $queryTimeMs += $q->time;
        });
        // ---------------------------------------------------------------------

        $empIds = $params['emp_ids'] ?? [];
        $periodParams = $params['period'] ?? [];

        if (empty($empIds)) {
            throw new Exception("No employees specified for processing.");
        }

        Log::info('[PAYROLL-PROCESS] Start', [
            'requested' => count($empIds),
        ]);

        // Map frontend parameters to the expected backend format
        if (isset($periodParams['id']) && !isset($periodParams['idperiod'])) {
            $periodParams['idperiod'] = $periodParams['id'];
        }
        if (isset($periodParams['period_start']) && !isset($periodParams['from'])) {
            $periodParams['from'] = $periodParams['period_start'];
        }
        if (isset($periodParams['period_end']) && !isset($periodParams['to'])) {
            $periodParams['to'] = $periodParams['period_end'];
        }

        // Resolve pay period
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($periodParams);
        if (!$cutoff_period || empty($cutoff_period['id'])) {
            throw new Exception("Target pay period not found.");
        }

        $periodId = $cutoff_period['id'];

        // Retrieve actual database columns for gating
        $payPeriod = PayPeriod::find($periodId);
        if (!$payPeriod) {
            throw new Exception("Target pay period not found in database.");
        }

        // Gate: Timekeeping must be closed/locked
        if ($payPeriod->tk_process_status != 1) {
            throw new Exception("Timekeeping for this period is not yet closed. Payroll cannot be processed.");
        }

        // Gate: Reject if payroll is finalized/closed
        if ($payPeriod->pay_process_status == 1) {
            throw new Exception("This pay period's payroll is already closed and locked.");
        }

        $periodType = (int) ($cutoff_period['period_type'] ?? 1); // 1 = 1st half, 2 = 2nd half, 3 = monthly

        $tSetup = microtime(true);

        // Fetch active accounts matching empIds
        $employees = AccountDetailVW::whereIn('empid', $empIds)
            ->where('status', 1)
            ->get();

        $employeeIds = $employees->pluck('id')->toArray();

        // Fetch existing timesheet summaries
        $summaries = TimesheetSummary::whereIn('idacct', $employeeIds)
            ->where('idpayperiod', $periodId)
            ->get()
            ->keyBy('idacct');

        // Fetch accountjobs (rates & setup)
        $accountJobs = DB::table('accountjob')
            ->whereIn('idacct', $employeeIds)
            ->get()
            ->keyBy('idacct');

        // Resolve or create payroll_run header
        $run = PayrollRun::firstOrCreate(
            ['idpayperiod' => $periodId, 'cycle' => 'regular'],
            ['status' => 0, 'headcount' => 0, 'total_gross' => 0.00, 'total_net' => 0.00]
        );

        $setupMs = round((microtime(true) - $tSetup) * 1000);

        // Counters
        $processed = 0;
        $skippedNoTimesheet = 0;
        $skippedNoAccountJob = 0;
        $empTimings = [];

        DB::transaction(function () use (
            $employees, $summaries, $accountJobs, $run, $periodId, $periodType,
            &$processed, &$skippedNoTimesheet, &$skippedNoAccountJob, &$empTimings
        ) {
            foreach ($employees as $employee) {
                $tEmp = microtime(true);

                $summary = $summaries->get($employee->id);
                if (!$summary) {
                    $skippedNoTimesheet++;
                    continue;
                }

                $job = $accountJobs->get($employee->id);
                if (!$job || empty($job->salary)) {
                    $skippedNoAccountJob++;
                    continue;
                }

                // 1. Rate Resolution
                $salary = (float) $job->salary;
                $daysMonth = !empty($job->daysmonth) ? (float) $job->daysmonth : 26.0833;
                $dailyRate = round($salary / $daysMonth, 4);
                $hourlyRate = round($dailyRate / 8, 4);

                $reg_hrs = (float) $summary->reg_hrs;
                $worked_hrs = (float) $summary->worked_hrs;
                $ot_hrs = (float) $summary->ot_hrs;
                $late_hrs = (float) $summary->late_hrs;
                $ut_hrs = (float) $summary->ut_hrs;
                $leaves_count = (float) $summary->leaves;
                $absents = (float) $summary->absents;

                // 2. Compute Basic Pay
                $semiMonthlyBasic = round($salary / 2, 2);
                $basic_pay = $semiMonthlyBasic;
                if ($job->basicpay == 1 && $reg_hrs > 0) {
                    $basic_pay = round(($worked_hrs / $reg_hrs) * $semiMonthlyBasic, 2);
                }

                // 3. Overtime Pay calculations (using hourly rate & standard multipliers).
                //    Each category is recorded (hrs + amount) for the payroll register;
                //    the total is summed raw then rounded once (identical to before).
                $otSpec = [
                    'ot_reg' => ['adj' => 'adj_ot_reg', 'mult' => 1.25],
                    'ot_rd' => ['adj' => 'adj_ot_rd', 'mult' => 1.30],
                    'ot_sh' => ['adj' => 'adj_ot_sh', 'mult' => 1.30],
                    'ot_shrd' => ['adj' => 'adj_ot_shrd', 'mult' => 1.50],
                    'ot_lh' => ['adj' => 'adj_ot_lh', 'mult' => 2.00],
                    'ot_lhrd' => ['adj' => 'adj_ot_lhrd', 'mult' => 2.60],
                    'ot_lsh' => ['adj' => 'adj_ot_lsh', 'mult' => 3.00],
                    'ot_lshrd' => ['adj' => 'adj_ot_lshrd', 'mult' => 3.90],
                ];
                $otCats = [];
                $ot_pay_raw = 0.0;
                foreach ($otSpec as $col => $cfg) {
                    $hrs = (float) $summary->$col + (float) $summary->{$cfg['adj']};
                    $raw = $hrs * $hourlyRate * $cfg['mult'];
                    $ot_pay_raw += $raw;
                    $otCats[$col] = ['hrs' => round($hrs, 2), 'amt' => round($raw, 2)];
                }
                $ot_pay = round($ot_pay_raw, 2);

                // 4. Night Differential Premium calculations (10% premium multiplier)
                $npSpec = [
                    'np_npreg' => ['adj' => 'adj_np_reg', 'mult' => 0.10],
                    'np_rd' => ['adj' => 'adj_np_rd', 'mult' => 1.30 * 0.10],
                    'np_sh' => ['adj' => 'adj_np_sh', 'mult' => 1.30 * 0.10],
                    'np_lh' => ['adj' => 'adj_np_lh', 'mult' => 2.00 * 0.10],
                    'npot_npot' => ['adj' => 'adj_npot_reg', 'mult' => 1.25 * 0.10],
                    'npot_rd' => ['adj' => 'adj_npot_rd', 'mult' => 1.30 * 1.25 * 0.10],
                    'npot_sh' => ['adj' => 'adj_npot_sh', 'mult' => 1.30 * 1.25 * 0.10],
                    'npot_lh' => ['adj' => 'adj_npot_lh', 'mult' => 2.00 * 1.25 * 0.10],
                ];
                $npCats = [];
                $night_diff_raw = 0.0;
                foreach ($npSpec as $col => $cfg) {
                    $hrs = (float) $summary->$col + (float) $summary->{$cfg['adj']};
                    $raw = $hrs * $hourlyRate * $cfg['mult'];
                    $night_diff_raw += $raw;
                    $npCats[$col] = ['hrs' => round($hrs, 2), 'amt' => round($raw, 2)];
                }
                $night_diff_pay = round($night_diff_raw, 2);

                // 5. Holiday Premiums ( Special = 30%, Legal = 100% )
                $holSpec = [
                    'h_sh' => ['adj' => 'adj_aa_sh', 'mult' => 0.30],
                    'h_shrd' => ['adj' => 'adj_aa_shrd', 'mult' => 0.50],
                    'h_lh' => ['adj' => 'adj_aa_lh', 'mult' => 1.00],
                    'h_lhrd' => ['adj' => 'adj_aa_lhrd', 'mult' => 1.50],
                    'h_lsh' => ['adj' => 'adj_aa_lsh', 'mult' => 2.00],
                    'h_lshrd' => ['adj' => 'adj_aa_lshrd', 'mult' => 2.50],
                ];
                $holCats = [];
                $holiday_raw = 0.0;
                foreach ($holSpec as $col => $cfg) {
                    $hrs = (float) $summary->$col + (float) $summary->{$cfg['adj']};
                    $raw = $hrs * $hourlyRate * $cfg['mult'];
                    $holiday_raw += $raw;
                    $holCats[$col] = ['hrs' => round($hrs, 2), 'amt' => round($raw, 2)];
                }
                $holiday_pay = round($holiday_raw, 2);

                // 6. Leaves Pay
                $leave_pay = round($leaves_count * $dailyRate, 2);
                if ($job->basicpay != 1) {
                    // Itemize leave pay out of basic pay to keep gross correct
                    $basic_pay = max($basic_pay - $leave_pay, 0.00);
                }

                // 7. Adjustments
                $adjustments = 0.00; // Handled per-run if necessary, defaults to 0.00

                // 8. Total Gross Earnings
                $gross_pay = round($basic_pay + $ot_pay + $night_diff_pay + $holiday_pay + $leave_pay + $adjustments, 2);

                // 9. Attendance Deductions
                $late_deduction = ($job->lates == 1) ? round($late_hrs * $hourlyRate, 2) : 0.00;
                $undertime_deduction = ($job->undertime == 1) ? round($ut_hrs * $hourlyRate, 2) : 0.00;
                $absent_deduction = ($job->absences == 1) ? round($absents * $dailyRate, 2) : 0.00;

                // 10. Statutory Deductions Gated by Cutoff Period
                $sss = 0.00;
                $sss_periods = json_decode($job->sss_period_type, true) ?? [];
                if (in_array($periodType, $sss_periods) || in_array((string)$periodType, $sss_periods)) {
                    $sss = round((float) $job->sss_amount, 2);
                }

                $philhealth = 0.00;
                $philhealth_periods = json_decode($job->philhealth_period_type, true) ?? [];
                if (in_array($periodType, $philhealth_periods) || in_array((string)$periodType, $philhealth_periods)) {
                    $philhealth = round((float) $job->philhealth_amount, 2);
                }

                $pagibig = 0.00;
                $ibig_periods = json_decode($job->ibig_period_type, true) ?? [];
                if (in_array($periodType, $ibig_periods) || in_array((string)$periodType, $ibig_periods)) {
                    $pagibig = round((float) $job->ibig_amount, 2);
                }

                // 11. Withholding Tax (BIR Train Law semi-monthly table)
                $taxableIncome = $gross_pay - ($sss + $philhealth + $pagibig);
                $withholding_tax = 0.00;
                if ($job->internal_revenue === 'Table-Based') {
                    if ($taxableIncome > 333333) {
                        $withholding_tax = 91770.83 + ($taxableIncome - 333333) * 0.35;
                    } elseif ($taxableIncome > 83333) {
                        $withholding_tax = 16770.83 + ($taxableIncome - 83333) * 0.30;
                    } elseif ($taxableIncome > 33333) {
                        $withholding_tax = 4270.83 + ($taxableIncome - 33333) * 0.25;
                    } elseif ($taxableIncome > 16667) {
                        $withholding_tax = 937.50 + ($taxableIncome - 16667) * 0.20;
                    } elseif ($taxableIncome > 10417) {
                        $withholding_tax = ($taxableIncome - 10417) * 0.15;
                    }
                }
                $withholding_tax = round($withholding_tax, 2);

                // 11b. Statutory split — WISP (MPF) employee share.
                // No WISP source configured yet (accountjob stores a single flat sss_amount),
                // so this stays 0.00 until a WISP contribution rule/field feeds it.
                $sss_wisp = 0.00;

                // 12. Loans & Other Deductions
                // No loans module/source yet — split columns stay 0.00 until fed.
                $hdmf_loan = 0.00; // Pag-IBIG (HDMF) loan amortization
                $sss_loan = 0.00;  // SSS salary loan amortization
                $loans = round($hdmf_loan + $sss_loan, 2); // Aggregate loan amortizations
                $other_deductions = 0.00;

                // 13. Summary Totals
                $total_deductions = round(
                    $late_deduction + $undertime_deduction + $absent_deduction +
                    $sss + $sss_wisp + $philhealth + $pagibig + $withholding_tax + $loans + $other_deductions,
                    2
                );
                
                $net_pay = round($gross_pay - $total_deductions, 2);

                // 14. Save Run details
                $detailRecord = PayrollRunDetail::updateOrCreate(
                    ['idpayrun' => $run->id, 'idacct' => $employee->id],
                    [
                        'idpayperiod' => $periodId,
                        'salary' => $salary,
                        'daily_rate' => $dailyRate,
                        'hourly_rate' => $hourlyRate,
                        'worked_hrs' => round($worked_hrs, 2),
                        'late_hrs' => round($late_hrs, 2),
                        'ut_hrs' => round($ut_hrs, 2),
                        'absent_days' => round($absents, 2),
                        'leave_days' => round($leaves_count, 2),
                        'basic_pay' => $basic_pay,
                        'ot_pay' => $ot_pay,
                        'night_diff_pay' => $night_diff_pay,
                        'holiday_pay' => $holiday_pay,
                        'leave_pay' => $leave_pay,
                        'adjustments' => $adjustments,
                        'gross_pay' => $gross_pay,
                        'late_deduction' => $late_deduction,
                        'undertime_deduction' => $undertime_deduction,
                        'absent_deduction' => $absent_deduction,
                        'sss' => $sss,
                        'sss_wisp' => $sss_wisp,
                        'philhealth' => $philhealth,
                        'pagibig' => $pagibig,
                        'withholding_tax' => $withholding_tax,
                        'loans' => $loans,
                        'hdmf_loan' => $hdmf_loan,
                        'sss_loan' => $sss_loan,
                        'other_deductions' => $other_deductions,
                        'total_deductions' => $total_deductions,
                        'net_pay' => $net_pay,
                        'breakdown_json' => [
                            'attendance' => [
                                'worked_hrs' => round($worked_hrs, 2),
                                'late_hrs' => round($late_hrs, 2),
                                'ut_hrs' => round($ut_hrs, 2),
                                'absent_days' => round($absents, 2),
                                'leave_days' => round($leaves_count, 2)
                            ],
                            // Per-category hours + amounts for the detailed payroll register
                            'categories' => [
                                'ot' => $otCats,
                                'night' => $npCats,
                                'holiday' => $holCats,
                            ],
                            'earnings' => [
                                'basic_pay' => $basic_pay,
                                'ot_pay' => $ot_pay,
                                'night_diff_pay' => $night_diff_pay,
                                'holiday_pay' => $holiday_pay,
                                'leave_pay' => $leave_pay,
                                'adjustments' => $adjustments,
                                'gross_pay' => $gross_pay
                            ],
                            'deductions' => [
                                'late_deduction' => $late_deduction,
                                'undertime_deduction' => $undertime_deduction,
                                'absent_deduction' => $absent_deduction,
                                'sss' => $sss,
                                'sss_wisp' => $sss_wisp,
                                'philhealth' => $philhealth,
                                'pagibig' => $pagibig,
                                'withholding_tax' => $withholding_tax,
                                'loans' => $loans,
                                'hdmf_loan' => $hdmf_loan,
                                'sss_loan' => $sss_loan,
                                'other_deductions' => $other_deductions,
                                'total_deductions' => $total_deductions
                            ],
                            'net_pay' => $net_pay
                        ]
                    ]
                );

                $empTimings[$employee->empid] = round((microtime(true) - $tEmp) * 1000);
                $processed++;
            }

            // Update run header totals
            if ($processed > 0) {
                $run->headcount = PayrollRunDetail::where('idpayrun', $run->id)->count();
                $run->total_gross = PayrollRunDetail::where('idpayrun', $run->id)->sum('gross_pay');
                $run->total_net = PayrollRunDetail::where('idpayrun', $run->id)->sum('net_pay');
                $run->processed_by = $params['idacct'] ?? null;
                $run->processed_at = now();
                $run->save();
            }
        });

        // Instrumentation summary Log
        $totalMs = round((microtime(true) - $tStart) * 1000);
        arsort($empTimings);
        $slowest = array_slice($empTimings, 0, 3, true);

        Log::info('[PAYROLL-PROCESS] Done', [
            'requested' => count($empIds),
            'processed' => $processed,
            'skipped_no_timesheet' => $skippedNoTimesheet,
            'skipped_no_accountjob' => $skippedNoAccountJob,
            'total_ms' => $totalMs,
            'setup_ms' => $setupMs,
            'avg_per_emp_ms' => $processed > 0 ? round(array_sum($empTimings) / $processed) : 0,
            'slowest_emp_ms' => $slowest,
            'db_queries' => $queryCount,
            'db_time_ms' => round($queryTimeMs),
        ]);

        return [
            'idpayrun' => $run->id,
            'processed' => $processed,
            'total_gross' => (float) $run->total_gross,
            'total_net' => (float) $run->total_net,
            'skipped_no_timesheet' => $skippedNoTimesheet,
            'skipped_no_accountjob' => $skippedNoAccountJob,
            'skipped_locked' => 0,
        ];
    }
}
