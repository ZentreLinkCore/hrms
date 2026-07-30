<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollRun;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

/**
 * GetLoanRemittanceQuery
 *
 * Consolidates all employee loan repayment deductions from processed payroll runs
 * and produces a structured remittance report for government and company loan categories.
 *
 * NON-RECOMPUTATION DIRECTIVE:
 *   Reads actual deduction amounts from payroll_loan_schedule.due_amount
 *   where paid=1 (processed). Never recalculates amortization or re-evaluates balances.
 *   The report must always reconcile 100% with the finalized payroll ledger.
 *
 * Parameters:
 *   category       (string)  all|government|company|third_party (default: all)
 *   loantype_id    (int)     Filter by specific loantype.id
 *   period_id      (int)     Specific pay_period.id (single-cutoff mode)
 *   year           (int)     Calendar year (default: current year)
 *   month          (int)     Calendar month 1–12 (default: current month)
 *   department     (string)  Filter by unit/department name
 *   search         (string)  Search by empid, fullname, or reference_no
 *   include_draft  (int)     1 = include draft runs in preview (with warning)
 *   per_page       (int)     Items per page (default: 15)
 *   page           (int)     Current page (default: 1)
 *
 * @param  array  $params
 * @return array
 */
class GetLoanRemittanceQuery extends Query
{
    public static function execute($params = [])
    {
        $category     = $params['category']    ?? 'all';
        $loantypeId   = !empty($params['loantype_id']) ? (int) $params['loantype_id'] : null;
        $periodId     = !empty($params['period_id'])   ? (int) $params['period_id']   : null;
        $year         = !empty($params['year'])        ? (int) $params['year']        : (int) now()->year;
        $month        = !empty($params['month'])       ? (int) $params['month']       : (int) now()->month;
        $department   = trim((string) ($params['department']   ?? ''));
        $search       = strtolower(trim((string) ($params['search']     ?? '')));
        $includeDraft = (int) ($params['include_draft'] ?? 0);
        $perPage      = max(1, (int) ($params['per_page'] ?? 15));
        $page         = max(1, (int) ($params['page']     ?? 1));

        // ── 1. Resolve pay period IDs to include ──────────────────────────────
        $periodIds = self::resolvePeriodIds($periodId, $year, $month);
        if (empty($periodIds)) {
            return self::emptyResult($category, $year, $month, $perPage);
        }

        // ── 2. Fetch finalized payroll run IDs for those periods ──────────────
        $runQuery = PayrollRun::whereIn('idpayperiod', $periodIds);
        if (!$includeDraft) {
            $runQuery->where('status', 1); // finalized only
        }
        $runIds = $runQuery->pluck('id')->toArray();

        if (empty($runIds)) {
            return self::emptyResult($category, $year, $month, $perPage);
        }

        // ── 3. Build base query from payroll_loan_schedule (processed schedules) ──
        // Non-recomputation: read actual due_amount from paid schedules.
        // Join payroll_loan → loantype → employee view.
        $query = DB::table('payroll_loan_schedule as s')
            ->join('payroll_loan as pl',          'pl.id',         '=', 's.idloan')
            ->join('loantype as lt',              'lt.id',         '=', 'pl.idloantype')
            ->leftJoin('vw_accounts_details as e','e.id',          '=', 'pl.idacct')
            ->leftJoin('payroll_run as r',        'r.idpayperiod', '=', 's.idpayperiod')
            ->whereIn('s.idpayperiod', $periodIds)
            ->where('s.paid', 1)
            ->whereIn('r.id', $runIds)
            ->select([
                's.id            as schedule_id',
                's.idloan',
                's.seq',
                's.due_amount    as deduction_amount',

                'pl.idacct',
                'pl.reference_no',
                'pl.principal',
                'pl.term_count',
                'pl.balance      as outstanding_balance',
                'pl.status       as loan_status',

                'lt.id           as loantype_id',
                'lt.code         as loan_code',
                'lt.desc         as loan_desc',
                'lt.type         as loan_category_type',

                'e.empid',
                'e.fullname',
                'e.unit',
                'e.position',
                'e.sss_no',
                'e.hdmf_no',

                'r.status        as run_status',
            ])
            ->orderBy('e.fullname')
            ->orderBy('lt.code');

        // ── 4. Category filter (1=Government, 2=Company, 3=Third-Party) ───────
        if ($category === 'government') {
            $query->where('lt.type', 1);
        } elseif ($category === 'company') {
            $query->where('lt.type', 2);
        } elseif ($category === 'third_party') {
            $query->where('lt.type', 3);
        }

        // ── 5. Specific loan type filter ───────────────────────────────────────
        if ($loantypeId) {
            $query->where('lt.id', $loantypeId);
        }

        // ── 6. Search (employee ID, name, or loan reference number) ────────────
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw('LOWER(e.empid)'),        'like', "%{$search}%")
                  ->orWhere(DB::raw('LOWER(e.fullname)'),   'like', "%{$search}%")
                  ->orWhere(DB::raw('LOWER(pl.reference_no)'), 'like', "%{$search}%");
            });
        }

        // ── 7. Department filter ───────────────────────────────────────────────
        if ($department !== '') {
            $query->where('e.unit', $department);
        }

        // ── 8. Fetch all rows (for summary calculation + departments list) ─────
        $allRows     = $query->get();
        $departments = $allRows->pluck('unit')->filter()->unique()->sort()->values()->toArray();

        // ── 9. Build loan_types list (distinct active types found in result set) ─
        $loanTypesRaw = $allRows->unique('loantype_id')->map(fn($r) => [
            'id'   => (int) $r->loantype_id,
            'code' => $r->loan_code,
            'desc' => $r->loan_desc,
            'type' => (int) $r->loan_category_type,
        ])->values()->toArray();

        // ── 10. Build summary ─────────────────────────────────────────────────
        $summary = self::buildSummary($allRows, $category, $year, $month);

        // ── 11. Manual pagination ─────────────────────────────────────────────
        $total      = $allRows->count();
        $offset     = ($page - 1) * $perPage;
        $paginatedRows = $allRows->slice($offset, $perPage)->values();

        // ── 12. Format rows to spec-compliant shape ────────────────────────────
        $loans = $paginatedRows->map(fn($r) => self::formatLoanRow($r))->values()->toArray();

        return [
            'summary'     => $summary,
            'loans'       => $loans,
            'loan_types'  => $loanTypesRaw,
            'departments' => $departments,
            'total'       => $total,
            'per_page'    => $perPage,
            'page'        => $page,
        ];
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    /**
     * Resolve pay period IDs from a single period_id or year+month calendar.
     */
    private static function resolvePeriodIds(?int $periodId, int $year, int $month): array
    {
        if ($periodId) {
            return [$periodId];
        }

        // Monthly consolidation: collect all pay periods that end within the calendar month
        return PayPeriod::whereYear('period_end', $year)
            ->whereMonth('period_end', $month)
            ->pluck('id')
            ->toArray();
    }

    /**
     * Build the summary block from all matching rows.
     */
    private static function buildSummary($rows, string $category, int $year, int $month): array
    {
        $byCategory = ['government' => 0.00, 'company' => 0.00, 'third_party' => 0.00];
        $byLoanType = [];
        $headcount  = collect($rows->pluck('idacct')->unique())->count();

        foreach ($rows as $r) {
            $amount = (float) $r->deduction_amount;
            $catKey = match ((int) $r->loan_category_type) {
                1 => 'government',
                2 => 'company',
                3 => 'third_party',
                default => 'government',
            };

            $byCategory[$catKey] += $amount;

            $ltId = (int) $r->loantype_id;
            if (!isset($byLoanType[$ltId])) {
                $byLoanType[$ltId] = [
                    'loantype_id' => $ltId,
                    'code'        => $r->loan_code,
                    'desc'        => $r->loan_desc,
                    'type'        => (int) $r->loan_category_type,
                    'count'       => 0,
                    'amount'      => 0.00,
                ];
            }
            $byLoanType[$ltId]['count']++;
            $byLoanType[$ltId]['amount'] = round($byLoanType[$ltId]['amount'] + $amount, 2);
        }

        $totalDeductions = round(array_sum(array_column($byLoanType, 'amount')), 2);

        return [
            'period_mode'      => 'monthly',
            'year'             => $year,
            'month'            => $month,
            'category'         => $category,
            'total_headcount'  => $headcount,
            'total_deductions' => $totalDeductions,
            'by_category'      => [
                'government'  => round($byCategory['government'],   2),
                'company'     => round($byCategory['company'],      2),
                'third_party' => round($byCategory['third_party'],  2),
            ],
            'by_loan_type'     => array_values($byLoanType),
        ];
    }

    /**
     * Format a single DB row to the spec-defined loan row shape.
     */
    private static function formatLoanRow(object $r): array
    {
        $categoryLabel = match ((int) $r->loan_category_type) {
            1 => 'Government',
            2 => 'Company',
            3 => 'Third-Party',
            default => 'Other',
        };

        // Remittance row status: since query strictly selects paid schedules (paid=1),
        // status is 'Paid' (or 'Fully Paid' if outstanding balance reaches 0 or master loan_status is 2).
        $statusLabel = ((float) $r->outstanding_balance <= 0 || (int) $r->loan_status === 2)
            ? 'Fully Paid'
            : 'Paid';

        $missingRefWarning = empty($r->reference_no)
            || (str_starts_with($r->loan_code, 'SSS')  && empty($r->sss_no))
            || (str_starts_with($r->loan_code, 'HDMF') && empty($r->hdmf_no));

        return [
            'idloan'              => (int)    $r->idloan,
            'idacct'              => (int)    $r->idacct,
            'empid'               => $r->empid         ?? '',
            'fullname'            => $r->fullname       ?? '',
            'unit'                => $r->unit           ?? '',
            'position'            => $r->position       ?? '',
            'gov_ids'             => [
                'sss_no'    => $r->sss_no    ?? null,
                'pagibig_no'=> $r->hdmf_no   ?? null, // vw_accounts_details alias: hdmf_no → pagibig_no
            ],
            'loan_type'           => [
                'id'       => (int) $r->loantype_id,
                'code'     => $r->loan_code,
                'desc'     => $r->loan_desc,
                'category' => $categoryLabel,
            ],
            'reference_no'        => $r->reference_no       ?? '',
            'principal'           => round((float) $r->principal,           2),
            'term_count'          => (int) $r->term_count,
            'seq'                 => (int) $r->seq,
            'deduction_amount'    => round((float) $r->deduction_amount,    2),
            'outstanding_balance' => round((float) $r->outstanding_balance, 2),
            'status'              => $statusLabel,
            'missing_ref_warning' => $missingRefWarning,
        ];
    }

    /**
     * Return an empty, well-shaped result when no payroll runs are found.
     */
    private static function emptyResult(string $category, int $year, int $month, int $perPage): array
    {
        return [
            'summary'     => [
                'period_mode'      => 'monthly',
                'year'             => $year,
                'month'            => $month,
                'category'         => $category,
                'total_headcount'  => 0,
                'total_deductions' => 0.00,
                'by_category'      => ['government' => 0.00, 'company' => 0.00, 'third_party' => 0.00],
                'by_loan_type'     => [],
            ],
            'loans'       => [],
            'loan_types'  => [],
            'departments' => [],
            'total'       => 0,
            'per_page'    => $perPage,
            'page'        => 1,
        ];
    }
}
