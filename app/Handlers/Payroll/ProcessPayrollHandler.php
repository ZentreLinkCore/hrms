<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Actions\Payroll\ComputeWithholdingTaxAction;
use App\Actions\Payroll\ComputeDailyRateAction;
use App\Actions\Payroll\ComputeMidPeriodRaiseAction;
use App\Models\AccountDetailVW;
use App\Models\SalaryHistory;
use App\Models\TimesheetSummary;
use App\Models\PayPeriod;
use App\Models\PayrollEntry;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\SssContributionTable;
use App\Models\TransLog;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Support\PayrollPolicy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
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
        $createdBy = $periodParams['created_by'] ?? Auth::id();

        // Retrieve actual database columns for gating
        $payPeriod = PayPeriod::find($periodId);
        if (!$payPeriod) {
            throw new Exception("Target pay period not found in database.");
        }

        // Gate: Timekeeping must be closed/locked
        if ($payPeriod->tk_process_status != 1) {
            throw new Exception("Timekeeping for this period is not yet closed. Payroll cannot be processed.");
        }

        // Gate: Reject if payroll is finalized/closed (status = 1)
        if ((int) $payPeriod->status === 1) {
            throw new Exception("This pay period's payroll is already closed and locked.");
        }

        $periodType = (int) ($payPeriod->period_type ?? $cutoff_period['period_type'] ?? 0);
        if ($periodType <= 0) {
            // Dynamic fallback based on period_end day: Days 1-20 = 1st Half (1); Days > 20 = 2nd Half (2)
            $endDay = (int) date('j', strtotime($payPeriod->period_end ?? $cutoff_period['period_end'] ?? 'now'));
            $periodType = ($endDay <= 20) ? 1 : 2;
        }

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

        // Pre-fetch paygroup periods keyed by idpaygrp → paygroup.period string.
        // This is used later to resolve each employee's BIR withholding frequency.
        $paygroupPeriods = DB::table('paygroup')
            ->pluck('period', 'id');

        // Pre-fetch each employee's paygroup FK from vw_accounts_details (already loaded above as $employees)
        $employeePaygroupId = $employees->pluck('idpaygrp', 'id');

        // Fetch dynamic overtime rate multipliers from database table overtime_rates
        $dbOtRates = Schema::hasTable('overtime_rates')
            ? DB::table('overtime_rates')->where('status', 1)->pluck('rate', 'payregfields')->toArray()
            : [];
        $dbOtRatesByCode = Schema::hasTable('overtime_rates')
            ? DB::table('overtime_rates')->where('status', 1)->pluck('rate', 'code')->toArray()
            : [];

        $resolveRate = function (string $field, string $code, float $default) use ($dbOtRates, $dbOtRatesByCode): float {
            if (isset($dbOtRates[$field]) && is_numeric($dbOtRates[$field]) && (float) $dbOtRates[$field] > 0) {
                return (float) $dbOtRates[$field];
            }
            if (isset($dbOtRatesByCode[$code]) && is_numeric($dbOtRatesByCode[$code]) && (float) $dbOtRatesByCode[$code] > 0) {
                return (float) $dbOtRatesByCode[$code];
            }
            return $default;
        };

        $otRegMult   = $resolveRate('ot_reg',   'OT01', 1.25);
        $otRdMult    = $resolveRate('ot_rd',    'OT02', 1.30);
        $otShMult    = $resolveRate('ot_sh',    'OT03', 1.30);
        $otShrdMult  = $resolveRate('ot_shrd',  'OT04', 1.50);
        $otLhMult    = $resolveRate('ot_lh',    'OT05', 2.00);
        $otLhrdMult  = $resolveRate('ot_lhrd',  'OT06', 2.60);
        $otLshMult   = $resolveRate('ot_lsh',   'OT07', 3.00);
        $otLshrdMult = $resolveRate('ot_lshrd', 'OT08', 3.90);

        // Resolve or create payroll_run header
        $run = PayrollRun::firstOrCreate(
            ['idpayperiod' => $periodId, 'cycle' => 'regular'],
            ['status' => 0, 'headcount' => 0, 'total_gross' => 0.00, 'total_net' => 0.00]
        );

        $setupMs = round((microtime(true) - $tSetup) * 1000);

        // ── Retro pre-fetch (outside loop for performance) ───────────────────
        // Retro is folded into the regular run when EITHER retro_pay_mode='merged'
        // (automatic) OR apply_retro is set (the "Process Retro" confirm step used
        // in separate mode, which defers retro until the officer approves it after
        // the regular run finishes). Both paths recompute the payslip WITH retro so
        // withholding tax reflects the higher gross.
        $isMergedRetro = PayrollPolicy::get('retro_pay_mode', 'separate') === 'merged';
        $applyRetro    = $isMergedRetro || !empty($periodParams['apply_retro']);
        $periodStart   = $cutoff_period['from'] ?? $payPeriod->period_start ?? null;
        $periodEnd     = $cutoff_period['to']   ?? $payPeriod->period_end   ?? null;

        $salaryHistoriesByAcct      = collect();
        $compensatedByAcct          = collect();
        $separateRetroByAcct        = collect();
        $priorRegularByAcct         = collect();

        // Auto-generate active loan amortizations for this pay period if not yet generated
        try {
            GenerateLoanAmortizationsHandler::execute(['idperiod' => $periodId, 'created_by' => $createdBy]);
        } catch (\Throwable $e) {
            Log::info('[PAYROLL-PROCESS] Auto-generate loans notice: ' . $e->getMessage());
        }

        $specialEntriesByAcct = collect();
        $specialTransTypeNames = collect(); // idtranstype => desc lookup
        $specialTransTypeCodes = collect(); // idtranstype => code lookup
        if (Schema::hasTable('payroll_entry')) {
            // Include status=1 (Posted/pending) AND status=2 (already processed) so that
            // reprocessing a run still picks up all active bonus/adjustment entries.
            // Draft entries (status=0) are intentionally excluded.
            $specialEntriesByAcct = PayrollEntry::where('idpayperiod', $periodId)
                ->whereIn('idacct', $employeeIds)
                ->whereIn('status', [1, 2])
                ->get()
                ->groupBy('idacct');

            // Pre-fetch transaction type names and codes for all referenced idtranstype values
            $ttIds = $specialEntriesByAcct->flatten()->pluck('idtranstype')->filter()->unique()->values();
            if ($ttIds->isNotEmpty()) {
                $ttRecords = DB::table('transactiontype')
                    ->whereIn('id', $ttIds)
                    ->get(['id', 'code', 'desc']);
                $specialTransTypeNames = $ttRecords->pluck('desc', 'id');
                $specialTransTypeCodes = $ttRecords->pluck('code', 'id');
            }
        }

        // Pre-fetch active master employee allowances (from employee_allowances & employee_allowance_periods)
        $masterAllowancesByAcct = collect();
        $allTransactionTypes = collect();
        if (Schema::hasTable('transactiontype')) {
            $allTransactionTypes = DB::table('transactiontype')->where('status', 1)->get();
        }

        if (Schema::hasTable('employee_allowances')) {
            $masterAllowancesByAcct = DB::table('employee_allowances as ea')
                ->leftJoin('allowance_types as at', 'at.id', '=', 'ea.allowance_type_id')
                ->leftJoin('employee_allowance_periods as eap', 'eap.employee_allowance_id', '=', 'ea.id')
                ->whereIn('ea.idacct', $employeeIds)
                ->where('ea.status', true)
                ->groupBy('ea.id', 'ea.idacct', 'at.name', 'at.code', 'ea.method', 'ea.amount')
                ->select([
                    'ea.id',
                    'ea.idacct',
                    'at.name as type_name',
                    'at.code as type_code',
                    'ea.method',
                    'ea.amount',
                    DB::raw("GROUP_CONCAT(eap.period_code SEPARATOR ',') as period_codes"),
                ])
                ->get()
                ->groupBy('idacct');
        }

        // Always check if separate retro cycle has ALREADY been processed for this current period
        $separateRetroCurrentPeriod = DB::table('payroll_run_detail as prd')
            ->join('payroll_run as pr', 'pr.id', '=', 'prd.idpayrun')
            ->whereIn('prd.idacct', $employeeIds)
            ->where('pr.cycle', 'retro')
            ->where('pr.idpayperiod', $periodId)
            ->get(['prd.idacct', 'prd.basic_pay', 'prd.gross_pay'])
            ->keyBy('idacct');

        // Pre-fetch prior statutory deductions in the SAME calendar month to guard against double deduction
        $statutoryYear = (int) date('Y', strtotime($periodStart ?? 'now'));
        $statutoryMonth = (int) date('m', strtotime($periodStart ?? 'now'));

        $priorMonthStatutoryByAcct = DB::table('payroll_run_detail as prd')
            ->join('payroll_run as pr', 'pr.id', '=', 'prd.idpayrun')
            ->join('payroll_period as pp', 'pp.id', '=', 'prd.idpayperiod')
            ->whereIn('prd.idacct', $employeeIds)
            ->where('pr.cycle', 'regular')
            ->where('prd.idpayperiod', '!=', $periodId)
            ->whereYear('pp.period_end', $statutoryYear)
            ->whereMonth('pp.period_end', $statutoryMonth)
            ->select(
                'prd.idacct',
                'prd.sss',
                'prd.sss_wisp',
                'prd.philhealth',
                'prd.pagibig'
            )
            ->get()
            ->groupBy('idacct');

        if ($applyRetro && $periodStart) {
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
            $employees, $employeeIds, $summaries, $accountJobs, $run, $periodId, $periodType,
            $payPeriod, $createdBy, $params,
            $applyRetro, $salaryHistoriesByAcct, $periodStart, $periodEnd,
            $compensatedByAcct, $separateRetroByAcct, $separateRetroCurrentPeriod, $priorRegularByAcct, $priorMonthStatutoryByAcct,
            $specialEntriesByAcct, $specialTransTypeNames, $specialTransTypeCodes, $masterAllowancesByAcct, $allTransactionTypes,
            $otRegMult, $otRdMult, $otShMult, $otShrdMult, $otLhMult, $otLhrdMult, $otLshMult, $otLshrdMult,
            $paygroupPeriods, $employeePaygroupId,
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

                $processedRetroCurrent = $separateRetroCurrentPeriod->get($employee->id);
                $shouldApplyRetro = $applyRetro || !empty($processedRetroCurrent);

                if ($midPeriodRaise && $midOldSalary !== null && $midOldSalary != $midNewSalary) {
                    // Delegate the split math to the shared Action so the regular run
                    // (here) and the Retro Active roster agree to the centavo.
                    $mid = ComputeMidPeriodRaiseAction::execute([
                        'employee_id'    => $employee->id,
                        'period_id'      => $periodId,
                        'old_salary'     => $midOldSalary,
                        'new_salary'     => $midNewSalary,
                        'effective_date' => $midPeriodRaise->effective_date,
                        'period_start'   => $periodStart,
                        'period_end'     => $periodEnd,
                        'days_month'     => $job->daysmonth ?? null,
                        'is_attendance'  => $job->basicpay == 1,
                    ]);

                    // Basic always pays the OLD rate. The raise increment is only
                    // injected into THIS run's retro in MERGED mode or when Retro Active
                    // has already been processed for this period (or applyRetro is requested).
                    $basic_pay = $mid['basic_at_old_rate'];
                    $midRetro  = $shouldApplyRetro ? $mid['retro_increment'] : 0.0;

                    $mid_period_breakdown = [
                        'effective_date'          => $midPeriodRaise->effective_date,
                        'basicpay_mode'           => $mid['basicpay_mode'],
                        'old_salary'              => $midOldSalary,
                        'new_salary'              => $midNewSalary,
                        'days_before'             => $mid['days_before'],
                        'days_after'              => $mid['days_after'],
                        'total_days'              => $mid['total_days'],
                        'basic_at_old_rate'       => $basic_pay,
                        'retro_increment'         => $mid['retro_increment'],
                        'deferred_to_retro_cycle' => !$shouldApplyRetro,
                    ];

                    $midPeriodCount++;
                    Log::info('[PAYROLL-PROCESS] Mid-period raise applied', [
                        'empid'           => $employee->empid,
                        'idacct'          => $employee->id,
                        'effective_date'  => $midPeriodRaise->effective_date,
                        'old_salary'      => $midOldSalary,
                        'new_salary'      => $midNewSalary,
                        'basicpay_mode'   => $mid['basicpay_mode'],
                        'basic_at_old'    => $basic_pay,
                        'retro_increment' => $mid['retro_increment'],
                        'retro_mode'      => $applyRetro ? 'applied in-run' : 'deferred to retro step',
                    ]);
                } else if ($job->basicpay == 1 && $reg_hrs > 0) {
                    $basic_pay = round(($worked_hrs / $reg_hrs) * $semiMonthlyBasic, 2);
                }

                // 3. Overtime Pay calculations (using hourly rate & dynamic multipliers from overtime_rates table).
                $otSpec = [
                    'ot_reg'   => ['adj' => 'adj_ot_reg',   'mult' => $otRegMult],
                    'ot_rd'    => ['adj' => 'adj_ot_rd',    'mult' => $otRdMult],
                    'ot_sh'    => ['adj' => 'adj_ot_sh',    'mult' => $otShMult],
                    'ot_shrd'  => ['adj' => 'adj_ot_shrd',  'mult' => $otShrdMult],
                    'ot_lh'    => ['adj' => 'adj_ot_lh',    'mult' => $otLhMult],
                    'ot_lhrd'  => ['adj' => 'adj_ot_lhrd',  'mult' => $otLhrdMult],
                    'ot_lsh'   => ['adj' => 'adj_ot_lsh',   'mult' => $otLshMult],
                    'ot_lshrd' => ['adj' => 'adj_ot_lshrd', 'mult' => $otLshrdMult],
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
                    'np_npreg'  => ['adj' => 'adj_np_reg',   'mult' => 0.10],
                    'np_rd'     => ['adj' => 'adj_np_rd',    'mult' => $otRdMult * 0.10],
                    'np_sh'     => ['adj' => 'adj_np_sh',    'mult' => $otShMult * 0.10],
                    'np_lh'     => ['adj' => 'adj_np_lh',    'mult' => $otLhMult * 0.10],
                    'npot_npot' => ['adj' => 'adj_npot_reg', 'mult' => $otRegMult * 0.10],
                    'npot_rd'   => ['adj' => 'adj_npot_rd',  'mult' => $otRdMult * $otRegMult * 0.10],
                    'npot_sh'   => ['adj' => 'adj_npot_sh',  'mult' => $otShMult * $otRegMult * 0.10],
                    'npot_lh'   => ['adj' => 'adj_npot_lh',  'mult' => $otLhMult * $otRegMult * 0.10],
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

                // 7. Adjustments + Retro + Special Pay Items (Bonuses, Incentives, Allowances, Loans)
                $empSpecialEntries = $specialEntriesByAcct->get($employee->id, collect());
                $adjustments         = 0.00;      // total earnings adjustments
                $taxable_adjustments = 0.00;  // taxable earnings adjustments (subject to BIR W-Tax)
                $special_deductions  = 0.00;
                $emp_hdmf_loan       = 0.00;
                $emp_sss_loan        = 0.00;
                $emp_other_loans     = 0.00;
                $special_items_breakdown = [];

                if ($empSpecialEntries->isNotEmpty()) {
                    foreach ($empSpecialEntries as $specialEntry) {
                        $amt = (float) $specialEntry->amount;
                        if ($specialEntry->kind === 'earning') {
                            $adjustments += $amt;
                            if ((bool) $specialEntry->taxable) {
                                $taxable_adjustments += $amt;
                            }
                        } else {
                            // Check if this deduction is a loan entry (source === 'loan' or LOAN- code)
                            $ttCode = $specialTransTypeCodes->get($specialEntry->idtranstype);
                            $isLoan = ($specialEntry->source === 'loan') || ($ttCode && str_starts_with($ttCode, 'LOAN-'));

                            if ($isLoan) {
                                if ($ttCode === 'LOAN-SSS') {
                                    $emp_sss_loan += $amt;
                                } elseif ($ttCode === 'LOAN-HDMF') {
                                    $emp_hdmf_loan += $amt;
                                } else {
                                    $emp_other_loans += $amt;
                                }
                            } else {
                                $special_deductions += $amt;
                            }
                        }

                        $special_items_breakdown[] = [
                            'id'            => $specialEntry->id,
                            'description'   => $specialEntry->description,
                            'kind'          => $specialEntry->kind,
                            'source'        => $specialEntry->source,
                            'amount'        => $amt,
                            'taxable'       => (bool) $specialEntry->taxable,
                            // Transtype name used as dynamic column header in payroll register
                            'transtype_name' => $specialTransTypeNames->get($specialEntry->idtranstype, $specialEntry->description),
                            'transtype_key'  => 'si_' . ($specialEntry->idtranstype
                                ? preg_replace('/[^a-z0-9_]/', '_', strtolower($specialTransTypeNames->get($specialEntry->idtranstype, 'item_' . $specialEntry->idtranstype)))
                                : 'manual_' . $specialEntry->id),
                        ];
                    }
                }

                // 7b. Master Employee Allowances (from employee_allowances & employee_allowance_periods)
                $empMasterAllowances = $masterAllowancesByAcct->get($employee->id, collect());
                $currentPeriodType = (int) ($payPeriod->period_type ?? 1); // 1 = 1H (1st Half), 2 = 2H (2nd Half)

                if ($empMasterAllowances->isNotEmpty()) {
                    foreach ($empMasterAllowances as $mAllow) {
                        // Check cutoff period restrictions if specified (1H / 2H)
                        if (!empty($mAllow->period_codes)) {
                            $allowedPeriods = array_map('intval', explode(',', $mAllow->period_codes));
                            if (!in_array($currentPeriodType, $allowedPeriods, true)) {
                                continue; // Skip if this allowance does not apply to current cutoff
                            }
                        }

                        $allowAmt = (float) $mAllow->amount;
                        if ($allowAmt <= 0) {
                            continue;
                        }

                        $adjustments += $allowAmt;

                        // Dynamic matching of allowance code/name to transactiontype records in memory
                        $matchedTt = null;
                        if ($allTransactionTypes->isNotEmpty()) {
                            $codeUpper = strtoupper(trim($mAllow->type_code ?? ''));
                            $nameUpper = strtoupper(trim($mAllow->type_name ?? ''));

                            $aliases = [
                                'TRANSPORTATION' => 'TRANS-ALLOW',
                                'MEAL'           => 'MEAL-ALLOW',
                                'RICE'           => 'RICE-ALLOW',
                                'CLOTHING'       => 'CLOTH-ALLOW',
                                'COMMUNICATION'  => 'COLA',
                            ];
                            $targetCode = $aliases[$codeUpper] ?? $codeUpper;

                            $matchedTt = $allTransactionTypes->first(fn($tt) => strtoupper($tt->code) === $targetCode);
                            if (!$matchedTt) {
                                $matchedTt = $allTransactionTypes->first(function ($tt) use ($nameUpper, $codeUpper) {
                                    $ttName = strtoupper($tt->desc);
                                    $ttCode = strtoupper($tt->code);
                                    return ($nameUpper && str_contains($ttName, $nameUpper)) || ($codeUpper && str_contains($ttCode, $codeUpper));
                                });
                            }
                        }

                        $idTransType   = $matchedTt ? (int) $matchedTt->id : null;
                        $isTaxable     = $matchedTt ? ((int) $matchedTt->istax === 1) : false;
                        $transTypeName = $matchedTt ? $matchedTt->desc : ($mAllow->type_name ?: 'Allowance');
                        $transTypeCode = $matchedTt ? $matchedTt->code : ($mAllow->type_code ?: 'ALLOWANCE');

                        if ($isTaxable) {
                            $taxable_adjustments += $allowAmt;
                        }

                        $special_items_breakdown[] = [
                            'id'            => 'ea_' . $mAllow->id,
                            'idtranstype'   => $idTransType,
                            'description'   => $transTypeName,
                            'kind'          => 'earning',
                            'source'        => 'master_allowance',
                            'amount'        => $allowAmt,
                            'taxable'       => $isTaxable,
                            'transtype_name' => $transTypeName,
                            'transtype_key'  => 'si_' . preg_replace('/[^a-z0-9_]/', '_', strtolower($transTypeCode)),
                        ];
                    }
                }

                $adjustments = round($adjustments, 2);
                $taxable_adjustments = round($taxable_adjustments, 2);
                $special_deductions = round($special_deductions, 2);
                $emp_hdmf_loan = round($emp_hdmf_loan, 2);
                $emp_sss_loan = round($emp_sss_loan, 2);
                $emp_other_loans = round($emp_other_loans, 2);

                $retro_pay       = $midRetro; // start with the mid-cutoff raise increment (section 2)
                $retro_breakdown = [];

                // 7a. Merged retro injection ───────────────────────────────────
                // When retro_pay_mode = 'merged', detect any backdated salary history
                // for this employee and compute the differential against each prior
                // regular cutoff that was paid at the old rate. The sum goes to its own
                // $retro_pay earning (not $adjustments) so it flows into gross_pay while
                // remaining separately queryable.
                if ($applyRetro) {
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

                // 10. Statutory Deductions Gated by Cutoff Period (Dynamic SSS, PhilHealth, Pag-IBIG Schedule)
                $sss = 0.00;
                $sss_wisp = 0.00;
                $sss_er = 0.00;
                $sss_ec = 0.00;
                $sss_wisp_er = 0.00;
                $sss_msc = 0.00;
                $sss_contributable_salary = 0.00;

                $monthlySalaryBase = (float) ($job->salary ?? 0);
                if ($monthlySalaryBase <= 0) {
                    $monthlySalaryBase = (float) ($gross_pay * 2);
                }

                if (($job->sss_type ?? 1) != 0 && self::isStatutoryPeriodMatch($periodType, $job->sss_period_type)) {
                    $statutoryYear = (int) date('Y', strtotime($payPeriod->period_start ?? 'now'));
                    
                    // Query dynamic statutory schedule from sss_contribution_table
                    $sssBracket = SssContributionTable::forSalary($monthlySalaryBase, $statutoryYear)->first();

                    // Fallback to latest active year bracket if target year has no entries
                    if (!$sssBracket) {
                        $sssBracket = SssContributionTable::where('is_active', true)
                            ->where('salary_min', '<=', $monthlySalaryBase)
                            ->where(function ($q) use ($monthlySalaryBase) {
                                $q->where('salary_max', '>=', $monthlySalaryBase)
                                  ->orWhereNull('salary_max');
                            })
                            ->orderBy('effective_year', 'desc')
                            ->first();
                    }

                    if ($sssBracket) {
                        $sss = round((float) $sssBracket->ee_regular, 2);
                        $sss_wisp = round((float) $sssBracket->wisp_ee, 2);
                        $sss_er = round((float) $sssBracket->er_regular, 2);
                        $sss_ec = round((float) $sssBracket->ec_share, 2);
                        $sss_wisp_er = round((float) $sssBracket->wisp_er, 2);
                        $sss_msc = round((float) $sssBracket->msc, 2);
                        $sss_contributable_salary = round($monthlySalaryBase, 2);
                    } else if ((float) $job->sss_amount > 0) {
                        // Fallback to employee fixed sss_amount if no dynamic bracket is matched
                        $sss = round((float) $job->sss_amount, 2);
                    } else {
                        // Statutory Formula Fallback (SSS 4.5% EE regular + WISP 4.5% EE)
                        $msc = min(30000.00, max(4000.00, $monthlySalaryBase));
                        $regularMsc = min(20000.00, $msc);
                        $wispMsc = max(0.00, $msc - 20000.00);

                        $sss = round($regularMsc * 0.045, 2);
                        $sss_wisp = round($wispMsc * 0.045, 2);
                        $sss_er = round($regularMsc * 0.095, 2);
                        $sss_ec = ($msc >= 15000) ? 30.00 : 10.00;
                        $sss_wisp_er = round($wispMsc * 0.045, 2);
                        $sss_msc = round($msc, 2);
                        $sss_contributable_salary = round($monthlySalaryBase, 2);
                    }

                    // If both 1st & 2nd half cutoffs are selected ([1, 2]), split SSS 50/50 between cutoffs
                    if (self::isBothPeriodsMatch($job->sss_period_type) && $periodType != 3) {
                        $sss = round($sss / 2, 2);
                        $sss_wisp = round($sss_wisp / 2, 2);
                        $sss_er = round($sss_er / 2, 2);
                        $sss_ec = round($sss_ec / 2, 2);
                        $sss_wisp_er = round($sss_wisp_er / 2, 2);
                    }
                }

                $fullMonthlySss = round($sss + $sss_wisp, 2);
                $phicMonthlyEe = 0.00;

                $philhealth = 0.00;
                $philhealth_er = 0.00;
                $philhealth_contributable_salary = 0.00;
                $philhealth_salary_basis = 0.00;
                $philhealth_rate = 0.00;

                if (($job->philhealth_type ?? 1) != 0 && self::isStatutoryPeriodMatch($periodType, $job->philhealth_period_type)) {
                    if ((float) $job->philhealth_amount > 0) {
                        $philhealth = round((float) $job->philhealth_amount, 2);
                        $philhealth_er = $philhealth;
                        $phicMonthlyEe = $philhealth;
                    } else {
                        // Use ComputePhilhealthContributionAction to evaluate PhilhealthContributionTable parameters
                        $phicYear = !empty($periodStart) ? (int) date('Y', strtotime($periodStart)) : 2026;
                        $phicCalc = \App\Actions\Payroll\ComputePhilhealthContributionAction::execute($monthlySalaryBase, $phicYear);

                        $philhealth_contributable_salary = round($monthlySalaryBase, 2);
                        $philhealth_salary_basis = round((float) $phicCalc['salary_basis'], 2);
                        $philhealth_rate = round((float) $phicCalc['contribution_rate'], 2);

                        $monthlyEe = (float) $phicCalc['ee_share'];
                        $monthlyEr = (float) $phicCalc['er_share'];

                        $phicMonthlyEe = $monthlyEe;

                        if ($periodType == 3) {
                            $philhealth = $monthlyEe;
                            $philhealth_er = $monthlyEr;
                        } else if (self::isBothPeriodsMatch($job->philhealth_period_type)) {
                            // If configured for both cutoffs ([1, 2]), split 50/50
                            $philhealth = round($monthlyEe / 2, 2);
                            $philhealth_er = round($monthlyEr / 2, 2);
                        } else {
                            // Single cutoff deduction (e.g. 2nd half only) deducts full monthly share
                            $philhealth = $monthlyEe;
                            $philhealth_er = $monthlyEr;
                        }
                    }
                }

                $pagibig = 0.00;
                $pagibig_er = 0.00;
                $pagibig_contributable_salary = 0.00;
                $pagibig_salary_basis = 0.00;
                $pagibig_ee_rate = 0.00;
                $pagibig_er_rate = 0.00;
                $hdmfMonthlyEe = 0.00;

                if (($job->ibig_type ?? 1) != 0 && self::isStatutoryPeriodMatch($periodType, $job->ibig_period_type)) {
                    if ((float) $job->ibig_amount > 0) {
                        $pagibig = round((float) $job->ibig_amount, 2);
                        $pagibig_er = $pagibig;
                        $hdmfMonthlyEe = $pagibig;
                    } else {
                        $hdmfYear = !empty($periodStart) ? (int) date('Y', strtotime($periodStart)) : 2026;
                        $voluntaryEe = (float) ($job->ibig_voluntary_amount ?? 0.00);
                        $hdmfCalc = \App\Actions\Payroll\ComputePagibigContributionAction::execute($monthlySalaryBase, $voluntaryEe, $hdmfYear);

                        $pagibig_contributable_salary = round($monthlySalaryBase, 2);
                        $pagibig_salary_basis = round((float) $hdmfCalc['salary_basis'], 2);
                        $pagibig_ee_rate = round((float) $hdmfCalc['ee_rate'], 4);
                        $pagibig_er_rate = round((float) $hdmfCalc['er_rate'], 4);
                        // Dynamic cap from the active table rule (default 200.00 per HDMF Circular 460)
                        $hdmfMaxEeCap  = (float) ($hdmfCalc['max_ee_contribution'] ?? 200.00);

                        $monthlyEe = (float) $hdmfCalc['total_ee'];
                        $monthlyEr = (float) $hdmfCalc['mandatory_er'];

                        $hdmfMonthlyEe = $monthlyEe;

                        if ($periodType == 3) {
                            $pagibig = $monthlyEe;
                            $pagibig_er = $monthlyEr;
                        } else if (self::isBothPeriodsMatch($job->ibig_period_type)) {
                            // If configured for both cutoffs ([1, 2]), split 50/50
                            $pagibig = round($monthlyEe / 2, 2);
                            $pagibig_er = round($monthlyEr / 2, 2);
                        } else {
                            $pagibig = $monthlyEe;
                            $pagibig_er = $monthlyEr;
                        }
                    }
                }

                // Guard against double-deduction & enforce Cumulative Monthly Cap Protection
                $priorEmpStatutory = $priorMonthStatutoryByAcct->get($employee->id, collect());
                $priorSssPaid      = $priorEmpStatutory->sum(fn($r) => (float)$r->sss + (float)$r->sss_wisp);
                $priorPhicPaid     = $priorEmpStatutory->sum(fn($r) => (float)$r->philhealth);
                $priorPagibigPaid  = $priorEmpStatutory->sum(fn($r) => (float)$r->pagibig);

                // SSS Cumulative Monthly Cap Protection
                if ($fullMonthlySss > 0) {
                    $maxAllowableSss = max(0.00, round($fullMonthlySss - $priorSssPaid, 2));
                    $currentSssTotal = round($sss + $sss_wisp, 2);

                    if ($currentSssTotal > $maxAllowableSss) {
                        if ($maxAllowableSss <= 0) {
                            $sss = 0.00;
                            $sss_wisp = 0.00;
                            $sss_er = 0.00;
                            $sss_ec = 0.00;
                            $sss_wisp_er = 0.00;
                        } else {
                            $ratio = $currentSssTotal > 0 ? ($maxAllowableSss / $currentSssTotal) : 0;
                            $sss = round($sss * $ratio, 2);
                            $sss_wisp = round($sss_wisp * $ratio, 2);
                            $sss_er = round($sss_er * $ratio, 2);
                            $sss_wisp_er = round($sss_wisp_er * $ratio, 2);
                        }
                    }
                }

                // PhilHealth Cumulative Monthly Cap Protection
                if ($phicMonthlyEe > 0) {
                    $maxAllowablePhic = max(0.00, round($phicMonthlyEe - $priorPhicPaid, 2));
                    if ($philhealth > $maxAllowablePhic) {
                        $philhealth = $maxAllowablePhic;
                    }
                }

                // Pag-IBIG Cumulative Monthly Cap Protection
                // Cap is read from the active table rule; falls back to ₱200 (HDMF Circular 460 default)
                $hdmfEeCap = $hdmfMaxEeCap ?? 200.00;
                $maxAllowablePagibig = max(0.00, round($hdmfEeCap - $priorPagibigPaid, 2));
                if ($pagibig > $maxAllowablePagibig) {
                    $pagibig = $maxAllowablePagibig;
                }

                // 11. Withholding Tax (BIR Periodic Tax Table — TRAIN Law RR 2-2023)
                // Resolve employee's payroll frequency from paygroup.period → BIR frequency code.
                $paygroupId     = $employeePaygroupId->get($employee->id);
                $paygroupPeriod = $paygroupPeriods->get($paygroupId);
                $birFrequency   = ComputeWithholdingTaxAction::resolveFrequency($paygroupPeriod);

                // Compute tax on regular taxable earnings (excluding retro_pay and non-taxable adjustments)
                // Statutory deductions: SSS regular + SSS WISP (mandatory under RA 11199) + PhilHealth + Pag-IBIG
                $nonTaxableAdjustments = max(0, $adjustments - $taxable_adjustments);
                $regularTaxableGross = round($gross_pay - $retro_pay - $nonTaxableAdjustments, 2);
                $taxableIncome = max(0, $regularTaxableGross - ($sss + $sss_wisp + $philhealth + $pagibig));
                $withholding_tax = ComputeWithholdingTaxAction::execute(
                    $taxableIncome,
                    $job->internal_revenue === 'Table-Based',
                    $birFrequency,
                    $periodEnd
                );

                // 12. Loans & Other Deductions
                $hdmf_loan = $emp_hdmf_loan; // Pag-IBIG (HDMF) loan amortization
                $sss_loan = $emp_sss_loan;   // SSS salary loan amortization
                $loans = round($hdmf_loan + $sss_loan + $emp_other_loans, 2); // Aggregate loan amortizations
                $other_deductions = $special_deductions;

                // 13. Summary Totals
                $retro_tax = ($retro_pay > 0 && $shouldApplyRetro) ? floor(($retro_pay * 0.10) * 100) / 100 : 0.00;

                $total_deductions = round(
                    $late_deduction + $undertime_deduction + $absent_deduction +
                    $sss + $sss_wisp + $philhealth + $pagibig + $withholding_tax + $retro_tax + $loans + $other_deductions,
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
                        'philhealth_contributable_salary' => $philhealth_contributable_salary,
                        'philhealth_salary_basis' => $philhealth_salary_basis,
                        'philhealth_rate' => $philhealth_rate,
                        'philhealth_ee' => $philhealth,
                        'philhealth_er' => $philhealth_er,
                        'philhealth_total' => round($philhealth + $philhealth_er, 2),
                        'pagibig' => $pagibig,
                        'pagibig_contributable_salary' => $pagibig_contributable_salary,
                        'pagibig_salary_basis' => $pagibig_salary_basis,
                        'pagibig_ee_rate' => $pagibig_ee_rate,
                        'pagibig_er_rate' => $pagibig_er_rate,
                        'pagibig_ee' => $pagibig,
                        'pagibig_er' => $pagibig_er,
                        'pagibig_total' => round($pagibig + $pagibig_er, 2),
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
                                'sss_er'              => $sss_er,
                                'sss_ec'              => $sss_ec,
                                'sss_wisp_er'         => $sss_wisp_er,
                                'sss_msc'             => $sss_msc,
                                'philhealth'          => $philhealth,
                                'philhealth_er'       => $philhealth,
                                'pagibig'             => $pagibig,
                                'pagibig_er'          => min($pagibig, 200.00),
                                'withholding_tax'     => $withholding_tax,
                                'loans'               => $loans,
                                'hdmf_loan'           => $hdmf_loan,
                                'sss_loan'            => $sss_loan,
                                'other_deductions'    => $other_deductions,
                                'total_deductions'    => $total_deductions,
                            ],
                            'special_items' => $special_items_breakdown,
                            // Retro differential breakdown — only populated in merged mode
                            'retro_breakdown' => $retro_breakdown,
                            // Mid-cutoff raise split — only populated when a raise lands
                            // inside this period (old-rate days vs new-rate days).
                            'mid_period_breakdown' => $mid_period_breakdown,
                            'net_pay' => $net_pay,
                        ]
                    ]
                );

                // Update entry status to processed (locked into finalized payroll run)
                if ($empSpecialEntries->isNotEmpty()) {
                    PayrollEntry::whereIn('id', $empSpecialEntries->pluck('id'))->update(['status' => 2]);
                }

                // After a successful save, mark any retro-compensated periods so they
                // are excluded from future merged retro calculations (double-pay guard).
                if ($applyRetro && !empty($retro_breakdown)) {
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

            // Update run header totals and mark processed entries
            if ($processed > 0) {
                if (Schema::hasTable('payroll_entry')) {
                    PayrollEntry::where('idpayperiod', $periodId)
                        ->whereIn('idacct', $employeeIds)
                        ->where('status', 1)
                        ->update(['status' => 2]);
                }

                $run->headcount = PayrollRunDetail::where('idpayrun', $run->id)->count();
                $run->total_gross = PayrollRunDetail::where('idpayrun', $run->id)->sum('gross_pay');
                $run->total_net = PayrollRunDetail::where('idpayrun', $run->id)->sum('net_pay');
                $run->processed_by = $params['idacct'] ?? null;
                $run->processed_at = now();
                $run->save();

                $isLastChunk = !isset($params['is_last_chunk']) && !isset($periodParams['is_last_chunk'])
                    ? true
                    : (!empty($params['is_last_chunk']) || !empty($periodParams['is_last_chunk']));

                if ($payPeriod && $isLastChunk) {
                    $payPeriod->update([
                        'pay_process_status' => 1,
                        'pay_process_idacct' => $createdBy ?: ($params['idacct'] ?? null),
                        'pay_process_date'   => \Carbon\Carbon::now(),
                    ]);
                }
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

    /**
     * Check if a statutory deduction should be applied for the current cutoff period.
     * Matches integer periodType (1=1st half, 2=2nd half, 3=monthly), string numbers ("1", "2"),
     * and string descriptors ("1st-half", "2nd-half").
     * Defaults to TRUE when unconfigured (null/empty array in accountjob).
     */
    private static function isStatutoryPeriodMatch($periodType, $storedPeriods): bool
    {
        if (empty($storedPeriods)) {
            // Default rule: deduct on 1st Half (1) or Monthly (3) cutoff when unconfigured
            return $periodType == 1 || $periodType == 3;
        }

        if (is_string($storedPeriods)) {
            $decoded = json_decode($storedPeriods, true);
            $storedPeriods = is_array($decoded) ? $decoded : [$storedPeriods];
        }

        if (!is_array($storedPeriods) || empty($storedPeriods)) {
            return $periodType == 1 || $periodType == 3;
        }

        // Direct match
        if (in_array($periodType, $storedPeriods) || in_array((string)$periodType, $storedPeriods)) {
            return true;
        }

        // Match string descriptor aliases
        foreach ($storedPeriods as $val) {
            $v = strtolower(trim((string)$val));
            if ($periodType == 1 && (str_contains($v, '1st') || str_contains($v, 'first') || $v === '1')) {
                return true;
            }
            if ($periodType == 2 && (str_contains($v, '2nd') || str_contains($v, 'second') || $v === '2')) {
                return true;
            }
            if ($periodType == 3 || $v === 'monthly' || $v === 'all' || $v === 'both') {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if storedPeriods is configured for BOTH 1st and 2nd half cutoffs.
     */
    private static function isBothPeriodsMatch($storedPeriods): bool
    {
        if (empty($storedPeriods)) {
            return false;
        }

        if (is_string($storedPeriods)) {
            $decoded = json_decode($storedPeriods, true);
            $storedPeriods = is_array($decoded) ? $decoded : [$storedPeriods];
        }

        if (!is_array($storedPeriods)) {
            return false;
        }

        $has1 = in_array(1, $storedPeriods) || in_array('1', $storedPeriods) || in_array('1st-half', $storedPeriods);
        $has2 = in_array(2, $storedPeriods) || in_array('2', $storedPeriods) || in_array('2nd-half', $storedPeriods);

        return $has1 && $has2;
    }
}
