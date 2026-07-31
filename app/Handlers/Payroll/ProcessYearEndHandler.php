<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\YearEndPeriod;
use App\Models\YtdDetail;
use App\Queries\Payroll\GetYearEndRosterQuery;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

        // 1. Resolve or create a dedicated Year-End pay period for the year
        $payPeriod = YearEndPeriod::firstOrCreate(
            ['year' => $year],
            [
                'period_start' => "{$year}-01-01",
                'period_end' => "{$year}-12-31",
                'paydate' => "{$year}-12-31",
                'pay_process_status' => 0,
                'status' => 0
            ]
        );

        // Gate: check if year-end payroll period is locked (pay_process_status = 1)
        if ((int) $payPeriod->pay_process_status === 1) {
            throw new Exception("Year-end payroll for {$year} is already closed and locked.");
        }

        // Fetch the final regular pay period of the year (for December wtax splitting)
        $finalPeriod = PayPeriod::where('year_end', $year)
            ->orderBy('period_end', 'desc')
            ->first();

        // 2. Load employees from the provided empids or integer account IDs
        $employees = AccountDetailVW::query()
            ->where(function ($q) use ($empIds) {
                $q->whereIn('empid', $empIds)
                  ->orWhereIn('id', $empIds);
            })
            ->get();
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
                DB::raw('SUM(payroll_run_detail.basic_pay)       as ytd_basic'),
                DB::raw('SUM(payroll_run_detail.sss)             as ytd_sss'),
                DB::raw('SUM(payroll_run_detail.philhealth)      as ytd_philhealth'),
                DB::raw('SUM(payroll_run_detail.pagibig)         as ytd_pagibig'),
                DB::raw('SUM(payroll_run_detail.withholding_tax) as ytd_tax_withheld')
            )
            ->get()
            ->keyBy('idacct');

        // 3b. Fetch 13th Month Pay for this year
        $thirteenthMonthPay = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_annual_period', 'payroll_run.idpayperiod', '=', 'payroll_annual_period.id')
            ->where('payroll_run.cycle', '13th')
            ->where('payroll_annual_period.year', $year)
            ->whereIn('payroll_run_detail.idacct', $employeeDbIds)
            ->groupBy('payroll_run_detail.idacct')
            ->select(
                'payroll_run_detail.idacct',
                DB::raw('SUM(payroll_run_detail.net_pay) as thirteenth_pay')
            )
            ->get()
            ->keyBy('idacct');

        // 3c. Fetch existing YTD detail records for previous employer values
        $existingYtdMap = YtdDetail::whereIn('idacct', $employeeDbIds)
            ->where('year', $year)
            ->get()
            ->keyBy('idacct');

        // 3d. December-only withholding tax (the final regular period of the year) — needed
        //     to split ytd_tax_withheld into wtaxjannov/wtaxdec for the BIR annualization record.
        $decAggregates = collect();
        if ($finalPeriod) {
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
        }

        // 4. Resolve or create the year_end payroll_run header
        $run = PayrollRun::firstOrCreate(
            ['idpayperiod' => $payPeriod->id, 'cycle' => 'year_end'],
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
            $payPeriod,
            $employees,
            $ytdAggregates,
            $thirteenthMonthPay,
            $existingYtdMap,
            $decAggregates,
            $run,
            $finalPeriod,
            $year,
            $processedBy,
            &$processed
        ) {
            foreach ($employees as $employee) {
                $ytd = $ytdAggregates->get($employee->id);
                $thirteenth = $thirteenthMonthPay->get($employee->id);
                $prevYtd = $existingYtdMap->get($employee->id);
                $dec = $decAggregates->get($employee->id);

                $ytd_gross        = $ytd ? round((float) $ytd->ytd_gross, 2)        : 0.00;
                $ytd_basic        = $ytd ? round((float) $ytd->ytd_basic, 2)        : 0.00;
                $ytd_sss          = $ytd ? round((float) $ytd->ytd_sss, 2)          : 0.00;
                $ytd_philhealth   = $ytd ? round((float) $ytd->ytd_philhealth, 2)   : 0.00;
                $ytd_pagibig      = $ytd ? round((float) $ytd->ytd_pagibig, 2)      : 0.00;
                $ytd_tax_withheld = $ytd ? round((float) $ytd->ytd_tax_withheld, 2) : 0.00;
                $gov_contri       = round($ytd_sss + $ytd_philhealth + $ytd_pagibig, 2);

                // BIR 90,000 threshold for 13th Month Pay & Other Benefits
                $thirteenth_pay   = $thirteenth ? round((float) $thirteenth->thirteenth_pay, 2) : 0.00;
                $max90k           = min(90000.00, $thirteenth_pay);
                $excess90k        = max(0.00, round($thirteenth_pay - 90000.00, 2));

                $taxbasicsalary     = ($ytd_basic > 0) ? $ytd_basic : $ytd_gross;
                $taxsof             = ($ytd_basic > 0) ? max(0.00, round($ytd_gross - $ytd_basic, 2)) : 0.00;
                $bs250kbelow        = 0.00;
                $deminimis          = 0.00;
                $nontaxsof          = 0.00;
                $nontaxincome       = round($gov_contri + $max90k + $bs250kbelow + $deminimis + $nontaxsof, 2);
                $totaltaxcompincome = max(0.00, round($taxbasicsalary + $taxsof - $gov_contri + $excess90k, 2));

                $prev_taxincome   = $prevYtd ? round((float) $prevYtd->prev_taxincome, 2) : 0.00;
                $prev_wtax        = $prevYtd ? round((float) $prevYtd->prev_wtax, 2)      : 0.00;

                $consolidated_taxable = round($totaltaxcompincome + $prev_taxincome, 2);
                $total_tax_collected  = round($ytd_tax_withheld + $prev_wtax, 2);

                // BIR annual tax due on consolidated taxable income
                $taxBreakdown   = GetYearEndRosterQuery::computeAnnualTax($consolidated_taxable);
                $annual_tax_due = $taxBreakdown['tax_due'];

                // Adjustment: positive = collectible, negative = refund
                $adjustment = round($annual_tax_due - $total_tax_collected, 2);

                // Net effect: refund adds to net pay (positive resulting_net), collectible reduces it
                $resulting_net = round(-$adjustment, 2);

                // Jan-Nov vs December withholding split
                $wtax_dec    = $dec ? round((float) $dec->wtax_dec, 2) : 0.00;
                $wtax_jannov = round($ytd_tax_withheld - $wtax_dec, 2);

                // Full BIR Calculation breakdown stored in breakdown_json
                $breakdown = [
                    'ytd_gross'          => $ytd_gross,
                    'thirteenth_pay'     => $thirteenth_pay,
                    'max90k'             => $max90k,
                    'excess90k'          => $excess90k,
                    'ytd_sss'            => $ytd_sss,
                    'ytd_philhealth'     => $ytd_philhealth,
                    'ytd_pagibig'        => $ytd_pagibig,
                    'gov_contri'         => $gov_contri,
                    'nontaxincome'       => $nontaxincome,
                    'taxbasicsalary'     => $taxbasicsalary,
                    'taxsof'             => $taxsof,
                    'totaltaxcompincome' => $totaltaxcompincome,
                    'prev_taxincome'     => $prev_taxincome,
                    'prev_wtax'          => $prev_wtax,
                    'annual_tax_due'     => $annual_tax_due,
                    'ytd_tax_withheld'   => $ytd_tax_withheld,
                    'adjustment'         => $adjustment,
                    'resulting_net'      => $resulting_net,
                ];

                PayrollRunDetail::updateOrCreate(
                    ['idpayrun' => $run->id, 'idacct' => $employee->id],
                    [
                        'idpayperiod'     => $payPeriod->id,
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

                // Persist the full BIR annualization record into ytd_details (2316/alphalist source of truth).
                YtdDetail::updateOrCreate(
                    ['idacct' => $employee->id, 'year' => $year],
                    [
                        'idpaygrp'           => $employee->idpaygrp ?? null,
                        'sdate'              => "{$year}-01-01",
                        'edate'              => "{$year}-12-31",
                        'year'               => $year,
                        'gross_amount'       => round($nontaxincome + $totaltaxcompincome, 2),
                        'nontaxincome'       => $nontaxincome,
                        'bs250kbelow'        => $bs250kbelow,
                        'max90k'             => $max90k,
                        'deminimis'          => $deminimis,
                        'nontaxsof'          => $nontaxsof,
                        'gov_contri'         => $gov_contri,
                        'taxbasicsalary'     => $taxbasicsalary,
                        'excess90k'          => $excess90k,
                        'taxsof'             => $taxsof,
                        'totaltaxcompincome' => $totaltaxcompincome,
                        'bracket_min'        => $taxBreakdown['bracket_min'],
                        'fixed_tax'          => $taxBreakdown['fixed_tax'],
                        'excess'             => $taxBreakdown['excess'],
                        'rate'               => $taxBreakdown['rate'],
                        'tox'                => $taxBreakdown['tox'],
                        'tax_due'            => $annual_tax_due,
                        'wtaxjannov'         => $wtax_jannov,
                        'wtaxdec'            => $wtax_dec,
                        'wtax'               => $total_tax_collected,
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
