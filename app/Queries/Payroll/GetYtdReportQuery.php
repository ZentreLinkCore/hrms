<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use App\Models\YtdDetail;
use App\Queries\Payroll\GetYearEndRosterQuery;
use Illuminate\Support\Facades\DB;

class GetYtdReportQuery extends Query
{
    /**
     * Fetch YTD payroll details and BIR annual tax computation.
     *
     * @param array $params { year?: int, include_drafts?: bool|int, search?: string, department?: string }
     * @return array
     */
    public static function execute($params = [])
    {
        // 1. Resolve years list and selected year
        $years = PayPeriod::distinct()
            ->whereNotNull('year_end')
            ->orderBy('year_end', 'desc')
            ->pluck('year_end')
            ->map(fn ($y) => (int) $y)
            ->values();

        if ($years->isEmpty()) {
            $years = collect([(int) date('Y')]);
        }

        $year = isset($params['year']) ? (int) $params['year'] : $years->first();
        $includeDrafts = isset($params['include_drafts']) ? filter_var($params['include_drafts'], FILTER_VALIDATE_BOOLEAN) : false;

        // 2. Find employees with payroll activity in the given year
        $detailAcctIds = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_period.year_end', $year)
            ->pluck('payroll_run_detail.idacct')
            ->unique()
            ->toArray();

        // 3. Query employees (active + those with payroll runs in selected year)
        $employeesQuery = AccountDetailVW::leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->leftJoin('paygroup', 'vw_accounts_details.idpaygrp', '=', 'paygroup.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.profile',
                'vw_accounts_details.status',
                'employee_status.type as employee_type',
                'paygroup.group as payroll_group',
                'vw_accounts_details.civil_status',
                'vw_accounts_details.dependents'
            );

        if (!empty($detailAcctIds)) {
            $employeesQuery->where(function($q) use ($detailAcctIds) {
                $q->where('vw_accounts_details.status', 1)
                  ->orWhereIn('vw_accounts_details.id', $detailAcctIds);
            });
        } else {
            $employeesQuery->where('vw_accounts_details.status', 1);
        }

        // Apply filters
        if (isset($params['search']) && !empty($params['search'])) {
            $search = strtolower($params['search']);
            $employeesQuery->where(function($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }
        if (isset($params['department']) && !empty($params['department'])) {
            $employeesQuery->where('vw_accounts_details.unit', $params['department']);
        }
        if (isset($params['paygroup']) && !empty($params['paygroup'])) {
            $employeesQuery->where('paygroup.group', $params['paygroup']);
        }
        if (isset($params['employee_type']) && !empty($params['employee_type'])) {
            $employeesQuery->where('employee_status.type', $params['employee_type']);
        }

        $allEmployees = $employeesQuery->get();
        $employeeDbIds = $allEmployees->pluck('id')->toArray();

        $dbPaygroups = DB::table('paygroup')->pluck('group')->filter()->toArray();
        $runPaygroups = $allEmployees->pluck('payroll_group')->filter()->toArray();
        $paygroups = array_values(array_unique(array_filter(array_merge($dbPaygroups, $runPaygroups))));
        sort($paygroups);

        if (empty($employeeDbIds)) {
            return [
                'year' => $year,
                'years' => $years->toArray(),
                'paygroups' => $paygroups,
                'employees' => [],
                'totals' => self::zeroTotals(),
                'count' => 0
            ];
        }

        // 4. Gather YTD totals per employee (from regular pay cycles)
        $ytdQuery = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run.cycle', 'regular')
            ->where('payroll_period.year_end', $year)
            ->whereIn('payroll_run_detail.idacct', $employeeDbIds);

        if (!$includeDrafts) {
            $ytdQuery->where('payroll_period.pay_process_status', 1);
        }

        $ytdAggregates = $ytdQuery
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

        // 5. Gather 13th Month Net Pays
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

        // 6. Gather Previous Employer values from YtdDetail
        $existingYtdMap = YtdDetail::whereIn('idacct', $employeeDbIds)
            ->where('year', $year)
            ->get()
            ->keyBy('idacct');

        // 7. Load period-by-period paycheck breakdowns for modal drill-downs
        $breakdownQuery = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_period.year_end', $year)
            ->whereIn('payroll_run_detail.idacct', $employeeDbIds);

        if (!$includeDrafts) {
            $breakdownQuery->where('payroll_period.pay_process_status', 1);
        }

        $allPeriodDetails = $breakdownQuery
            ->select(
                'payroll_run_detail.idacct',
                'payroll_period.id as period_id',
                'payroll_period.period_start',
                'payroll_period.period_end',
                'payroll_period.pay_process_status',
                'payroll_run_detail.gross_pay',
                'payroll_run_detail.sss',
                'payroll_run_detail.sss_wisp',
                'payroll_run_detail.philhealth',
                'payroll_run_detail.pagibig',
                'payroll_run_detail.withholding_tax',
                'payroll_run_detail.loans',
                'payroll_run_detail.other_deductions',
                'payroll_run_detail.total_deductions',
                'payroll_run_detail.net_pay'
            )
            ->orderBy('payroll_period.period_start')
            ->get()
            ->groupBy('idacct');

        // 8. Find processed year_end run details
        $yearEndPeriod = \App\Models\YearEndPeriod::where('year', $year)->first();
        $processedYearEndDetails = collect();
        if ($yearEndPeriod) {
            $yearEndRun = PayrollRun::where('idpayperiod', $yearEndPeriod->id)
                ->where('cycle', 'year_end')
                ->first();
            if ($yearEndRun) {
                $processedYearEndDetails = PayrollRunDetail::where('idpayrun', $yearEndRun->id)
                    ->whereIn('idacct', $employeeDbIds)
                    ->get()
                    ->keyBy('idacct');
            }
        }

        // 9. Build employee rows
        $list = [];
        foreach ($allEmployees as $employee) {
            $ytd = $ytdAggregates->get($employee->id);
            $thirteenth = $thirteenthMonthPay->get($employee->id);
            $prevYtd = $existingYtdMap->get($employee->id);
            $yearEndDetail = $processedYearEndDetails->get($employee->id);

            // current YTD earnings/deductions
            $annual_gross    = $ytd ? round((float) $ytd->ytd_gross, 2)        : 0.00;
            $ytd_basic      = $ytd ? round((float) $ytd->ytd_basic, 2)        : 0.00;
            $ytd_sss        = $ytd ? round((float) $ytd->ytd_sss, 2)          : 0.00;
            $ytd_philhealth = $ytd ? round((float) $ytd->ytd_philhealth, 2)   : 0.00;
            $ytd_pagibig    = $ytd ? round((float) $ytd->ytd_pagibig, 2)      : 0.00;
            $ytd_tax_withheld = $ytd ? round((float) $ytd->ytd_tax_withheld, 2) : 0.00;

            // non-taxable current
            $thirteenth_pay = $thirteenth ? round((float) $thirteenth->thirteenth_pay, 2) : 0.00;
            $non_tax_13th   = min(90000.00, $thirteenth_pay);
            $non_tax_de_minimis = 0.00; // default/placeholder
            $non_tax_salaries = 0.00;
            $non_tax_total  = round($ytd_sss + $ytd_philhealth + $ytd_pagibig + $non_tax_13th + $non_tax_de_minimis + $non_tax_salaries, 2);

            $gov_union_dues = round($ytd_sss + $ytd_philhealth + $ytd_pagibig, 2);

            // taxable current
            $taxbasicsalary = ($ytd_basic > 0) ? $ytd_basic : $annual_gross;
            $taxable_basic  = max(0.00, round($taxbasicsalary - $gov_union_dues, 2));
            $taxable_13th   = max(0.00, round($thirteenth_pay - 90000.00, 2));
            $taxable_salaries = ($ytd_basic > 0) ? max(0.00, round($annual_gross - $ytd_basic, 2)) : 0.00;
            $taxable_gross  = max(0.00, round($taxable_basic + $taxable_13th + $taxable_salaries, 2));

            // previous employer
            $prev_taxable      = $prevYtd ? round((float) $prevYtd->prev_taxincome, 2) : 0.00;
            $prev_non_taxable  = $prevYtd ? round((float) $prevYtd->prev_nontaxincome, 2) : 0.00;
            $prev_add_exclusion = $prevYtd ? round((float) $prevYtd->prev_additional_exclusion, 2) : 0.00;
            $prev_13th_exempt  = $prevYtd ? round((float) $prevYtd->prev_13th_month_pay, 2) : 0.00;
            $prev_de_minimis   = $prevYtd ? round((float) $prevYtd->prev_deminimis, 2) : 0.00;
            $prev_tax_withheld = $prevYtd ? round((float) $prevYtd->prev_wtax, 2) : 0.00;

            // consolidated tax net income
            $taxable_net_income = round($taxable_gross + $prev_taxable, 2);
            $total_tax_withheld = round($ytd_tax_withheld + $prev_tax_withheld, 2);

            // computation adjustments (reconciliation)
            $calc = GetYearEndRosterQuery::computeAnnualTax($taxable_net_income);
            $bracket_min         = $calc['bracket_min'];
            $excess_over_minimum = $calc['excess'];
            $tax_rate            = $calc['rate'] * 100;
            $tax_on_excess       = $calc['tox'];
            $fixed_tax           = $calc['fixed_tax'];

            if ($yearEndDetail) {
                $adjustment  = round((float) $yearEndDetail->withholding_tax, 2); // adjustments stored in wtax
                $tax_due     = round($total_tax_withheld + $adjustment, 2);
                $tax_refund  = max(0.00, round(-$adjustment, 2));
                $tax_payable = max(0.00, round($adjustment, 2));
            } else {
                $tax_due     = $calc['tax_due'];
                $adjustment  = round($tax_due - $total_tax_withheld, 2);
                $tax_refund  = max(0.00, round(-$adjustment, 2));
                $tax_payable = max(0.00, round($adjustment, 2));
            }

            // period breakouts
            $periods = collect($allPeriodDetails->get($employee->id) ?? [])
                ->map(fn($p) => [
                    'period_id' => $p->period_id,
                    'period_start' => $p->period_start,
                    'period_end' => $p->period_end,
                    'pay_process_status' => (int) $p->pay_process_status,
                    'gross_pay' => (float) $p->gross_pay,
                    'sss' => (float) $p->sss,
                    'sss_wisp' => (float) $p->sss_wisp,
                    'philhealth' => (float) $p->philhealth,
                    'pagibig' => (float) $p->pagibig,
                    'withholding_tax' => (float) $p->withholding_tax,
                    'loans' => (float) $p->loans,
                    'other_deductions' => (float) $p->other_deductions,
                    'total_deductions' => (float) $p->total_deductions,
                    'net_pay' => (float) $p->net_pay
                ])
                ->values()
                ->toArray();

            $list[] = [
                // Identity
                'payroll_group' => $employee->payroll_group ?: 'Regular',
                'empid' => $employee->empid,
                'fullname' => $employee->fullname,
                'position' => $employee->position ?: 'N/A',
                'unit' => $employee->unit ?: 'General',
                'profile' => $employee->profile ?? null,
                'tax_status' => $employee->civil_status ?: 'S/ME',
                'employee_type' => $employee->employee_type ?: 'Regular',

                // Earnings
                'annual_gross' => $annual_gross,

                // Non-taxable
                'non_tax_13th' => $non_tax_13th,
                'non_tax_de_minimis' => $non_tax_de_minimis,
                'non_tax_salaries' => $non_tax_salaries,
                'non_tax_total' => $non_tax_total,

                // Exclusion
                'gov_union_dues' => $gov_union_dues,

                // Taxable
                'taxable_basic' => $taxable_basic,
                'taxable_13th' => $taxable_13th,
                'taxable_salaries' => $taxable_salaries,
                'taxable_gross' => $taxable_gross,

                // Previous employer
                'prev_taxable' => $prev_taxable,
                'prev_non_taxable' => $prev_non_taxable,
                'prev_add_exclusion' => $prev_add_exclusion,
                'prev_13th_exempt' => $prev_13th_exempt,
                'prev_de_minimis' => $prev_de_minimis,
                'prev_tax_withheld' => $prev_tax_withheld,

                // BIR Tax Annual Computation
                'taxable_net_income' => $taxable_net_income,
                'bracket_minimum' => $bracket_min,
                'excess_over_minimum' => $excess_over_minimum,
                'tax_rate' => $tax_rate,
                'tax_on_excess' => $tax_on_excess,
                'fixed_tax' => $fixed_tax,
                'tax_due' => $tax_due,
                'ytd_tax_withheld' => $ytd_tax_withheld,
                'tax_refund' => $tax_refund,
                'tax_payable' => $tax_payable,

                // breakdowns
                'periods' => $periods
            ];
        }

        // 10. Compute grand totals
        $totals = self::calculateGrandTotals($list);

        return [
            'year' => (int) $year,
            'years' => $years->toArray(),
            'paygroups' => $paygroups,
            'employees' => $list,
            'totals' => $totals,
            'count' => count($list)
        ];
    }

    /**
     * Compute totals across all employee records in the list.
     */
    private static function calculateGrandTotals(array $list): array
    {
        $totals = [
            'headcount' => count($list),
            'annual_gross' => 0.00,
            'non_tax_13th' => 0.00,
            'non_tax_de_minimis' => 0.00,
            'non_tax_salaries' => 0.00,
            'non_tax_total' => 0.00,
            'gov_union_dues' => 0.00,
            'taxable_basic' => 0.00,
            'taxable_13th' => 0.00,
            'taxable_salaries' => 0.00,
            'taxable_gross' => 0.00,
            'prev_taxable' => 0.00,
            'prev_non_taxable' => 0.00,
            'prev_add_exclusion' => 0.00,
            'prev_13th_exempt' => 0.00,
            'prev_de_minimis' => 0.00,
            'prev_tax_withheld' => 0.00,
            'taxable_net_income' => 0.00,
            'bracket_minimum' => 0.00,
            'excess_over_minimum' => 0.00,
            'tax_on_excess' => 0.00,
            'fixed_tax' => 0.00,
            'tax_due' => 0.00,
            'ytd_tax_withheld' => 0.00,
            'tax_refund' => 0.00,
            'tax_payable' => 0.00
        ];

        foreach ($list as $e) {
            $totals['annual_gross'] += $e['annual_gross'];
            $totals['non_tax_13th'] += $e['non_tax_13th'];
            $totals['non_tax_de_minimis'] += $e['non_tax_de_minimis'];
            $totals['non_tax_salaries'] += $e['non_tax_salaries'];
            $totals['non_tax_total'] += $e['non_tax_total'];
            $totals['gov_union_dues'] += $e['gov_union_dues'];
            $totals['taxable_basic'] += $e['taxable_basic'];
            $totals['taxable_13th'] += $e['taxable_13th'];
            $totals['taxable_salaries'] += $e['taxable_salaries'];
            $totals['taxable_gross'] += $e['taxable_gross'];
            $totals['prev_taxable'] += $e['prev_taxable'];
            $totals['prev_non_taxable'] += $e['prev_non_taxable'];
            $totals['prev_add_exclusion'] += $e['prev_add_exclusion'];
            $totals['prev_13th_exempt'] += $e['prev_13th_exempt'];
            $totals['prev_de_minimis'] += $e['prev_de_minimis'];
            $totals['prev_tax_withheld'] += $e['prev_tax_withheld'];
            $totals['taxable_net_income'] += $e['taxable_net_income'];
            $totals['bracket_minimum'] += $e['bracket_minimum'];
            $totals['excess_over_minimum'] += $e['excess_over_minimum'];
            $totals['tax_on_excess'] += $e['tax_on_excess'];
            $totals['fixed_tax'] += $e['fixed_tax'];
            $totals['tax_due'] += $e['tax_due'];
            $totals['ytd_tax_withheld'] += $e['ytd_tax_withheld'];
            $totals['tax_refund'] += $e['tax_refund'];
            $totals['tax_payable'] += $e['tax_payable'];
        }

        foreach ($totals as $k => $v) {
            if ($k !== 'headcount') {
                $totals[$k] = round($v, 2);
            }
        }

        return $totals;
    }

    /**
     * Default zero totals envelope
     */
    private static function zeroTotals(): array
    {
        return [
            'headcount' => 0,
            'annual_gross' => 0.00,
            'non_tax_13th' => 0.00,
            'non_tax_de_minimis' => 0.00,
            'non_tax_salaries' => 0.00,
            'non_tax_total' => 0.00,
            'gov_union_dues' => 0.00,
            'taxable_basic' => 0.00,
            'taxable_13th' => 0.00,
            'taxable_salaries' => 0.00,
            'taxable_gross' => 0.00,
            'prev_taxable' => 0.00,
            'prev_non_taxable' => 0.00,
            'prev_add_exclusion' => 0.00,
            'prev_13th_exempt' => 0.00,
            'prev_de_minimis' => 0.00,
            'prev_tax_withheld' => 0.00,
            'taxable_net_income' => 0.00,
            'bracket_minimum' => 0.00,
            'excess_over_minimum' => 0.00,
            'tax_on_excess' => 0.00,
            'fixed_tax' => 0.00,
            'tax_due' => 0.00,
            'ytd_tax_withheld' => 0.00,
            'tax_refund' => 0.00,
            'tax_payable' => 0.00
        ];
    }
}
