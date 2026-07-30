<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Exception;

class GetBirMonthlyItwQuery extends Query
{
    /**
     * Execute the BIR Monthly ITW (Income Tax Withheld) Summary Report query.
     *
     * Consolidates monthly withholding tax deducted from employees across all finalized
     * payroll runs processed within a selected calendar month (1st cutoff, 2nd cutoff,
     * special payrolls, retro pay, and manual tax adjustments).
     *
     * Non-Recomputation Directive:
     * Reads withholding_tax directly from finalized payroll_run_detail records.
     *
     * Parameters:
     *   year           (int)     Calendar year (e.g. 2026)
     *   month          (int)     Calendar month 1–12 (e.g. 7 for July)
     *   company_id     (int)     Filter by company ID
     *   paygroup_id    (int)     Filter by pay group ID
     *   department_id  (int|str) Filter by department ID or name
     *   search         (string)  Debounced search for empid, fullname, or tin
     *   include_draft  (int)     1 = include draft runs in preview mode
     *   per_page       (int)     default 15
     *   page           (int)     default 1
     *
     * @param  array  $params
     * @return array
     */
    public static function execute($params = [])
    {
        $year         = !empty($params['year'])   ? (int) $params['year']   : (int) now()->year;
        $month        = !empty($params['month'])  ? (int) $params['month']  : (int) now()->month;
        $companyId    = !empty($params['company_id'])   ? (int) $params['company_id']   : null;
        $paygroupId   = !empty($params['paygroup_id'])  ? (int) $params['paygroup_id']  : null;
        $departmentId = !empty($params['department_id']) ? $params['department_id']      : null;
        $search       = strtolower(trim((string) ($params['search'] ?? '')));
        $includeDraft = (int) ($params['include_draft'] ?? 0);
        $perPage      = max(1, (int) ($params['per_page'] ?? 15));
        $page         = max(1, (int) ($params['page']     ?? 1));

        // Company Master details
        $companyRow  = Company::first();
        $companyName = $companyRow->companyname ?? $companyRow->employername ?? 'Company';
        $companyIdVal = (int) ($companyRow->id ?? 1);

        // ── 1. Resolve pay period IDs to include for the month ──────────────────
        $periodIds = self::resolvePeriodIds($year, $month);
        if (empty($periodIds)) {
            return self::emptyResult($year, $month, $perPage);
        }

        // ── 2. Fetch payroll run IDs for those periods ──────────────────────────
        $runQuery = PayrollRun::whereIn('idpayperiod', $periodIds)
            ->where('cycle', '!=', '13th')
            ->where('cycle', '!=', 'year_end');

        if (!$includeDraft) {
            $runQuery->where('status', 1); // Finalized runs only by default
        }

        $runs = $runQuery->select(['id', 'idpayperiod', 'cycle', 'status', 'created_at'])->get();
        if ($runs->isEmpty()) {
            return self::emptyResult($year, $month, $perPage);
        }

        $runIds = $runs->pluck('id')->toArray();

        // ── 3. Query payroll_run_detail joined with employee view ────────────────
        $query = DB::table('payroll_run_detail as d')
            ->join('payroll_run as r', 'r.id', '=', 'd.idpayrun')
            ->leftJoin('payroll_period as p', 'p.id', '=', 'r.idpayperiod')
            ->leftJoin('vw_accounts_details as e', 'e.id', '=', 'd.idacct')
            ->leftJoin('paygroup as pg', 'pg.id', '=', 'e.idpaygrp')
            ->whereIn('d.idpayrun', $runIds);

        if ($paygroupId) {
            $query->where('e.idpaygrp', $paygroupId);
        }

        $rows = $query->select([
            'd.idacct',
            'd.idpayrun',
            'e.empid',
            'e.fullname',
            'e.profile',
            'e.tin_no as tin',
            'e.unit',
            'e.position',
            'e.idpaygrp',
            'pg.group as paygroup_name',
            'r.cycle',
            'r.status as run_status',
            'p.period_start',
            'p.period_end',
            'p.period',
            'd.gross_pay',
            'd.withholding_tax',
            'd.adjustments',
            'd.breakdown_json',
        ])->get();

        if ($rows->isEmpty()) {
            return self::emptyResult($year, $month, $perPage);
        }

        // ── 4. Map cutoffs dynamically ─────────────────────────────────────────
        // Identify regular cutoffs sorted by period_start
        $regularRuns = $rows->where('cycle', 'regular')->sortBy('period_start');
        $uniquePeriodCodes = $regularRuns->pluck('period')->unique()->values()->toArray();
        $cutoff1Code = $uniquePeriodCodes[0] ?? null;
        $cutoff2Code = $uniquePeriodCodes[1] ?? null;

        $c1Run = $regularRuns->firstWhere('period', $cutoff1Code);
        $c2Run = $regularRuns->firstWhere('period', $cutoff2Code);

        $c1Label = '1st Cutoff';
        if ($c1Run && !empty($c1Run->period_start) && !empty($c1Run->period_end)) {
            $sDate = date('M d', strtotime($c1Run->period_start));
            $eDate = date('M d', strtotime($c1Run->period_end));
            $c1Label = "1st Cutoff ({$sDate} - {$eDate})";
        } else if ($cutoff1Code) {
            $c1Label = "1st Cutoff ({$cutoff1Code})";
        }

        $c2Label = '2nd Cutoff';
        if ($c2Run && !empty($c2Run->period_start) && !empty($c2Run->period_end)) {
            $sDate = date('M d', strtotime($c2Run->period_start));
            $eDate = date('M d', strtotime($c2Run->period_end));
            $c2Label = "2nd Cutoff ({$sDate} - {$eDate})";
        } else if ($cutoff2Code) {
            $c2Label = "2nd Cutoff ({$cutoff2Code})";
        }

        // Construct dynamic cutoff headers matching employee object property keys
        $cutoffHeaders = [
            [
                'key'   => 'tax_cutoff_1',
                'label' => $c1Label,
            ],
            [
                'key'   => 'tax_cutoff_2',
                'label' => $c2Label,
            ],
            [
                'key'   => 'tax_special_retro',
                'label' => 'Special / Retro Pay',
            ],
        ];

        // ── 5. Aggregate tax entries per employee ─────────────────────────────
        $byEmployee = [];

        foreach ($rows as $row) {
            $idacct = (int) $row->idacct;

            $grossPay       = (float) ($row->gross_pay ?? 0);
            $withholdingTax = (float) ($row->withholding_tax ?? 0);

            // Parse breakdown_json for adjustments/refunds if present
            $breakdown = !empty($row->breakdown_json)
                ? (is_array($row->breakdown_json) ? $row->breakdown_json : json_decode($row->breakdown_json, true))
                : [];

            $taxAdj    = (float) ($breakdown['tax_adjustment'] ?? 0);
            $taxRefund = (float) ($breakdown['tax_refund']     ?? 0);

            if (!isset($byEmployee[$idacct])) {
                $byEmployee[$idacct] = [
                    'idacct'               => $idacct,
                    'empid'                => $row->empid ?? '',
                    'fullname'             => $row->fullname ?? 'Unknown',
                    'profile'              => $row->profile ?? null,
                    'tin'                  => self::formatTin($row->tin ?? ''),
                    'unit'                 => $row->unit ?? 'Unassigned',
                    'position'             => $row->position ?? '',
                    'company_id'           => $companyIdVal,
                    'company_name'         => $companyName,
                    'paygroup_id'          => (int) ($row->idpaygrp ?? 0),
                    'paygroup_name'        => $row->paygroup_name ?? 'Regular',
                    'taxable_compensation' => 0.00,
                    'tax_cutoff_1'         => 0.00,
                    'tax_cutoff_2'         => 0.00,
                    'tax_special_retro'    => 0.00,
                    'tax_adjustments'      => 0.00,
                    'tax_refunds'          => 0.00,
                    'net_tax_withheld'     => 0.00,
                    'payroll_runs_count'   => 0,
                    'details'              => [],
                ];
            }

            $byEmployee[$idacct]['taxable_compensation'] += $grossPay;
            $byEmployee[$idacct]['net_tax_withheld']     += $withholdingTax;
            $byEmployee[$idacct]['tax_adjustments']      += $taxAdj;
            $byEmployee[$idacct]['tax_refunds']          += $taxRefund;
            $byEmployee[$idacct]['payroll_runs_count']  += 1;

            // Cutoff breakdown mapping
            $cutoffLabel = 'Payroll Run';
            if ($row->cycle === 'regular') {
                if ($row->period === $cutoff1Code) {
                    $byEmployee[$idacct]['tax_cutoff_1'] += $withholdingTax;
                    $cutoffLabel = '1st Cutoff';
                } else if ($row->period === $cutoff2Code) {
                    $byEmployee[$idacct]['tax_cutoff_2'] += $withholdingTax;
                    $cutoffLabel = '2nd Cutoff';
                } else {
                    $byEmployee[$idacct]['tax_special_retro'] += $withholdingTax;
                    $cutoffLabel = 'Regular Run';
                }
            } else {
                $byEmployee[$idacct]['tax_special_retro'] += $withholdingTax;
                $cutoffLabel = ucfirst($row->cycle ?? 'Special') . ' Run';
            }

            // Append transaction for detail modal (matching BirMonthlyItwEmployeeCutoffDetail)
            $byEmployee[$idacct]['details'][] = [
                'run_id'               => (int) $row->idpayrun,
                'period_code'          => $row->period ?? '',
                'period_start'         => $row->period_start ?? '',
                'period_end'           => $row->period_end ?? '',
                'pay_date'             => $row->period_end ?? $row->period_start ?? '',
                'cycle'                => strtolower($row->cycle ?? 'regular'),
                'cutoff_label'         => $cutoffLabel,
                'taxable_compensation' => round($grossPay, 2),
                'withholding_tax'      => round($withholdingTax, 2),
                'tax_adjustment'       => round($taxAdj, 2),
                'tax_refund'           => round($taxRefund, 2),
                'net_tax_withheld'     => round($withholdingTax + $taxAdj - abs($taxRefund), 2),
            ];
        }

        // ── 6. Filter by search & department ───────────────────────────────────
        $allEmployees = array_values($byEmployee);

        if (!empty($departmentId)) {
            $deptFilter = strtolower(trim((string) $departmentId));
            $allEmployees = array_values(array_filter($allEmployees, function ($item) use ($deptFilter) {
                return strtolower($item['unit']) === $deptFilter || (is_numeric($deptFilter) && $item['company_id'] == $deptFilter);
            }));
        }

        if (!empty($search)) {
            $allEmployees = array_values(array_filter($allEmployees, function ($item) use ($search) {
                return str_contains(strtolower($item['empid']), $search) ||
                       str_contains(strtolower($item['fullname']), $search) ||
                       str_contains(strtolower($item['tin']), $search) ||
                       str_contains(strtolower($item['unit']), $search);
            }));
        }

        // Round summary totals
        foreach ($allEmployees as &$emp) {
            $emp['taxable_compensation'] = round($emp['taxable_compensation'], 2);
            $emp['tax_cutoff_1']         = round($emp['tax_cutoff_1'], 2);
            $emp['tax_cutoff_2']         = round($emp['tax_cutoff_2'], 2);
            $emp['tax_special_retro']    = round($emp['tax_special_retro'], 2);
            $emp['tax_adjustments']      = round($emp['tax_adjustments'], 2);
            $emp['tax_refunds']          = round($emp['tax_refunds'], 2);
            $emp['net_tax_withheld']     = round($emp['net_tax_withheld'], 2);
        }
        unset($emp);

        // ── 7. Calculate Grand Summary Metrics ────────────────────────────────
        $reportingPeriodName = date('F Y', mktime(0, 0, 0, $month, 1, $year));
        $totalHeadcount = count($allEmployees);
        $withheldCount  = count(array_filter($allEmployees, fn($e) => $e['net_tax_withheld'] > 0));

        $totalTaxable   = round(array_sum(array_column($allEmployees, 'taxable_compensation')), 2);
        $totalGrossTax  = round(array_sum(array_column($allEmployees, 'net_tax_withheld')), 2);
        $totalTaxAdj    = round(array_sum(array_column($allEmployees, 'tax_adjustments')), 2);
        $totalTaxRef    = round(array_sum(array_column($allEmployees, 'tax_refunds')), 2);
        $totalNetTax    = round(array_sum(array_column($allEmployees, 'net_tax_withheld')), 2);

        $summary = [
            'reporting_period'           => $reportingPeriodName,
            'total_employees_withheld'   => $withheldCount,
            'total_taxable_compensation' => $totalTaxable,
            'total_gross_tax_withheld'   => $totalGrossTax,
            'total_tax_adjustments'      => $totalTaxAdj,
            'total_tax_refunds'          => $totalTaxRef,
            'total_net_tax_withheld'     => $totalNetTax,
        ];

        // ── 8. Collect metadata options (Companies, PayGroups, Departments) ────
        $companies = DB::table('company')->select(['id', DB::raw("COALESCE(companyname, employername, 'Company') as name")])->get();
        $paygroups = DB::table('paygroup')->select(['id', 'group as name'])->get();
        $departments = collect($allEmployees)->pluck('unit')->unique()->filter()->values()->map(function($deptName, $idx) {
            return ['id' => $idx + 1, 'name' => $deptName];
        })->toArray();

        // ── 9. Paginate Results ───────────────────────────────────────────────
        $total = count($allEmployees);
        $offset = ($page - 1) * $perPage;
        $paginatedData = array_slice($allEmployees, $offset, $perPage);
        $lastPage = max(1, (int) ceil($total / $perPage));

        return [
            'summary'        => $summary,
            'cutoff_headers' => $cutoffHeaders,
            'companies'      => $companies,
            'paygroups'      => $paygroups,
            'departments'    => $departments,
            'data'           => $paginatedData,
            'pagination'     => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => $lastPage,
            ],
        ];
    }

    /**
     * Resolve period IDs falling in the given calendar year and month.
     */
    private static function resolvePeriodIds(int $year, int $month): array
    {
        $from = sprintf('%04d-%02d-01', $year, $month);
        $to   = date('Y-m-t', strtotime($from));

        return PayPeriod::where('period_end', '>=', $from)
            ->where('period_end', '<=', $to)
            ->pluck('id')
            ->toArray();
    }

    /**
     * Format TIN to XXX-XXX-XXX-0000 format.
     */
    private static function formatTin(?string $tin): string
    {
        if (empty($tin)) {
            return '000-000-000-000';
        }
        $cleaned = preg_replace('/[^0-9]/', '', $tin);
        if (strlen($cleaned) >= 9) {
            return sprintf(
                '%s-%s-%s-%s',
                substr($cleaned, 0, 3),
                substr($cleaned, 3, 3),
                substr($cleaned, 6, 3),
                substr($cleaned, 9, 4) ?: '000'
            );
        }
        return $tin;
    }

    /**
     * Return an empty result structure.
     */
    private static function emptyResult(int $year, int $month, int $perPage): array
    {
        $reportingPeriodName = date('F Y', mktime(0, 0, 0, $month, 1, $year));
        return [
            'summary' => [
                'reporting_period'           => $reportingPeriodName,
                'total_employees_withheld'   => 0,
                'total_taxable_compensation' => 0.00,
                'total_gross_tax_withheld'   => 0.00,
                'total_tax_adjustments'      => 0.00,
                'total_tax_refunds'          => 0.00,
                'total_net_tax_withheld'     => 0.00,
            ],
            'cutoff_headers' => [
                ['key' => 'cutoff_1', 'label' => '1st Cutoff'],
                ['key' => 'cutoff_2', 'label' => '2nd Cutoff'],
                ['key' => 'special_retro', 'label' => 'Special / Retro Pay'],
            ],
            'companies'   => DB::table('company')->select(['id', DB::raw("COALESCE(companyname, employername, 'Company') as name")])->get(),
            'paygroups'   => DB::table('paygroup')->select(['id', 'group as name'])->get(),
            'departments' => [],
            'data'        => [],
            'pagination'  => [
                'total'        => 0,
                'per_page'     => $perPage,
                'current_page' => 1,
                'last_page'    => 1,
            ],
        ];
    }
}
