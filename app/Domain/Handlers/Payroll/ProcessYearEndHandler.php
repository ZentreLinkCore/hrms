<?php

namespace App\Domain\Handlers\Payroll;

use App\Domain\Handlers\Handler;
use App\Domain\Queries\Payroll\GetYearEndRosterQuery;
use App\Models\AccountDetailVW;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use App\Models\YtdDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ProcessYearEndHandler extends Handler
{
    /**
     * Compute and persist year-end tax annualization for selected employees.
     *
     * Algorithm (per BIR year-end reconciliation):
     *   1. Aggregate YTD: ytd_gross, ytd_sss, ytd_philhealth, ytd_pagibig,
     *      ytd_tax_withheld from payroll_run_detail (cycle='regular') for the year.
     *   2. ytd_taxable = ytd_gross − (ytd_sss + ytd_philhealth + ytd_pagibig)
     *   3. annual_tax_due = BIR annual table (GetYearEndRosterQuery::computeAnnualTax)
     *   4. adjustment = annual_tax_due − ytd_tax_withheld
     *        adjustment < 0 → REFUND (over-withheld → increases net pay)
     *        adjustment > 0 → COLLECTIBLE (under-withheld → decreases net pay)
     *   5. Upsert payroll_run_detail (cycle='year_end'):
     *        withholding_tax = adjustment   (negative refund, positive collectible)
     *        net_pay         = -adjustment  (refund positive, collectible negative)
     *
     * Gating:
     *   - Blocks if a year_end payroll_run.status = 1 (closed/locked).
     *
     * Persists to:
     *   payroll_run     (cycle='year_end') — one header per year
     *   payroll_run_detail                 — one row per employee per year (drives Payroll Closing/Payslip)
     *   ytd_details                        — one row per employee (BIR 2316 / alphalist annualization record)
     *
     * @param array $params { emp_ids: string[], year: int, idacct: int }
     * @throws Exception when period is locked or no employees selected
     */
    public static function execute($params = [])
    {
        $empIds      = $params['emp_ids'] ?? [];
        $year        = isset($params['year']) ? (int) $params['year'] : (int) date('Y');
        $processedBy = $params['idacct'] ?? null;

        if (empty($empIds)) {
            throw new Exception('No employees selected for year-end processing.');
        }

        Log::info('[YEAR-END-PROCESS] Start', ['requested' => count($empIds), 'year' => $year]);

        // 1. Resolve the final pay period for the year (the anchor for the year_end run)
        //    We use the last regular payroll_period of the year as the period reference.
        $finalPeriod = PayPeriod::where('year_end', $year)
            ->orderBy('period_end', 'desc')
            ->first();

        if (!$finalPeriod) {
            throw new Exception("No payroll period found for year {$year}. Cannot anchor year-end run.");
        }

        // Gate: check if a year_end payroll_run is already locked (status = 1).
        //    Join directly — payPeriod() is a dynamic relationship and fails in whereHas.
        $existingRun = PayrollRun::join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run.cycle', 'year_end')
            ->where('payroll_period.year_end', $year)
            ->select('payroll_run.*')
            ->first();

        if ($existingRun && (int) $existingRun->status === 1) {
            throw new Exception("Year-end payroll for {$year} is already closed and locked.");
        }

        // 2. Load employees from the provided empids
        $employees     = AccountDetailVW::whereIn('empid', $empIds)->get();
        $employeeDbIds = $employees->pluck('id')->toArray();

        if ($employees->isEmpty()) {
            throw new Exception('None of the selected employee IDs were found in the system.');
        }

        // 3. YTD aggregation from regular-cycle payroll_run_detail rows
        $ytdAggregates = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run.cycle', 'regular')
            ->where('payroll_period.year_end', $year)
            ->whereIn('payroll_run_detail.idacct', $employeeDbIds)
            ->groupBy('payroll_run_detail.idacct')
            ->select(
                'payroll_run_detail.idacct',
                DB::raw('SUM(payroll_run_detail.gross_pay)       as ytd_gross'),
                DB::raw('SUM(payroll_run_detail.sss)             as ytd_sss'),
                DB::raw('SUM(payroll_run_detail.philhealth)      as ytd_philhealth'),
                DB::raw('SUM(payroll_run_detail.pagibig)         as ytd_pagibig'),
                DB::raw('SUM(payroll_run_detail.withholding_tax) as ytd_tax_withheld')
            )
            ->get()
            ->keyBy('idacct');

        // 3b. December-only withholding tax (the final regular period of the year) — needed
        //     to split ytd_tax_withheld into wtaxjannov/wtaxdec for the BIR annualization record.
        $decAggregates = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->where('payroll_run.cycle', 'regular')
            ->where('payroll_run.idpayperiod', $finalPeriod->id)
            ->whereIn('payroll_run_detail.idacct', $employeeDbIds)
            ->groupBy('payroll_run_detail.idacct')
            ->select(
                'payroll_run_detail.idacct',
                DB::raw('SUM(payroll_run_detail.withholding_tax) as wtax_dec')
            )
            ->get()
            ->keyBy('idacct');

        // 4. Resolve or create the year_end payroll_run header
        $run = PayrollRun::firstOrCreate(
            ['idpayperiod' => $finalPeriod->id, 'cycle' => 'year_end'],
            [
                'status'       => 0,
                'headcount'    => 0,
                'total_gross'  => 0.00,
                'total_net'    => 0.00,
                'processed_by' => $processedBy,
                'processed_at' => now(),
            ]
        );

        $processed = 0;

        DB::transaction(function () use (
            $employees,
            $ytdAggregates,
            $decAggregates,
            $run,
            $finalPeriod,
            $year,
            $processedBy,
            &$processed
        ) {
            foreach ($employees as $employee) {
                $ytd = $ytdAggregates->get($employee->id);
                $dec = $decAggregates->get($employee->id);

                $ytd_gross        = $ytd ? round((float) $ytd->ytd_gross, 2)        : 0.00;
                $ytd_sss          = $ytd ? round((float) $ytd->ytd_sss, 2)          : 0.00;
                $ytd_philhealth   = $ytd ? round((float) $ytd->ytd_philhealth, 2)   : 0.00;
                $ytd_pagibig      = $ytd ? round((float) $ytd->ytd_pagibig, 2)      : 0.00;
                $ytd_tax_withheld = $ytd ? round((float) $ytd->ytd_tax_withheld, 2) : 0.00;
                $gov_contri       = round($ytd_sss + $ytd_philhealth + $ytd_pagibig, 2);

                // YTD Taxable = gross − statutory deductions
                $ytd_taxable = round($ytd_gross - $gov_contri, 2);
                $ytd_taxable = max(0.00, $ytd_taxable);

                // BIR annual tax due (full bracket trace, for the ytd_details record below)
                $taxBreakdown   = GetYearEndRosterQuery::computeAnnualTax($ytd_taxable);
                $annual_tax_due = $taxBreakdown['tax_due'];

                // Adjustment: positive = collectible, negative = refund
                $adjustment = round($annual_tax_due - $ytd_tax_withheld, 2);

                // Net effect: refund adds to net pay (positive resulting_net), collectible reduces it
                $resulting_net = round(-$adjustment, 2);

                // Jan-Nov vs December withholding split (classic BIR annualization technique —
                // the full-year adjustment is applied against the December cutoff).
                $wtax_dec    = $dec ? round((float) $dec->wtax_dec, 2) : 0.00;
                $wtax_jannov = round($ytd_tax_withheld - $wtax_dec, 2);

                // Calculation breakdown stored in breakdown_json
                $breakdown = [
                    'ytd_gross'        => $ytd_gross,
                    'ytd_sss'          => $ytd_sss,
                    'ytd_philhealth'   => $ytd_philhealth,
                    'ytd_pagibig'      => $ytd_pagibig,
                    'ytd_taxable'      => $ytd_taxable,
                    'ytd_tax_withheld' => $ytd_tax_withheld,
                    'annual_tax_due'   => $annual_tax_due,
                    'adjustment'       => $adjustment,
                    'resulting_net'    => $resulting_net,
                ];

                PayrollRunDetail::updateOrCreate(
                    ['idpayrun' => $run->id, 'idacct' => $employee->id],
                    [
                        'idpayperiod'     => $finalPeriod->id,
                        'salary'          => 0.00,
                        'daily_rate'      => 0.00,
                        'hourly_rate'     => 0.00,
                        'worked_hrs'      => 0.00,
                        'late_hrs'        => 0.00,
                        'ut_hrs'          => 0.00,
                        'absent_days'     => 0.00,
                        'leave_days'      => 0.00,

                        // Gross is 0 for year-end: the only meaningful value is the tax adjustment
                        'basic_pay'       => 0.00,
                        'gross_pay'       => 0.00,

                        // adjustment: negative = refund (credit), positive = collectible (debit)
                        'withholding_tax' => $adjustment,

                        'total_deductions' => max(0.00, $adjustment),   // collectible portion only
                        'net_pay'          => $resulting_net,            // refund = positive, collectible = negative
                        'breakdown_json'   => $breakdown,
                        'released_at'      => null,
                        'released_by'      => null,
                    ]
                );

                // Persist the full BIR annualization record into ytd_details (2316/alphalist
                // source of truth). Keyed by idacct only — matches the single-row-per-employee
                // convention already used by the HR "Previous Employer" declaration feature
                // (see HandleAccountDetails::handlePreviousEmployerUpdate), so a prior prev_*
                // declaration on this row is preserved rather than duplicated into a new row.
                // Note: prev_taxincome/prev_wtax merging into the annual computation itself
                // (substituted filing) is deferred to a dedicated BIR 2316/alphalist feature —
                // this write only records the current-employer annualization.
                YtdDetail::updateOrCreate(
                    ['idacct' => $employee->id],
                    [
                        'idpaygrp'           => $employee->idpaygrp ?? null,
                        'sdate'              => "{$year}-01-01",
                        'edate'              => "{$year}-12-31",
                        'year'               => $year,
                        'gross_amount'       => $ytd_gross,
                        'nontaxincome'       => $gov_contri,
                        'gov_contri'         => $gov_contri,
                        'taxbasicsalary'     => $ytd_taxable,
                        'totaltaxcompincome' => $ytd_taxable,
                        'bracket_min'        => $taxBreakdown['bracket_min'],
                        'fixed_tax'          => $taxBreakdown['fixed_tax'],
                        'excess'             => $taxBreakdown['excess'],
                        'rate'               => $taxBreakdown['rate'],
                        'tox'                => $taxBreakdown['tox'],
                        'tax_due'            => $annual_tax_due,
                        'wtaxjannov'         => $wtax_jannov,
                        'wtaxdec'            => $wtax_dec,
                        'wtax'               => $ytd_tax_withheld,
                        'tax_refund'         => max(0.00, -$adjustment),
                        'tax_payable'        => max(0.00, $adjustment),
                    ]
                );

                $processed++;
            }

            // Update payroll_run totals
            $totals = PayrollRunDetail::where('idpayrun', $run->id)
                ->select(
                    DB::raw('COUNT(id) as headcount'),
                    DB::raw('SUM(CASE WHEN net_pay > 0 THEN net_pay ELSE 0 END) as total_refunds'),
                    DB::raw('SUM(CASE WHEN net_pay < 0 THEN ABS(net_pay) ELSE 0 END) as total_collectibles')
                )
                ->first();

            $run->update([
                'headcount'   => $totals->headcount ?? 0,
                'total_gross' => $totals->total_refunds ?? 0.00,      // reuse total_gross for total refunds
                'total_net'   => $totals->total_collectibles ?? 0.00, // reuse total_net for total collectibles
                'processed_by' => $run->processed_by,
                'processed_at' => now(),
            ]);
        });

        Log::info('[YEAR-END-PROCESS] Complete', [
            'processed' => $processed,
            'run_id'    => $run->id,
            'year'      => $year,
        ]);

        return [
            'success'         => true,
            'processed_count' => $processed,
            'idpayrun'        => $run->id,
            'message'         => "Successfully processed year-end annualization for {$processed} employee(s).",
        ];
    }
}
