<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\DB;
use Exception;

class GetPayrollSummaryQuery extends Query
{
    public static function execute($params = [])
    {
        // 1. Resolve payroll period
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if ($cutoff_period instanceof \Illuminate\Http\JsonResponse || !$cutoff_period || empty($cutoff_period['id'])) {
            return [
                'period' => [
                    'id' => 0,
                    'period_start' => $params['from'] ?? '',
                    'period_end' => $params['to'] ?? '',
                    'pay_process_status' => 0
                ],
                'run' => null,
                'employees' => [],
                'totals' => self::zeroTotals(),
                ...self::emptyExtras(),
            ];
        }

        $periodId = $cutoff_period['id'];

        // 2. Find the payroll run
        $cycle = $params['cycle'] ?? 'regular';
        $run = PayrollRun::where('idpayperiod', $periodId)
            ->where('cycle', $cycle)
            ->first();

        if (!$run) {
            return [
                'period' => $cutoff_period,
                'run' => null,
                'employees' => [],
                'totals' => self::zeroTotals(),
                ...self::emptyExtras(),
            ];
        }

        // 3. Fetch payroll run details joined to vw_accounts_details and paygroup
        $details = PayrollRunDetail::where('payroll_run_detail.idpayrun', $run->id)
            ->join('vw_accounts_details', 'payroll_run_detail.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->leftJoin('paygroup', 'vw_accounts_details.idpaygrp', '=', 'paygroup.id')
            ->select(
                'payroll_run_detail.*',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.profile',
                'vw_accounts_details.civil_status',
                'vw_accounts_details.dependents',
                'vw_accounts_details.status as employee_status',
                'employee_status.type as employee_type',
                'paygroup.group as paygroup'
            )
            ->get();

        // 3b. Per-leave-type breakdown (Days) sourced from the timesheet snapshot.
        //     Amounts are derived per row as days * daily_rate (same basis as the
        //     aggregate leave_pay computed at process time).
        $acctIds = $details->pluck('idacct')->filter()->unique()->values()->all();
        $leaveRows = collect();
        if (!empty($acctIds)) {
            $leaveRows = DB::table('timesheet_summary_leaves')
                ->where('idpayperiod', $periodId)
                ->whereIn('idacct', $acctIds)
                ->get();
        }

        $leavesByAcct = [];    // idacct => [alias => total days]
        $leaveTypeLabels = []; // alias  => human label
        foreach ($leaveRows as $lr) {
            $alias = $lr->leave_alias ?: ($lr->leave_type ?: 'LEAVE');
            // Sum across carryover / current rows for the same type
            $leavesByAcct[$lr->idacct][$alias] = ($leavesByAcct[$lr->idacct][$alias] ?? 0) + (float) $lr->days;
            if (!isset($leaveTypeLabels[$alias])) {
                $leaveTypeLabels[$alias] = $lr->leave_type ?: $alias;
            }
        }

        // Order columns to mirror the payroll register; unknown types appended alphabetically.
        $preferredOrder = ['SL', 'VL', 'BDL', 'CL', 'ML', 'SPL', 'PL', 'LWOP', 'OBT'];
        $aliases = array_keys($leaveTypeLabels);
        usort($aliases, function ($a, $b) use ($preferredOrder) {
            $ia = array_search($a, $preferredOrder);
            $ib = array_search($b, $preferredOrder);
            $ia = $ia === false ? PHP_INT_MAX : $ia;
            $ib = $ib === false ? PHP_INT_MAX : $ib;
            return $ia === $ib ? strcmp($a, $b) : $ia <=> $ib;
        });
        $leaveTypes = array_map(fn($a) => ['alias' => $a, 'label' => $leaveTypeLabels[$a]], $aliases);

        $rows = [];
        $total_gross = 0;
        $total_deductions = 0;
        $total_net = 0;
        $sss = 0;
        $sss_wisp = 0;
        $philhealth = 0;
        $pagibig = 0;
        $withholding_tax = 0;
        $loans = 0;
        $hdmf_loan = 0;
        $sss_loan = 0;

        foreach ($details as $detail) {
            $gross = (float) $detail->gross_pay;
            $retro = (float) ($detail->retro ?? 0);
            $retro_tax = $retro > 0 ? floor(($retro * 0.10) * 100) / 100 : 0.00;
            
            $regular_wtax = (float) $detail->withholding_tax;
            $wtax = round($regular_wtax + $retro_tax, 2);

            $late = (float) $detail->late_deduction;
            $ut = (float) $detail->undertime_deduction;
            $absent = (float) $detail->absent_deduction;
            $sss_val = (float) $detail->sss;
            $sss_wisp_val = (float) $detail->sss_wisp;
            $ph_val = (float) $detail->philhealth;
            $ibig_val = (float) $detail->pagibig;
            $loans_val = (float) $detail->loans;
            $other_val = (float) $detail->other_deductions;

            $deductions = max((float) $detail->total_deductions, round($late + $ut + $absent + $sss_val + $sss_wisp_val + $ph_val + $ibig_val + $wtax + $loans_val + $other_val, 2));
            $net = round($gross - $deductions, 2);
            
            $total_gross += $gross;
            $total_deductions += $deductions;
            $total_net += $net;
            
            $sss += $sss_val;
            $sss_wisp += $sss_wisp_val;
            $philhealth += $ph_val;
            $pagibig += $ibig_val;
            $withholding_tax += $wtax;
            $loans += $loans_val;
            $hdmf_loan += (float) $detail->hdmf_loan;
            $sss_loan += (float) $detail->sss_loan;

            // Build per-leave-type breakdown for this employee: alias => { days, amount }.
            // Unpaid leave types (e.g. LWOP) carry days but no amount.
            $dailyRate = round((float) $detail->daily_rate, 2);
            $leavesBreakdown = [];
            foreach (($leavesByAcct[$detail->idacct] ?? []) as $alias => $days) {
                $days = round((float) $days, 2);
                $amount = self::isUnpaidLeave($alias, $leaveTypeLabels[$alias] ?? $alias)
                    ? 0.00
                    : round($days * $dailyRate, 2);
                $leavesBreakdown[$alias] = [
                    'days' => $days,
                    'amount' => $amount,
                ];
            }

            // Taxable split — mandatory EE contributions are non-taxable; the
            // remainder of gross is taxable (mirrors ProcessPayrollHandler's tax basis).
            $nonTaxable = round(
                $sss_val + $sss_wisp_val + $ph_val + $ibig_val,
                2
            );
            $totalTaxable = round($gross - $nonTaxable, 2);

            $rows[] = [
                'empid' => $detail->empid,
                'fullname' => $detail->fullname,
                'position' => $detail->position ?? 'N/A',
                'unit' => $detail->unit ?? 'General',
                'paygroup' => $detail->paygroup ?? 'General',
                'profile' => $detail->profile ?? null,
                'tax_status' => self::taxStatus($detail->civil_status, $detail->dependents),
                'remarks' => null,       // Manual/derived remarks — placeholder
                'employee_type' => $detail->employee_type ?? 'Regular',
                'salary' => round((float) $detail->salary, 2),
                'daily_rate' => round((float) $detail->daily_rate, 2),
                // Misc = all earnings other than Basic and Overtime, so Basic + Misc + OT reconciles to Gross
                'misc' => round(
                    (float) $detail->night_diff_pay + (float) $detail->holiday_pay +
                    (float) $detail->leave_pay + (float) $detail->adjustments + $retro,
                    2
                ),
                'non_taxable' => $nonTaxable,
                'total_taxable' => $totalTaxable,
                'worked_hrs' => round((float) $detail->worked_hrs, 2),
                'late_hrs' => round((float) $detail->late_hrs, 2),
                'ut_hrs' => round((float) $detail->ut_hrs, 2),
                'absent_days' => round((float) $detail->absent_days, 2),
                'leave_days' => round((float) $detail->leave_days, 2),
                'leaves_breakdown' => (object) $leavesBreakdown,
                'basic_pay' => round((float) $detail->basic_pay, 2),
                'ot_pay' => round((float) $detail->ot_pay, 2),
                'night_diff_pay' => round((float) $detail->night_diff_pay, 2),
                'holiday_pay' => round((float) $detail->holiday_pay, 2),
                'leave_pay' => round((float) $detail->leave_pay, 2),
                'adjustments' => round((float) $detail->adjustments, 2),
                'gross_pay' => round($gross, 2),
                'late_deduction' => round((float) $detail->late_deduction, 2),
                'undertime_deduction' => round((float) $detail->undertime_deduction, 2),
                'absent_deduction' => round((float) $detail->absent_deduction, 2),
                'sss' => round($sss_val, 2),
                'sss_wisp' => round($sss_wisp_val, 2),
                'philhealth' => round($ph_val, 2),
                'pagibig' => round($ibig_val, 2),
                'withholding_tax' => round($wtax, 2),
                'loans' => round($loans_val, 2),
                'hdmf_loan' => round((float) $detail->hdmf_loan, 2),
                'sss_loan' => round((float) $detail->sss_loan, 2),
                'other_deductions' => round($other_val + $late + $ut + $absent, 2),
                'total_deductions' => round($deductions, 2),
                'net_pay' => round($net, 2),
                'breakdown_json' => $detail->breakdown_json,
                'last_processed' => $detail->updated_at ? $detail->updated_at->format('Y-m-d H:i:s') : null,
            ];
        }

        // Filter options (all DB paygroups merged with current run paygroups)
        $departments = array_values(array_unique(array_filter(array_map(fn($r) => $r['unit'], $rows))));
        $employeeTypes = array_values(array_unique(array_filter(array_map(fn($r) => $r['employee_type'], $rows))));
        
        $dbPaygroups = DB::table('paygroup')->pluck('group')->filter()->toArray();
        $runPaygroups = array_filter(array_map(fn($r) => $r['paygroup'], $rows));
        $paygroups = array_values(array_unique(array_filter(array_merge($dbPaygroups, $runPaygroups))));
        
        sort($departments);
        sort($employeeTypes);
        sort($paygroups);

        // Server-side filtering
        $search = strtolower(trim((string) ($params['search'] ?? '')));
        $dept = (string) ($params['department'] ?? '');
        $empType = (string) ($params['employee_type'] ?? '');
        $payGroupParam = (string) ($params['paygroup'] ?? '');

        $filtered = array_values(array_filter($rows, function ($r) use ($search, $dept, $empType, $payGroupParam) {
            if ($search !== '') {
                $hit = str_contains(strtolower((string) $r['fullname']), $search)
                    || str_contains(strtolower((string) $r['empid']), $search)
                    || str_contains(strtolower((string) $r['position']), $search)
                    || str_contains(strtolower((string) $r['paygroup']), $search);
                if (!$hit) {
                    return false;
                }
            }
            if ($dept !== '' && $r['unit'] !== $dept) {
                return false;
            }
            if ($empType !== '' && $r['employee_type'] !== $empType) {
                return false;
            }
            if ($payGroupParam !== '' && $r['paygroup'] !== $payGroupParam) {
                return false;
            }
            return true;
        }));

        // Aggregate totals over the full filtered set (footer + metric cards)
        $sum = fn($k) => round(array_sum(array_map(fn($r) => $r[$k], $filtered)), 2);
        $totals = [
            'headcount' => count($filtered),
            'basic_pay' => $sum('basic_pay'),
            'misc' => $sum('misc'),
            'ot_pay' => $sum('ot_pay'),
            'total_taxable' => $sum('total_taxable'),
            'non_taxable' => $sum('non_taxable'),
            'total_gross' => $sum('gross_pay'),
            'late_deduction' => $sum('late_deduction'),
            'undertime_deduction' => $sum('undertime_deduction'),
            'absent_deduction' => $sum('absent_deduction'),
            'total_deductions' => $sum('total_deductions'),
            'total_net' => $sum('net_pay'),
            'sss' => $sum('sss'),
            'sss_wisp' => $sum('sss_wisp'),
            'philhealth' => $sum('philhealth'),
            'pagibig' => $sum('pagibig'),
            'withholding_tax' => $sum('withholding_tax'),
            'loans' => $sum('loans'),
            'hdmf_loan' => $sum('hdmf_loan'),
            'sss_loan' => $sum('sss_loan'),
            'other_deductions' => $sum('other_deductions'),
        ];

        // Pagination
        $total = count($filtered);
        $perPage = (int) ($params['per_page'] ?? 10);
        if ($perPage < 1) {
            $perPage = 10;
        }
        $page = max(1, (int) ($params['page'] ?? 1));
        $pageRows = array_slice($filtered, ($page - 1) * $perPage, $perPage);

        return [
            'period' => $cutoff_period,
            'run' => [
                'id' => $run->id,
                'cycle' => $run->cycle,
                'status' => $run->status == 1 ? 'final' : 'draft',
            ],
            'employees' => $pageRows,
            'totals' => $totals,
            'leave_types' => $leaveTypes,
            'departments' => $departments,
            'employee_types' => $employeeTypes,
            'paygroups' => $paygroups,
            'total' => $total,
            'per_page' => $perPage,
            'page' => $page,
            'count' => count($pageRows),
        ];
    }

    /**
     * Determine whether a leave type is unpaid (days recorded, but no pay).
     * Matches known unpaid aliases and any type labelled "without pay".
     */
    /**
     * Derive the BIR withholding tax-status code from civil status + dependents.
     * Married => ME, otherwise S; qualified dependents (capped at 4) appended.
     * e.g. Married w/ 2 deps => "ME2", Single w/ 0 => "S".
     * Note: under the TRAIN law this is informational (exemptions were removed).
     */
    private static function taxStatus($civilStatus, $dependents)
    {
        $base = (strcasecmp((string) $civilStatus, 'Married') === 0) ? 'ME' : 'S';
        $deps = max(0, min(4, (int) $dependents));
        return $deps > 0 ? $base . $deps : $base;
    }

    private static function isUnpaidLeave($alias, $label)
    {
        $unpaidAliases = ['LWOP', 'AWOL', 'WOP'];
        if (in_array(strtoupper((string) $alias), $unpaidAliases, true)) {
            return true;
        }
        return str_contains(strtolower((string) $label), 'without pay');
    }

    private static function zeroTotals()
    {
        return [
            'headcount' => 0,
            'basic_pay' => 0.00,
            'misc' => 0.00,
            'ot_pay' => 0.00,
            'total_taxable' => 0.00,
            'non_taxable' => 0.00,
            'total_gross' => 0.00,
            'total_deductions' => 0.00,
            'total_net' => 0.00,
            'sss' => 0.00,
            'sss_wisp' => 0.00,
            'philhealth' => 0.00,
            'pagibig' => 0.00,
            'withholding_tax' => 0.00,
            'loans' => 0.00,
            'hdmf_loan' => 0.00,
            'sss_loan' => 0.00,
            'other_deductions' => 0.00,
        ];
    }

    private static function emptyExtras()
    {
        $allDbPaygroups = DB::table('paygroup')->pluck('group')->filter()->unique()->values()->all();
        sort($allDbPaygroups);
        return [
            'leave_types' => [],
            'departments' => [],
            'employee_types' => [],
            'paygroups' => $allDbPaygroups,
            'total' => 0,
            'per_page' => 10,
            'page' => 1,
            'count' => 0,
        ];
    }
}

