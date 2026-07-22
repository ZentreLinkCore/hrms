<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Actions\Payroll\ComputeWithholdingTaxAction;
use App\Actions\Payroll\ComputeDailyRateAction;
use App\Models\AccountDetailVW;
use App\Models\SalaryHistory;
use App\Models\TimesheetSummary;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use App\Models\TransLog;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Support\PayrollPolicy;
use Carbon\Carbon;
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

        // ── Merged retro pre-fetch (outside loop for performance) ─────────────
        // Only executed when retro_pay_mode = 'merged'. We load all active salary
        // histories whose effective_date is before this period_start, keyed by idacct.
        $isMergedRetro = PayrollPolicy::get('retro_pay_mode', 'separate') === 'merged';
        $periodStart   = $cutoff_period['from'] ?? $payPeriod->period_start ?? null;
        $periodEnd     = $cutoff_period['to']   ?? $payPeriod->period_end   ?? null;

        $salaryHistoriesByAcct = collect();
        $compensatedByAcct     = collect();
        $separateRetroByAcct   = collect();
        $priorRegularByAcct    = collect();
        if ($isMergedRetro && $periodStart) {
            $salaryHistoriesByAcct = SalaryHistory::whereIn('idacct', $employeeIds)
                ->where('status', 1)                         // currently active (new rate)
                ->whereDate('effective_date', '<', $periodStart)
                ->orderBy('idacct')
                ->orderBy('effective_date')
                ->get()
                ->groupBy('idacct');

            // Periods already retro-compensated in a PRIOR merged run — the
            // double-pay guard. We keep paid_in_run so the current run can be
            // excluded (a reprocess must recompute, not zero out the retro).
            $compensatedByAcct = DB::table('payroll_retro_compensated')
                ->whereIn('idacct', $employeeIds)
                ->get(['idacct', 'idpayperiod', 'paid_in_run'])
                ->groupBy('idacct');

            // Periods already settled through a SEPARATE retro cycle (cycle='retro')
            // so merged mode never re-pays what separate mode already covered.
            $separateRetroByAcct = DB::table('payroll_run_detail as prd')
                ->join('payroll_run as pr', 'pr.id', '=', 'prd.idpayrun')
                ->whereIn('prd.idacct', $employeeIds)
                ->where('pr.cycle', 'retro')
                ->get(['prd.idacct', 'prd.idpayperiod'])
                ->groupBy('idacct');

            // All prior regular cutoffs (paid at the then-current rate) a backdated
            // raise may owe a differential on — fetched once, keyed by idacct.
            $priorRegularByAcct = DB::table('payroll_run_detail as prd')
                ->join('payroll_run as pr', 'pr.id', '=', 'prd.idpayrun')
                ->join('payroll_period as pp', 'pp.id', '=', 'prd.idpayperiod')
                ->whereIn('prd.idacct', $employeeIds)
                ->where('pr.cycle', 'regular')
                ->whereDate('pp.period_start', '<', $periodStart)
                ->orderBy('pp.period_start')
                ->select(
                    'prd.idacct',
                    'prd.idpayperiod',
                    'prd.salary as paid_salary',
                    'prd.daily_rate as paid_daily_rate',
                    'prd.worked_hrs',
                    'prd.leave_days',
                    'pp.period_start',
                    'pp.period_end'
                )
                ->get()
                ->groupBy('idacct');
        }
        // ─────────────────────────────────────────────────────────────────────

        // Counters
        $processed = 0;
        $skippedNoTimesheet = 0;
        $skippedNoAccountJob = 0;
        $midPeriodCount = 0;      // employees whose basic pay was split by a mid-cutoff raise
        $retroMergedCount = 0;    // employees who received a merged retro differential
        $retroMergedTotal = 0.0;  // sum of merged retro adjustments across all employees
        $empTimings = [];

        DB::transaction(function () use (
            $employees, $summaries, $accountJobs, $run, $periodId, $periodType,
            $isMergedRetro, $salaryHistoriesByAcct, $periodStart, $periodEnd,
            $compensatedByAcct, $separateRetroByAcct, $priorRegularByAcct,
            &$processed, &$skippedNoTimesheet, &$skippedNoAccountJob, &$empTimings,
            &$midPeriodCount, &$retroMergedCount, &$retroMergedTotal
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
                $rates = ComputeDailyRateAction::execute($salary, $job->daysmonth ?? null);
                $dailyRate = $rates['daily'];
                $hourlyRate = $rates['hourly'];

                $reg_hrs = (float) $summary->reg_hrs;
                $worked_hrs = (float) $summary->worked_hrs;
                $ot_hrs = (float) $summary->ot_hrs;
                $late_hrs = (float) $summary->late_hrs;
                $ut_hrs = (float) $summary->ut_hrs;
                $leaves_count = (float) $summary->leaves;
                $absents = (float) $summary->absents;

                // 2. Compute Basic Pay (with mid-period raise proration support)
                $semiMonthlyBasic = round($salary / 2, 2);
                $basic_pay = $semiMonthlyBasic;
                $mid_period_breakdown = []; // populated only when a raise lands mid-cutoff
                $midRetro = 0.0;            // raise increment for post-effective days → retro

                // Detect a salary raise whose effective date lands INSIDE this cutoff
                // (e.g. July 7 within July 1-15): pre-effectivity days stay on the old
                // rate, the remaining days move to the new rate.
                $midPeriodRaise = SalaryHistory::where('idacct', $employee->id)
                    ->where('status', 1)
                    ->whereDate('effective_date', '>', $periodStart)
                    ->whereDate('effective_date', '<=', $periodEnd)
                    ->first();

                $midOldSalary = null;
                $midNewSalary = 0.0;
                if ($midPeriodRaise) {
                    $midNewSalary = (float) $midPeriodRaise->amount;

                    // Old rate = the salary in force immediately before the raise.
                    // Never fall back to the current job salary when it already equals
                    // the new rate — that would pay the pre-effectivity days at the new
                    // rate. Skip (and log) rather than fabricate a rate.
                    $prevHistory = SalaryHistory::where('idacct', $employee->id)
                        ->whereDate('effective_date', '<', $midPeriodRaise->effective_date)
                        ->orderBy('effective_date', 'desc')
                        ->first();

                    if ($prevHistory) {
                        $midOldSalary = (float) $prevHistory->amount;
                    } elseif ((float) $job->salary != $midNewSalary) {
                        $midOldSalary = (float) $job->salary;
                    } else {
                        Log::warning('[PAYROLL-PROCESS] Mid-period raise skipped — pre-raise rate unresolved', [
                            'idacct'         => $employee->id,
                            'effective_date' => $midPeriodRaise->effective_date,
                        ]);
                    }
                }

                if ($midPeriodRaise && $midOldSalary !== null && $midOldSalary != $midNewSalary) {
                    // Resolve both rates through the single source of truth so the split
                    // rates match the OT/ND/holiday rates used elsewhere in this run.
                    $oldRates = ComputeDailyRateAction::execute($midOldSalary, $job->daysmonth ?? null);
                    $newRates = ComputeDailyRateAction::execute($midNewSalary, $job->daysmonth ?? null);

                    if ($job->basicpay == 1) {
                        // Attendance-based: split actual worked hours at the effectivity
                        // date (leaves/holidays are paid separately below).
                        $workedHrsBefore = (float) DB::table('timesheet')
                            ->where('idacct', $employee->id)
                            ->where('idpayperiod', $periodId)
                            ->whereDate('date', '<', $midPeriodRaise->effective_date)
                            ->sum('acthrs');

                        $workedHrsAfter = (float) DB::table('timesheet')
                            ->where('idacct', $employee->id)
                            ->where('idpayperiod', $periodId)
                            ->whereDate('date', '>=', $midPeriodRaise->effective_date)
                            ->sum('acthrs');

                        // Basic pays ALL worked hours at the OLD rate; the raise
                        // increment for post-effective hours is surfaced as retro.
                        $basic_pay = round(($workedHrsBefore + $workedHrsAfter) * $oldRates['hourly'], 2);
                        $midRetro  = round($workedHrsAfter * ($newRates['hourly'] - $oldRates['hourly']), 2);

                        // Present worked hours as days (÷ 8h) for a consistent
                        // day-based breakdown across both pay modes.
                        $mid_period_breakdown = [
                            'effective_date'    => $midPeriodRaise->effective_date,
                            'basicpay_mode'     => 'attendance',
                            'old_salary'        => $midOldSalary,
                            'new_salary'        => $midNewSalary,
                            'days_before'       => round($workedHrsBefore / 8, 2),
                            'days_after'        => round($workedHrsAfter / 8, 2),
                            'total_days'        => round(($workedHrsBefore + $workedHrsAfter) / 8, 2),
                            'basic_at_old_rate' => $basic_pay,
                            'retro_increment'   => $midRetro,
                        ];
                    } else {
                        // Fixed monthly: split the semi-monthly guarantee by the day
                        // fraction before vs on/after the effectivity date. leave_pay is
                        // itemized out of basic below, matching the non-raise path.
                        $eff        = Carbon::parse($midPeriodRaise->effective_date);
                        $pStart     = Carbon::parse($periodStart);
                        $pEnd       = Carbon::parse($periodEnd);
                        $daysBefore = $pStart->diffInDays($eff);       // periodStart .. eff-1
                        $daysAfter  = $eff->diffInDays($pEnd) + 1;     // eff .. periodEnd inclusive
                        $totalDays  = max($daysBefore + $daysAfter, 1);

                        $oldSemi = round($midOldSalary / 2, 2);
                        $newSemi = round($midNewSalary / 2, 2);
                        // Basic pays the FULL semi-month at the OLD rate; the raise
                        // increment for the post-effective day fraction goes to retro.
                        $basic_pay = $oldSemi;
                        $midRetro  = round(($newSemi - $oldSemi) * ($daysAfter / $totalDays), 2);

                        $mid_period_breakdown = [
                            'effective_date'    => $midPeriodRaise->effective_date,
                            'basicpay_mode'     => 'fixed',
                            'old_salary'        => $midOldSalary,
                            'new_salary'        => $midNewSalary,
                            'days_before'       => $daysBefore,
                            'days_after'        => $daysAfter,
                            'total_days'        => $totalDays,
                            'old_semi'          => $oldSemi,
                            'new_semi'          => $newSemi,
                            'basic_at_old_rate' => $basic_pay,
                            'retro_increment'   => $midRetro,
                        ];
                    }

                    // Audit trail — basic pays the old rate; the raise increment is retro.
                    $midPeriodCount++;
                    Log::info('[PAYROLL-PROCESS] Mid-period raise applied', [
                        'empid'           => $employee->empid,
                        'idacct'          => $employee->id,
                        'effective_date'  => $midPeriodRaise->effective_date,
                        'old_salary'      => $midOldSalary,
                        'new_salary'      => $midNewSalary,
                        'basicpay_mode'   => $job->basicpay == 1 ? 'attendance' : 'fixed',
                        'basic_at_old'    => $basic_pay,
                        'retro_increment' => $midRetro,
                    ]);
                } else if ($job->basicpay == 1 && $reg_hrs > 0) {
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

                // 7. Adjustments + Retro
                $adjustments     = 0.00;      // reserved for manual/one-off earnings adjustments
                $retro_pay       = $midRetro; // start with the mid-cutoff raise increment (section 2)
                $retro_breakdown = [];

                // 7a. Merged retro injection ───────────────────────────────────
                // When retro_pay_mode = 'merged', detect any backdated salary history
                // for this employee and compute the differential against each prior
                // regular cutoff that was paid at the old rate. The sum goes to its own
                // $retro_pay earning (not $adjustments) so it flows into gross_pay while
                // remaining separately queryable.
                if ($isMergedRetro) {
                    $histories = $salaryHistoriesByAcct->get($employee->id, collect());

                    if ($histories->isNotEmpty()) {
                        // Exclusion set: periods compensated by a PRIOR merged run (not
                        // the current one, so a reprocess recomputes) + periods already
                        // paid via a separate retro cycle.
                        $excludedPeriodIds = $compensatedByAcct->get($employee->id, collect())
                            ->where('paid_in_run', '!=', $run->id)
                            ->pluck('idpayperiod')
                            ->merge($separateRetroByAcct->get($employee->id, collect())->pluck('idpayperiod'))
                            ->unique()
                            ->all();

                        $priorDetails = $priorRegularByAcct->get($employee->id, collect())
                            ->reject(fn($d) => in_array($d->idpayperiod, $excludedPeriodIds));

                        foreach ($priorDetails as $detail) {
                            // Correct rate for this past cutoff = the latest raise
                            // effective on/before that cutoff's start. Picking a single
                            // applicable history prevents stacking multiple raises onto
                            // the same cutoff (double-count guard).
                            $applicable = $histories
                                ->filter(fn($h) => $h->effective_date <= $detail->period_start)
                                ->last();
                            if (!$applicable) {
                                continue;
                            }

                            $newSalary    = (float) $applicable->amount;
                            $newDailyRate = ComputeDailyRateAction::execute($newSalary, $job->daysmonth ?? null)['daily'];
                            // Compare against the daily rate actually paid that cutoff.
                            $oldDailyRate = $detail->paid_daily_rate !== null
                                ? (float) $detail->paid_daily_rate
                                : ComputeDailyRateAction::execute((float) $detail->paid_salary, $job->daysmonth ?? null)['daily'];

                            if ($newDailyRate <= $oldDailyRate) {
                                continue; // No positive diff — skip
                            }

                            $dailyRateDiff = $newDailyRate - $oldDailyRate;
                            $daysPaid      = ((float) $detail->worked_hrs / 8) + (float) $detail->leave_days;
                            $amountOwed    = round($dailyRateDiff * $daysPaid, 2);

                            if ($amountOwed <= 0) {
                                continue;
                            }

                            $retro_breakdown[] = [
                                'salary_history_id'  => $applicable->id,
                                'idpayperiod'        => $detail->idpayperiod,
                                'period_start'       => $detail->period_start,
                                'period_end'         => $detail->period_end,
                                'old_salary'         => (float) $detail->paid_salary,
                                'new_salary'         => $newSalary,
                                'old_daily_rate'     => round($oldDailyRate, 4),
                                'new_daily_rate'     => round($newDailyRate, 4),
                                'daily_rate_diff'    => round($dailyRateDiff, 4),
                                'days_paid'          => round($daysPaid, 2),
                                'amount_owed'        => $amountOwed,
                            ];

                            $retro_pay += $amountOwed;
                        }

                        $retro_pay = round($retro_pay, 2);

                        // Audit trail — record the merged retro differential per employee.
                        if (!empty($retro_breakdown)) {
                            $retroMergedCount++;
                            $retroMergedTotal += $retro_pay;
                            Log::info('[PAYROLL-PROCESS] Merged retro applied', [
                                'empid'   => $employee->empid,
                                'idacct'  => $employee->id,
                                'periods' => count($retro_breakdown),
                                'retro'   => $retro_pay,
                            ]);
                        }
                    }
                }
                // ─────────────────────────────────────────────────────────────

                // 8. Total Gross Earnings
                $gross_pay = round($basic_pay + $ot_pay + $night_diff_pay + $holiday_pay + $leave_pay + $retro_pay + $adjustments, 2);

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
                $withholding_tax = ComputeWithholdingTaxAction::execute(
                    $taxableIncome,
                    $job->internal_revenue === 'Table-Based'
                );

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
                        'retro' => $retro_pay,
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
                                'worked_hrs'  => round($worked_hrs, 2),
                                'late_hrs'    => round($late_hrs, 2),
                                'ut_hrs'      => round($ut_hrs, 2),
                                'absent_days' => round($absents, 2),
                                'leave_days'  => round($leaves_count, 2),
                            ],
                            // Per-category hours + amounts for the detailed payroll register
                            'categories' => [
                                'ot'      => $otCats,
                                'night'   => $npCats,
                                'holiday' => $holCats,
                            ],
                            'earnings' => [
                                'basic_pay'     => $basic_pay,
                                'ot_pay'        => $ot_pay,
                                'night_diff_pay'=> $night_diff_pay,
                                'holiday_pay'   => $holiday_pay,
                                'leave_pay'     => $leave_pay,
                                'retro'         => $retro_pay,
                                'adjustments'   => $adjustments,
                                'gross_pay'     => $gross_pay,
                            ],
                            'deductions' => [
                                'late_deduction'      => $late_deduction,
                                'undertime_deduction' => $undertime_deduction,
                                'absent_deduction'    => $absent_deduction,
                                'sss'                 => $sss,
                                'sss_wisp'            => $sss_wisp,
                                'philhealth'          => $philhealth,
                                'pagibig'             => $pagibig,
                                'withholding_tax'     => $withholding_tax,
                                'loans'               => $loans,
                                'hdmf_loan'           => $hdmf_loan,
                                'sss_loan'            => $sss_loan,
                                'other_deductions'    => $other_deductions,
                                'total_deductions'    => $total_deductions,
                            ],
                            // Retro differential breakdown — only populated in merged mode
                            'retro_breakdown' => $retro_breakdown,
                            // Mid-cutoff raise split — only populated when a raise lands
                            // inside this period (old-rate days vs new-rate days).
                            'mid_period_breakdown' => $mid_period_breakdown,
                            'net_pay' => $net_pay,
                        ]
                    ]
                );

                // After a successful save, mark any retro-compensated periods so they
                // are excluded from future merged retro calculations (double-pay guard).
                if ($isMergedRetro && !empty($retro_breakdown)) {
                    foreach ($retro_breakdown as $rb) {
                        DB::table('payroll_retro_compensated')->insertOrIgnore([
                            'idacct'      => $employee->id,
                            'idpayperiod' => $rb['idpayperiod'],
                            'paid_in_run' => $run->id,
                            'created_at'  => now(),
                        ]);
                    }
                }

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

        // Audit trail — ONE summary row per payroll_run in the official translog
        // table. The frontend dispatches "process all" in chunks of 10, so this
        // handler runs once per chunk; we upsert a single row keyed to the run and
        // populate it from RUN-LEVEL aggregates (idempotent across chunks/reprocess)
        // instead of inserting per chunk. Wrapped so an audit-write failure can
        // never fail an already-committed run.
        if ($processed > 0) {
            try {
                // Fresh run-level figures (cumulative across every chunk of this run).
                $runHeadcount  = (int) PayrollRunDetail::where('idpayrun', $run->id)->count();
                $runRetroTotal = round((float) PayrollRunDetail::where('idpayrun', $run->id)->sum('retro'), 2);
                $runRetroCount = (int) PayrollRunDetail::where('idpayrun', $run->id)->where('retro', '>', 0)->count();

                $newValue = [
                    'idpayrun'           => $run->id,
                    'idpayperiod'        => $periodId,
                    'retro_pay_mode'     => $isMergedRetro ? 'merged' : 'separate',
                    'processed'          => $runHeadcount,
                    'retro_merged_count' => $runRetroCount,
                    'retro_merged_total' => $runRetroTotal,
                    'total_gross'        => (float) $run->total_gross,
                    'total_net'          => (float) $run->total_net,
                ];
                $action = "Processed regular payroll run #{$run->id} ({$periodStart} to {$periodEnd}) — {$runHeadcount} employee(s)";

                $existing = TransLog::where('module', 'Payroll Processing')
                    ->where('newvalue->idpayrun', $run->id)
                    ->first();

                if ($existing) {
                    // Continuation chunk (or reprocess) — refresh the single row.
                    $existing->update(['action' => $action, 'newvalue' => $newValue]);
                } else {
                    // First chunk — create the row (captures createdby / ip via helper).
                    TransLog::logAction($action, [], $newValue, 'Payroll Processing', null, 0);
                }
            } catch (Exception $e) {
                Log::warning('[PAYROLL-PROCESS] Audit log (translog) failed', [
                    'idpayrun' => $run->id,
                    'error'    => $e->getMessage(),
                ]);
            }
        }

        // Instrumentation summary Log
        $totalMs = round((microtime(true) - $tStart) * 1000);
        arsort($empTimings);
        $slowest = array_slice($empTimings, 0, 3, true);

        Log::info('[PAYROLL-PROCESS] Done', [
            'requested' => count($empIds),
            'processed' => $processed,
            'skipped_no_timesheet' => $skippedNoTimesheet,
            'skipped_no_accountjob' => $skippedNoAccountJob,
            'retro_pay_mode' => $isMergedRetro ? 'merged' : 'separate',
            'mid_period_raises' => $midPeriodCount,
            'retro_merged_count' => $retroMergedCount,
            'retro_merged_total' => round($retroMergedTotal, 2),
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
