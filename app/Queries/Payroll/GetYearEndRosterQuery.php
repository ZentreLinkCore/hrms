<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetYearEndRosterQuery extends Query
{
    /**
     * Fetch the Year-End annualization roster for a given calendar year.
     *
     * For each active employee, returns:
     *   ytd_gross         — Σ gross_pay (regular-cycle runs in the year)
     *   ytd_sss           — Σ sss contributions
     *   ytd_philhealth    — Σ philhealth contributions
     *   ytd_pagibig       — Σ pagibig contributions
     *   ytd_taxable       — ytd_gross − (ytd_sss + ytd_philhealth + ytd_pagibig)
     *   ytd_tax_withheld  — Σ withholding_tax (regular cycles only)
     *   annual_tax_due    — BIR annual table applied to ytd_taxable
     *   adjustment        — annual_tax_due − ytd_tax_withheld
     *                       negative = REFUND (over-withheld), positive = COLLECTIBLE
     *   resulting_net     — abs(adjustment); sign carries the meaning via `adjustment`
     *   payroll_status    — Pending | Processed | Closed
     *
     * Gates:
     *   tk_closed         — true when ALL pay periods for the year are TK-locked
     *   pay_processed     — true when a year_end payroll_run exists and is locked
     *
     * @param array $params { year?: int }
     */
    public static function execute($params = [])
    {
        $year = isset($params['year']) ? (int) $params['year'] : (int) date('Y');

        // 1. Resolve or create a dedicated Year-End pay period for the year
        $payPeriod = \App\Models\YearEndPeriod::firstOrCreate(
            ['year' => $year],
            [
                'period_start' => "{$year}-01-01",
                'period_end' => "{$year}-12-31",
                'paydate' => "{$year}-12-31",
                'pay_process_status' => 0,
                'status' => 1
            ]
        );

        // Gates: Year-End tax annualization has no timekeeping dependencies (always closed)
        // and payroll must not be already locked (pay_process_status = 1)
        $tk_closed = true;
        $pay_processed = (int) $payPeriod->pay_process_status === 1;

        $idpaygrp = isset($params['idpaygrp']) ? $params['idpaygrp'] : null;

        // 3. Fetch active employees
        $activeEmployeesQuery = AccountDetailVW::leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->leftJoin('paygroup', 'vw_accounts_details.idpaygrp', '=', 'paygroup.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.profile',
                'vw_accounts_details.status',
                'vw_accounts_details.idpaygrp',
                'paygroup.group as pay_group_name',
                'employee_status.type as employee_type'
            )
            ->where('vw_accounts_details.status', 1);

        if (!empty($idpaygrp)) {
            $activeEmployeesQuery->where('vw_accounts_details.idpaygrp', $idpaygrp);
        }

        $activeEmployees = $activeEmployeesQuery->get();

        $employeeDbIds = $activeEmployees->pluck('id')->toArray();

        // 4. YTD aggregation — Σ across all regular-cycle payroll_run_detail rows for this year
        $ytdAggregates = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run.cycle', 'regular')
            ->where('payroll_period.year_end', $year)
            ->whereIn('payroll_run_detail.idacct', $employeeDbIds)
            ->groupBy('payroll_run_detail.idacct')
            ->select(
                'payroll_run_detail.idacct',
                DB::raw('SUM(payroll_run_detail.gross_pay)        as ytd_gross'),
                DB::raw('SUM(payroll_run_detail.basic_pay)        as ytd_basic'),
                DB::raw('SUM(payroll_run_detail.sss)              as ytd_sss'),
                DB::raw('SUM(payroll_run_detail.philhealth)       as ytd_philhealth'),
                DB::raw('SUM(payroll_run_detail.pagibig)          as ytd_pagibig'),
                DB::raw('SUM(payroll_run_detail.withholding_tax)  as ytd_tax_withheld')
            )
            ->get()
            ->keyBy('idacct');

        // 4b. Fetch 13th Month Pay for this year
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

        // 4c. Fetch existing YTD detail records for previous employer values
        $existingYtdMap = \App\Models\YtdDetail::whereIn('idacct', $employeeDbIds)
            ->where('year', $year)
            ->get()
            ->keyBy('idacct');

        // 5. Fetch processed year_end run details (if this year_end run already exists)
        $yearEndRun = PayrollRun::where('idpayperiod', $payPeriod->id)
            ->where('cycle', 'year_end')
            ->first();

        $processedDetails = collect();
        if ($yearEndRun) {
            $processedDetails = PayrollRunDetail::where('idpayrun', $yearEndRun->id)
                ->whereIn('idacct', $employeeDbIds)
                ->get()
                ->keyBy('idacct');
        }

        // 6. Build roster
        $list = [];
        foreach ($activeEmployees as $employee) {
            $ytd = $ytdAggregates->get($employee->id);
            $thirteenth = $thirteenthMonthPay->get($employee->id);
            $prevYtd = $existingYtdMap->get($employee->id);
            $detail = $processedDetails->get($employee->id);

            $ytd_gross        = $ytd ? round((float) $ytd->ytd_gross, 2)        : 0.00;
            $ytd_basic        = $ytd ? round((float) $ytd->ytd_basic, 2)        : 0.00;
            $ytd_sss          = $ytd ? round((float) $ytd->ytd_sss, 2)          : 0.00;
            $ytd_philhealth   = $ytd ? round((float) $ytd->ytd_philhealth, 2)   : 0.00;
            $ytd_pagibig      = $ytd ? round((float) $ytd->ytd_pagibig, 2)      : 0.00;
            $ytd_tax_withheld = $ytd ? round((float) $ytd->ytd_tax_withheld, 2) : 0.00;
            $gov_contri       = round($ytd_sss + $ytd_philhealth + $ytd_pagibig, 2);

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

            // If the employee has already been processed this year_end, use persisted values
            if ($detail) {
                // Persisted adjustment is stored in withholding_tax column of the year_end detail
                $adjustment     = round((float) $detail->withholding_tax, 2);
                $annual_tax_due = round($total_tax_collected + $adjustment, 2);
                $resulting_net  = round(-$adjustment, 2);
                $breakdown_json = $detail->breakdown_json;
                $last_processed = optional($detail->updated_at)->format('Y-m-d H:i:s');
            } else {
                // Preview: compute annualized tax from YTD taxable
                $annual_tax_due = self::computeAnnualTax($consolidated_taxable)['tax_due'];
                $adjustment     = round($annual_tax_due - $total_tax_collected, 2);
                $resulting_net  = round(-$adjustment, 2);
                $breakdown_json = [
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
                $last_processed = null;
            }

            // Status gating
            if ($pay_processed) {
                $payroll_status = 'Closed';
            } elseif ($detail) {
                $payroll_status = 'Processed';
            } else {
                $payroll_status = 'Pending';
            }

            $list[] = [
                'empid'          => $employee->empid,
                'fullname'       => $employee->fullname,
                'position'       => $employee->position ?? 'N/A',
                'unit'           => $employee->unit ?? 'General',
                'employee_type'  => $employee->employee_type ?? 'Regular',
                'idpaygrp'       => $employee->idpaygrp,
                'pay_group_name' => $employee->pay_group_name ?? 'General Pay Group',
                'profile'        => $employee->profile,

                // YTD aggregation & BIR fields
                'ytd_gross'          => $ytd_gross,
                'thirteenth_pay'     => $thirteenth_pay,
                'max90k'             => $max90k,
                'excess90k'          => $excess90k,
                'taxsof'             => $taxsof,
                'nontaxincome'       => $nontaxincome,
                'totaltaxcompincome' => $totaltaxcompincome,
                'ytd_sss'            => $ytd_sss,
                'ytd_philhealth'     => $ytd_philhealth,
                'ytd_pagibig'        => $ytd_pagibig,
                'ytd_taxable'        => $consolidated_taxable,
                'ytd_tax_withheld'   => $total_tax_collected,

                // Annualization
                'annual_tax_due'   => $annual_tax_due,
                'adjustment'       => $adjustment,        // <0 refund, >0 collectible
                'resulting_net'    => $resulting_net,

                'payroll_status'   => $payroll_status,
                'last_processed'   => $last_processed,
                'breakdown_json'   => $breakdown_json,
            ];
        }

        $payGroups = \App\Models\PayGroup::where('flags', 1)
            ->select('id', 'group as text')
            ->get();

        return [
            'period' => [
                'year'               => $year,
                'tk_process_status'  => $tk_closed ? 1 : 0,
                'pay_process_status' => $pay_processed ? 1 : 0,
            ],
            'gates' => [
                'tk_closed'     => $tk_closed,
                'pay_processed' => $pay_processed,
            ],
            'pay_groups' => $payGroups,
            'employees'  => $list,
            'count'      => count($list),
        ];
    }

    /**
     * BIR Annual Tax Table (TRAIN Law — RA 10963, effective 2023 onward).
     * Applies to the annualized taxable income of an employee.
     *
     * Brackets:
     *   0 – 250,000:           exempt (0%)
     *   250,001 – 400,000:     20% of excess over 250,000
     *   400,001 – 800,000:     30,000 + 25% of excess over 400,000
     *   800,001 – 2,000,000:  130,000 + 30% of excess over 800,000
     *   2,000,001 – 8,000,000: 490,000 + 32% of excess over 2,000,000
     *   > 8,000,000:          2,410,000 + 35% of excess over 8,000,000
     *
     * Returns the full bracket trace (not just the final tax due) so callers —
     * e.g. ProcessYearEndHandler — can persist bracket_min/fixed_tax/rate/excess/tox
     * individually into ytd_details for BIR 2316 / alphalist reporting.
     *
     * @return array{bracket_min: float, fixed_tax: float, rate: float, excess: float, tox: float, tax_due: float}
     */
    public static function computeAnnualTax(float $ytdTaxable): array
    {
        // BIR Revised Annual Withholding Tax Table (TRAIN Law — RA 10963, Effective 2023 Onward)
        if ($ytdTaxable <= 250000) {
            [$bracketMin, $fixedTax, $rate] = [0.00, 0.00, 0.00];
        } elseif ($ytdTaxable <= 400000) {
            [$bracketMin, $fixedTax, $rate] = [250000.00, 0.00, 0.15];
        } elseif ($ytdTaxable <= 800000) {
            [$bracketMin, $fixedTax, $rate] = [400000.00, 22500.00, 0.20];
        } elseif ($ytdTaxable <= 2000000) {
            [$bracketMin, $fixedTax, $rate] = [800000.00, 102500.00, 0.25];
        } elseif ($ytdTaxable <= 8000000) {
            [$bracketMin, $fixedTax, $rate] = [2000000.00, 402500.00, 0.30];
        } else {
            [$bracketMin, $fixedTax, $rate] = [8000000.00, 2202500.00, 0.35];
        }

        $excess = round(max(0.00, $ytdTaxable - $bracketMin), 2);
        $tox = round($excess * $rate, 2);
        $taxDue = round($fixedTax + $tox, 2);

        return [
            'bracket_min' => $bracketMin,
            'fixed_tax'   => $fixedTax,
            'rate'        => $rate,
            'excess'      => $excess,
            'tox'         => $tox,
            'tax_due'     => $taxDue,
        ];
    }
}
