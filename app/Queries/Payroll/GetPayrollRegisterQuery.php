<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\DB;

/**
 * Detailed payroll register (prooflist). Assembles one row per employee with
 * the full per-category earnings breakdown (hours + amount), sourced from the
 * payroll snapshot: payroll_run_detail (+ breakdown_json), timesheet_summary_leaves.
 */
class GetPayrollRegisterQuery extends Query
{
    // Fixed category column order (mirrors ProcessPayrollHandler + the register design)
    private const OT_COLS = ['ot_reg', 'ot_rd', 'ot_sh', 'ot_shrd', 'ot_lh', 'ot_lhrd', 'ot_lsh', 'ot_lshrd'];
    private const NIGHT_COLS = ['np_npreg', 'np_rd', 'np_sh', 'np_lh', 'npot_npot', 'npot_rd', 'npot_sh', 'npot_lh'];
    private const HOLIDAY_COLS = ['h_sh', 'h_shrd', 'h_lh', 'h_lhrd', 'h_lsh', 'h_lshrd'];

    public static function execute($params = [])
    {
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if ($cutoff_period instanceof \Illuminate\Http\JsonResponse || !$cutoff_period || empty($cutoff_period['id'])) {
            return self::emptyResult($params);
        }

        $periodId = $cutoff_period['id'];
        $cycle = $params['cycle'] ?? 'regular';

        $run = PayrollRun::where('idpayperiod', $periodId)->where('cycle', $cycle)->first();
        if (!$run) {
            return array_merge(['period' => $cutoff_period], self::emptyPayload());
        }

        $details = PayrollRunDetail::where('payroll_run_detail.idpayrun', $run->id)
            ->join('vw_accounts_details', 'payroll_run_detail.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->leftJoin('paygroup', 'vw_accounts_details.idpaygrp', '=', 'paygroup.id')
            ->select(
                'payroll_run_detail.*',
                'vw_accounts_details.empid',
                'vw_accounts_details.fname',
                'vw_accounts_details.lname',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.profile',
                'vw_accounts_details.status as employee_status',
                'employee_status.type as employee_type',
                'paygroup.group as paygroup'
            )
            ->orderBy('vw_accounts_details.fname', 'asc')
            ->orderBy('vw_accounts_details.lname', 'asc')
            ->get();

        // Per-leave-type breakdown (Days) from the timesheet snapshot.
        $acctIds = $details->pluck('idacct')->filter()->unique()->values()->all();
        $leaveRows = collect();
        if (!empty($acctIds)) {
            $leaveRows = DB::table('timesheet_summary_leaves')
                ->where('idpayperiod', $periodId)
                ->whereIn('idacct', $acctIds)
                ->get();
        }

        $leavesByAcct = [];
        $leaveTypeLabels = [];
        foreach ($leaveRows as $lr) {
            $alias = $lr->leave_alias ?: ($lr->leave_type ?: 'LEAVE');
            $leavesByAcct[$lr->idacct][$alias] = ($leavesByAcct[$lr->idacct][$alias] ?? 0) + (float) $lr->days;
            if (!isset($leaveTypeLabels[$alias])) {
                $leaveTypeLabels[$alias] = $lr->leave_type ?: $alias;
            }
        }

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

        // ── Collect all unique special item types across all employees ────────
        // These come from breakdown_json.special_items[].transtype_key / transtype_name.
        // Used to build dynamic columns in the payroll register frontend.
        $allSpecialItemTypes = []; // key => ['key', 'label', 'kind']

        $rows = [];
        foreach ($details as $detail) {
            $dailyRate = round((float) $detail->daily_rate, 2);
            $bj = is_array($detail->breakdown_json) ? $detail->breakdown_json : [];
            $cats = $bj['categories'] ?? [];

            // Per-type leaves (amount = days * daily rate; unpaid types show 0)
            $leaves = [];
            foreach (($leavesByAcct[$detail->idacct] ?? []) as $alias => $days) {
                $days = round((float) $days, 2);
                $amount = self::isUnpaidLeave($alias, $leaveTypeLabels[$alias] ?? $alias)
                    ? 0.00
                    : round($days * $dailyRate, 2);
                $leaves[$alias] = ['days' => $days, 'amount' => $amount];
            }

            $retro = round((float) $detail->retro, 2);
            $retro_tax = $retro > 0 ? floor(($retro * 0.10) * 100) / 100 : 0.00;
            $regular_wtax = round((float) $detail->withholding_tax, 2);
            $total_wtax = round($regular_wtax + $retro_tax, 2);

            $late = round((float) $detail->late_deduction, 2);
            $ut = round((float) $detail->undertime_deduction, 2);
            $absent = round((float) $detail->absent_deduction, 2);
            $sss = round((float) $detail->sss, 2);
            $sss_wisp = round((float) $detail->sss_wisp, 2);
            $hdmf = round((float) $detail->pagibig, 2);
            $phic = round((float) $detail->philhealth, 2);
            $hdmf_loan = round((float) $detail->hdmf_loan, 2);
            $sss_loan = round((float) $detail->sss_loan, 2);
            $loans = round((float) $detail->loans, 2);
            $gross_pay = round((float) $detail->gross_pay, 2);

            // ── Dynamic special items (per transaction type) ──────────────────
            // Parse each special_item from breakdown_json; group amounts by transtype_key.
            // Earnings → si_* keys shown in Other Earnings; deductions → shown after Gross.
            $specialItemAmts = [];  // transtype_key => amount (signed: negative for deductions)
            $specialItems = $bj['special_items'] ?? [];
            foreach ($specialItems as $si) {
                $ttKey   = $si['transtype_key']  ?? null;
                $ttName  = $si['transtype_name'] ?? ($si['description'] ?? 'Other');
                $kind    = $si['kind']   ?? 'earning';
                $source  = $si['source'] ?? '';
                $amt     = (float) ($si['amount'] ?? 0);

                // Skip loan entries from dynamic deduction columns since loans have their own dedicated LOANS column
                $isLoan = ($source === 'loan') || str_starts_with(strtoupper($ttName), 'LOAN-') || str_contains(strtoupper($ttName), 'LOAN');
                if ($kind === 'deduction' && $isLoan) {
                    continue;
                }

                // Fallback key when old breakdown_json has no transtype_key yet
                if (!$ttKey) {
                    $ttKey = 'si_' . preg_replace('/[^a-z0-9_]/', '_', strtolower($ttName));
                }

                $specialItemAmts[$ttKey] = round(($specialItemAmts[$ttKey] ?? 0) + $amt, 2);

                // Register in manifest (first employee wins label/kind)
                if (!isset($allSpecialItemTypes[$ttKey])) {
                    $allSpecialItemTypes[$ttKey] = ['key' => $ttKey, 'label' => $ttName, 'kind' => $kind];
                }
            }

            // Total earning/deduction from special items (for calculated_deductions guard)
            $siEarningsTotal    = 0.00;
            $siDeductionsTotal  = 0.00;
            foreach ($allSpecialItemTypes as $ttKey => $meta) {
                $amt = $specialItemAmts[$ttKey] ?? 0;
                if ($meta['kind'] === 'earning') {
                    $siEarningsTotal += $amt;
                } else {
                    $siDeductionsTotal += $amt;
                }
            }
            $siDeductionsTotal = round($siDeductionsTotal, 2);

            // Use stored other_deductions as fallback when breakdown_json has no special_items yet
            $storedOtherDed = round((float) ($detail->other_deductions ?? 0), 2);
            $effectiveOtherDed = $siDeductionsTotal > 0 ? $siDeductionsTotal : $storedOtherDed;

            $calculated_deductions = round($late + $ut + $absent + $sss + $sss_wisp + $hdmf + $phic + $total_wtax + $loans + $effectiveOtherDed, 2);
            $total_deductions = max(round((float) $detail->total_deductions, 2), $calculated_deductions);
            $net_pay = round($gross_pay - $total_deductions, 2);

            $row = [
                // Identity
                'empid'         => $detail->empid,
                'fullname'      => $detail->fullname,
                'position'      => $detail->position ?? 'N/A',
                'unit'          => $detail->unit ?? 'General',
                'paygroup'      => $detail->paygroup ?? 'General',
                'profile'       => $detail->profile ?? null,
                'employee_type' => $detail->employee_type ?? 'Regular',

                // Base / rate
                'salary'        => round((float) $detail->salary, 2),
                'daily_rate'    => $dailyRate,
                'worked_hrs'    => round((float) $detail->worked_hrs, 2),
                'worked_amount' => round((float) $detail->basic_pay, 2),
                'late_hrs'      => round((float) $detail->late_hrs, 2),
                'late_amount'   => $late,
                'ut_hrs'        => round((float) $detail->ut_hrs, 2),
                'ut_amount'     => $ut,
                'absent_days'   => round((float) $detail->absent_days, 2),
                'absent_amount' => $absent,

                // Leaves (dynamic per type)
                'leaves'  => (object) $leaves,

                // Per-category earnings (hrs + amt)
                'ot'      => (object) self::pickCategories($cats['ot'] ?? [], self::OT_COLS),
                'night'   => (object) self::pickCategories($cats['night'] ?? [], self::NIGHT_COLS),
                'holiday' => (object) self::pickCategories($cats['holiday'] ?? [], self::HOLIDAY_COLS),

                // Static other earnings
                'service_charge' => 0.00,
                'retro'          => $retro,

                'gross_pay' => $gross_pay,

                // Statutory
                'sss'                  => $sss,
                'sss_wisp'             => $sss_wisp,
                'hdmf'                 => $hdmf,
                'phic'                 => $phic,
                'withholding_tax'      => $regular_wtax,
                'retro_withholding_tax'=> $retro_tax,

                // Loans
                'hdmf_loan' => $hdmf_loan,
                'sss_loan'  => $sss_loan,

                'total_deductions' => $total_deductions,
                'net_pay'          => $net_pay,
            ];

            // Merge dynamic special item amounts into the row
            foreach ($specialItemAmts as $ttKey => $amt) {
                $row[$ttKey] = $amt;
            }

            $rows[] = $row;
        }

        // Build ordered special_item_types manifest: earnings first, then deductions
        $specialItemTypesList = array_values(array_filter($allSpecialItemTypes, fn($t) => $t['kind'] === 'earning'));
        $specialItemTypesList = array_merge(
            $specialItemTypesList,
            array_values(array_filter($allSpecialItemTypes, fn($t) => $t['kind'] === 'deduction'))
        );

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

        // Aggregate totals over the full filtered set (for metric cards / footer)
        $sum = fn($k) => round(array_sum(array_map(fn($r) => $r[$k], $filtered)), 2);
        $totals = [
            'headcount' => count($filtered),
            'basic_pay' => $sum('worked_amount'),
            'gross_pay' => $sum('gross_pay'),
            'total_deductions' => $sum('total_deductions'),
            'net_pay' => $sum('net_pay'),
            'sss' => $sum('sss'),
            'sss_wisp' => $sum('sss_wisp'),
            'hdmf' => $sum('hdmf'),
            'phic' => $sum('phic'),
            'withholding_tax' => $sum('withholding_tax'),
            'retro_withholding_tax' => $sum('retro_withholding_tax'),
            'hdmf_loan' => $sum('hdmf_loan'),
            'sss_loan' => $sum('sss_loan'),
        ];

        // Pagination
        $total = count($filtered);
        $perPage = (int) ($params['per_page'] ?? 20);
        if ($perPage < 1) {
            $perPage = 20;
        }
        $page = max(1, (int) ($params['page'] ?? 1));
        $pageRows = array_slice($filtered, ($page - 1) * $perPage, $perPage);

        return [
            'period'             => $cutoff_period,
            'run'                => [
                'id'     => $run->id,
                'cycle'  => $run->cycle,
                'status' => $run->status == 1 ? 'final' : 'draft',
            ],
            'employees'          => $pageRows,
            'leave_types'        => $leaveTypes,
            // Dynamic columns: one entry per distinct transaction type found in special_items.
            // Earnings (kind='earning') render in Other Earnings section; deductions after Gross.
            'special_item_types' => $specialItemTypesList,
            'departments'        => $departments,
            'employee_types'     => $employeeTypes,
            'paygroups'          => $paygroups,
            'totals'             => $totals,
            'total'              => $total,
            'per_page'           => $perPage,
            'page'               => $page,
            'count'              => count($pageRows),
        ];
    }

    /**
     * Normalize a stored category map to the fixed column set, defaulting
     * missing categories to zero hours/amount.
     */
    private static function pickCategories(array $stored, array $cols)
    {
        $out = [];
        foreach ($cols as $col) {
            $entry = $stored[$col] ?? null;
            $out[$col] = [
                'hrs' => isset($entry['hrs']) ? round((float) $entry['hrs'], 2) : 0.00,
                'amt' => isset($entry['amt']) ? round((float) $entry['amt'], 2) : 0.00,
            ];
        }
        return $out;
    }

    private static function isUnpaidLeave($alias, $label)
    {
        $unpaidAliases = ['LWOP', 'AWOL', 'WOP'];
        if (in_array(strtoupper((string) $alias), $unpaidAliases, true)) {
            return true;
        }
        return str_contains(strtolower((string) $label), 'without pay');
    }

    private static function emptyResult($params)
    {
        return array_merge([
            'period' => [
                'id' => 0,
                'period_start' => $params['from'] ?? '',
                'period_end' => $params['to'] ?? '',
                'pay_process_status' => 0,
            ],
        ], self::emptyPayload());
    }

    private static function emptyPayload()
    {
        $allDbPaygroups = DB::table('paygroup')->pluck('group')->filter()->unique()->values()->all();
        sort($allDbPaygroups);
        return [
            'run' => null,
            'employees' => [],
            'leave_types' => [],
            'departments' => [],
            'employee_types' => [],
            'paygroups' => $allDbPaygroups,
            'totals' => ['headcount' => 0, 'gross' => 0.00, 'deductions' => 0.00, 'net' => 0.00],
            'total' => 0,
            'per_page' => (int) 20,
            'page' => 1,
            'count' => 0,
        ];
    }
}
