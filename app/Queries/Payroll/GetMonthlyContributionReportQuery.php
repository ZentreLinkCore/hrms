<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;
use Exception;

class GetMonthlyContributionReportQuery extends Query
{
    /**
     * Execute the Monthly Contribution Report query.
     *
     * Retrieves historical statutory contribution amounts (SSS, PhilHealth, Pag-IBIG) directly
     * from persisted payroll_run_detail rows. Never recalculates — follows the Non-Recomputation
     * Directive: amounts returned must always reconcile with the finalized payroll ledger.
     *
     * Parameters:
     *   agency        (string)  sss|philhealth|pagibig|all  (default: all)
     *   period_id     (int)     Specific payroll_period.id for single-cutoff mode
     *   year          (int)     Calendar year (e.g. 2026)
     *   month         (int)     Calendar month 1–12
     *   department    (string)  Filter by unit/department name
     *   search        (string)  Debounced search — matches empid or fullname
     *   include_draft (int)     1 = include draft runs in screen preview (with warning)
     *   per_page      (int)     default 15
     *   page          (int)     default 1
     *
     * @param  array  $params
     * @return array
     */
    public static function execute($params = [])
    {
        $agency      = $params['agency']      ?? 'all';
        $periodId    = !empty($params['period_id']) ? (int) $params['period_id'] : null;
        $year        = !empty($params['year'])   ? (int) $params['year']   : (int) now()->year;
        $month       = !empty($params['month'])  ? (int) $params['month']  : (int) now()->month;
        $department  = trim((string) ($params['department']  ?? ''));
        $search      = strtolower(trim((string) ($params['search']   ?? '')));
        $includeDraft = (int) ($params['include_draft'] ?? 0);
        $perPage     = max(1, (int) ($params['per_page'] ?? 15));
        $page        = max(1, (int) ($params['page']     ?? 1));

        // ── 1. Resolve pay period IDs to include ──────────────────────────────
        $periodIds = self::resolvePeriodIds($periodId, $year, $month);
        if (empty($periodIds)) {
            return self::emptyResult($agency, $year, $month);
        }

        // ── 2. Fetch finalized payroll run IDs for those periods ───────────────
        $runQuery = PayrollRun::whereIn('idpayperiod', $periodIds)
            ->where('cycle', '!=', '13th')   // 13th month is not included in monthly statutory
            ->where('cycle', '!=', 'year_end');

        if (!$includeDraft) {
            $runQuery->where('status', 1); // finalized only
        }

        $runIds = $runQuery->pluck('id')->toArray();
        if (empty($runIds)) {
            return self::emptyResult($agency, $year, $month);
        }

        // ── 3. Pull payroll_run_detail rows joined with employee view ──────────
        $rows = DB::table('payroll_run_detail as d')
            ->join('payroll_run as r', 'r.id', '=', 'd.idpayrun')
            ->leftJoin('vw_accounts_details as e', 'e.id', '=', 'd.idacct')
            ->whereIn('d.idpayrun', $runIds)
            ->select([
                'd.idacct',
                'e.empid',
                'e.fullname',
                'e.unit',
                'e.position',
                'e.sss_no',
                'e.philhealth_no',
                'e.hdmf_no',                // real alias in vw_accounts_details
                'e.status as emp_status',
                'r.cycle',
                'r.status as run_status',

                // Stored EE amounts (do NOT recompute)
                'd.gross_pay',
                'd.sss',                    // SSS EE Regular
                'd.sss_wisp',               // SSS WISP EE
                'd.philhealth',             // PhilHealth EE
                'd.pagibig',                // Pag-IBIG EE

                // breakdown_json for ER/EC shares
                'd.breakdown_json',
            ])
            ->get();

        // ── 4. Aggregate per employee (monthly mode combines multiple cutoffs) ──
        $byEmployee = [];
        foreach ($rows as $row) {
            $idacct = (int) $row->idacct;

            // Parse breakdown_json for ER/EC shares (safe fallback for legacy runs)
            $breakdown  = !empty($row->breakdown_json)
                ? (is_array($row->breakdown_json) ? $row->breakdown_json : json_decode($row->breakdown_json, true))
                : [];
            $deductions = $breakdown['deductions'] ?? [];

            $sssEe     = (float) ($row->sss       ?? 0);
            $sssWispEe = (float) ($row->sss_wisp  ?? 0);
            $phicEe    = (float) ($row->philhealth ?? 0);
            $hdmfEe    = (float) ($row->pagibig    ?? 0);
            $gross     = (float) ($row->gross_pay  ?? 0);

            // ER/EC/MSC from breakdown_json; fallback to statutory defaults for legacy runs
            $sssEr     = isset($deductions['sss_er'])      ? (float) $deductions['sss_er']      : self::sssFallbackEr($sssEe);
            $sssEc     = isset($deductions['sss_ec'])       ? (float) $deductions['sss_ec']      : ($sssEe > 0 ? 30.00 : 0.00);
            $sssWispEr = isset($deductions['sss_wisp_er'])  ? (float) $deductions['sss_wisp_er'] : $sssWispEe;
            $phicEr    = isset($deductions['philhealth_er']) ? (float) $deductions['philhealth_er'] : $phicEe;
            $hdmfEr    = isset($deductions['pagibig_er'])   ? (float) $deductions['pagibig_er']  : min($hdmfEe, 200.00);
            $sssMsc    = isset($deductions['sss_msc']) && (float) $deductions['sss_msc'] > 0
                ? (float) $deductions['sss_msc']
                : self::sssFallbackMsc($sssEe, $sssWispEe, $gross);

            // Accumulate (SUM across cutoffs for monthly mode)
            if (!isset($byEmployee[$idacct])) {
                $byEmployee[$idacct] = [
                    'idacct'       => $idacct,
                    'empid'        => $row->empid       ?? '',
                    'fullname'     => $row->fullname     ?? 'Unknown',
                    'unit'         => $row->unit         ?? '',
                    'position'     => $row->position     ?? '',
                    'gov_ids'      => [
                        'sss_no'       => $row->sss_no       ?? null,
                        'philhealth_no'=> $row->philhealth_no ?? null,
                        'pagibig_no'   => $row->hdmf_no      ?? null, // mapped: hdmf_no → pagibig_no
                    ],
                    'emp_status'   => $row->emp_status ?? 1,
                    'run_cycles'   => [],
                    'is_draft'     => false,

                    // Contributable gross (sum)
                    'contributable_gross' => 0.00,

                    // SSS
                    'sss_msc'      => 0.00,
                    'sss_ee'       => 0.00,
                    'sss_er'       => 0.00,
                    'sss_ec'       => 0.00,
                    'sss_wisp_ee'  => 0.00,
                    'sss_wisp_er'  => 0.00,

                    // PhilHealth
                    'phic_msc'     => 0.00,
                    'phic_ee'      => 0.00,
                    'phic_er'      => 0.00,

                    // Pag-IBIG / HDMF
                    'hdmf_msc'     => 0.00,
                    'hdmf_ee'      => 0.00,
                    'hdmf_er'      => 0.00,
                ];
            }

            // Accumulate
            $e = &$byEmployee[$idacct];
            $e['contributable_gross'] += $gross;
            $e['sss_msc']   = max($e['sss_msc'], $sssMsc);
            $e['phic_msc']  += $gross;
            $e['hdmf_msc']  += $gross;

            $e['sss_ee']      += $sssEe;
            $e['sss_er']      += $sssEr;
            $e['sss_ec']      += $sssEc;
            $e['sss_wisp_ee'] += $sssWispEe;
            $e['sss_wisp_er'] += $sssWispEr;

            $e['phic_ee'] += $phicEe;
            $e['phic_er'] += $phicEr;

            $e['hdmf_ee'] += $hdmfEe;
            $e['hdmf_er'] += $hdmfEr;

            if ((int) $row->run_status !== 1) {
                $e['is_draft'] = true;
            }
            if (!in_array($row->cycle, $e['run_cycles'])) {
                $e['run_cycles'][] = $row->cycle;
            }
        }

        // ── 5. Apply search & department filters ──────────────────────────────
        $departments = array_values(array_unique(array_filter(
            array_map(fn($e) => $e['unit'], $byEmployee)
        )));
        sort($departments);

        if ($search !== '') {
            $byEmployee = array_filter($byEmployee, fn($e) =>
                str_contains(strtolower((string) $e['fullname']), $search) ||
                str_contains(strtolower((string) $e['empid']), $search)
            );
        }
        if ($department !== '') {
            $byEmployee = array_filter($byEmployee, fn($e) => $e['unit'] === $department);
        }

        $byEmployee = array_values($byEmployee);

        // ── 6. Build formatted employee rows & compute summary totals ──────────
        $summaryTotals = [
            'total_headcount'         => 0,
            'total_contributable_gross' => 0.00,
            'total_ee_share'          => 0.00,
            'total_er_share'          => 0.00,
            'total_ec_share'          => 0.00,
            'total_wisp_ee'           => 0.00,
            'total_wisp_er'           => 0.00,
            'grand_total_remittance'  => 0.00,
        ];

        $agencyTotals = [
            'sss'      => ['msc' => 0.00, 'ee' => 0.00, 'er' => 0.00, 'ec' => 0.00, 'wisp_ee' => 0.00, 'wisp_er' => 0.00, 'wisp' => 0.00, 'total_ee' => 0.00, 'total_er' => 0.00, 'total' => 0.00],
            'philhealth' => ['msc' => 0.00, 'ee' => 0.00, 'er' => 0.00, 'total' => 0.00],
            'pagibig'  => ['msc' => 0.00, 'ee' => 0.00, 'er' => 0.00, 'total' => 0.00],
        ];

        $formatted = [];
        foreach ($byEmployee as $e) {
            $sssMsc    = round($e['sss_msc'],    2);
            $sssEe     = round($e['sss_ee'],     2);
            $sssEr     = round($e['sss_er'],     2);
            $sssEc     = round($e['sss_ec'],     2);
            $sssWispEe = round($e['sss_wisp_ee'],2);
            $sssWispEr = round($e['sss_wisp_er'],2);
            $sssTotal  = round($sssEe + $sssEr + $sssEc + $sssWispEe + $sssWispEr, 2);

            $phicMsc  = round($e['phic_msc'],  2);
            $phicEe   = round($e['phic_ee'],   2);
            $phicEr   = round($e['phic_er'],   2);
            $phicTotal= round($phicEe + $phicEr, 2);

            $hdmfMsc  = round($e['hdmf_msc'],  2);
            $hdmfEe   = round($e['hdmf_ee'],   2);
            $hdmfEr   = round($e['hdmf_er'],   2);
            $hdmfTotal= round($hdmfEe + $hdmfEr, 2);

            $totalEeDeduction  = round($sssEe + $sssWispEe + $phicEe + $hdmfEe, 2);
            $totalErLiability  = round($sssEr + $sssEc + $sssWispEr + $phicEr + $hdmfEr, 2);
            $totalRemittance   = round($totalEeDeduction + $totalErLiability, 2);

            $hasGovIdWarning = empty($e['gov_ids']['sss_no'])
                            || empty($e['gov_ids']['philhealth_no'])
                            || empty($e['gov_ids']['pagibig_no']);

            $formatted[] = [
                'idacct'   => $e['idacct'],
                'empid'    => $e['empid'],
                'fullname' => $e['fullname'],
                'unit'     => $e['unit'],
                'position' => $e['position'],
                'gov_ids'  => $e['gov_ids'],
                'is_draft' => $e['is_draft'],
                'run_cycles' => $e['run_cycles'],
                'contributable_gross' => round($e['contributable_gross'], 2),
                'sss' => [
                    'msc'     => $sssMsc,
                    'ee'      => $sssEe,
                    'er'      => $sssEr,
                    'ec'      => $sssEc,
                    'wisp_ee' => $sssWispEe,
                    'wisp_er' => $sssWispEr,
                    'total'   => $sssTotal,
                ],
                'philhealth' => [
                    'msc'   => $phicMsc,
                    'ee'    => $phicEe,
                    'er'    => $phicEr,
                    'total' => $phicTotal,
                ],
                'pagibig' => [
                    'msc'   => $hdmfMsc,
                    'ee'    => $hdmfEe,
                    'er'    => $hdmfEr,
                    'total' => $hdmfTotal,
                ],
                'total_employee_deduction' => $totalEeDeduction,
                'total_employer_liability' => $totalErLiability,
                'total_remittance'         => $totalRemittance,
                'missing_id_warning'       => $hasGovIdWarning,
            ];

            // Accumulate summary
            $summaryTotals['total_headcount']++;
            $summaryTotals['total_contributable_gross'] += round($e['contributable_gross'], 2);
            $summaryTotals['total_ee_share']   += $sssEe + $sssWispEe + $phicEe + $hdmfEe;
            $summaryTotals['total_er_share']   += $sssEr + $sssWispEr + $phicEr + $hdmfEr;
            $summaryTotals['total_ec_share']   += $sssEc;
            $summaryTotals['total_wisp_ee']    += $sssWispEe;
            $summaryTotals['total_wisp_er']    += $sssWispEr;
            $summaryTotals['grand_total_remittance'] += $totalRemittance;

            $agencyTotals['sss']['msc']      += $sssMsc;
            $agencyTotals['sss']['ee']       += $sssEe;
            $agencyTotals['sss']['er']       += $sssEr;
            $agencyTotals['sss']['ec']       += $sssEc;
            $agencyTotals['sss']['wisp_ee']  += $sssWispEe;
            $agencyTotals['sss']['wisp_er']  += $sssWispEr;
            $agencyTotals['sss']['wisp']     += $sssWispEe + $sssWispEr;
            $agencyTotals['sss']['total_ee'] += $sssEe + $sssWispEe;
            $agencyTotals['sss']['total_er'] += $sssEr + $sssWispEr + $sssEc;
            $agencyTotals['sss']['total']    += $sssTotal;

            $agencyTotals['philhealth']['msc']   += $phicMsc;
            $agencyTotals['philhealth']['ee']    += $phicEe;
            $agencyTotals['philhealth']['er']    += $phicEr;
            $agencyTotals['philhealth']['total'] += $phicTotal;

            $agencyTotals['pagibig']['msc']   += $hdmfMsc;
            $agencyTotals['pagibig']['ee']    += $hdmfEe;
            $agencyTotals['pagibig']['er']    += $hdmfEr;
            $agencyTotals['pagibig']['total'] += $hdmfTotal;
        }

        // Round summary totals
        foreach ($summaryTotals as $k => $v) {
            if (is_float($v)) {
                $summaryTotals[$k] = round($v, 2);
            }
        }
        foreach ($agencyTotals as $ag => $fields) {
            foreach ($fields as $f => $v) {
                $agencyTotals[$ag][$f] = round($v, 2);
            }
        }

        $summaryTotals['agency']      = $agency;
        $summaryTotals['period_mode'] = $periodId ? 'single' : 'monthly';
        $summaryTotals['year']        = $year;
        $summaryTotals['month']       = $month;

        // ── 7. Paginate ───────────────────────────────────────────────────────
        $total   = count($formatted);
        $offset  = ($page - 1) * $perPage;
        $pageRows = array_slice($formatted, $offset, $perPage);

        return [
            'summary'           => $summaryTotals,
            'agency_breakdowns' => $agencyTotals,
            'employees'         => $pageRows,
            'departments'       => $departments,
            'total'             => $total,
            'per_page'          => $perPage,
            'page'              => $page,
            'has_draft'         => $includeDraft ? true : false,
        ];
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    /**
     * Resolve the payroll_period IDs to query.
     * Single-cutoff mode: return [$periodId].
     * Monthly mode: return all period IDs whose period_end falls within the given month.
     */
    private static function resolvePeriodIds(?int $periodId, int $year, int $month): array
    {
        if ($periodId) {
            return [$periodId];
        }

        $from = sprintf('%04d-%02d-01', $year, $month);
        $to   = date('Y-m-t', strtotime($from)); // last day of month

        return PayPeriod::where('period_end', '>=', $from)
            ->where('period_end', '<=', $to)
            ->pluck('id')
            ->toArray();
    }

    /**
     * Legacy fallback for SSS ER when breakdown_json is absent.
     * Approximate: ER ≈ EE * (9.5 / 4.5) — statutory ratio pre-2024 runs.
     * Actual amounts from processed payroll always take precedence.
     */
    private static function sssFallbackEr(float $sssEe): float
    {
        if ($sssEe <= 0) {
            return 0.00;
        }
        return round($sssEe * (9.5 / 4.5), 2);
    }

    /**
     * Fallback for SSS MSC when breakdown_json does not specify sss_msc.
     */
    private static function sssFallbackMsc(float $sssEe, float $sssWispEe, float $gross): float
    {
        if ($sssWispEe > 0) {
            return round(20000.00 + ($sssWispEe / 0.045), 2);
        }
        if ($sssEe > 0) {
            return round(min(20000.00, $sssEe / 0.045), 2);
        }
        return round($gross * 2, 2);
    }

    /**
     * Return an empty, well-shaped result set.
     */
    private static function emptyResult(string $agency, int $year, int $month): array
    {
        return [
            'summary' => [
                'agency'                  => $agency,
                'period_mode'             => 'monthly',
                'year'                    => $year,
                'month'                   => $month,
                'total_headcount'         => 0,
                'total_contributable_gross' => 0.00,
                'total_ee_share'          => 0.00,
                'total_er_share'          => 0.00,
                'total_ec_share'          => 0.00,
                'total_wisp_ee'           => 0.00,
                'total_wisp_er'           => 0.00,
                'grand_total_remittance'  => 0.00,
            ],
            'agency_breakdowns' => [
                'sss'        => ['ee' => 0.00, 'er' => 0.00, 'ec' => 0.00, 'wisp' => 0.00, 'total' => 0.00],
                'philhealth' => ['ee' => 0.00, 'er' => 0.00, 'total' => 0.00],
                'pagibig'    => ['ee' => 0.00, 'er' => 0.00, 'total' => 0.00],
            ],
            'employees'         => [],
            'departments'       => [],
            'total'             => 0,
            'per_page'          => 15,
            'page'              => 1,
            'has_draft'         => false,
        ];
    }
}
