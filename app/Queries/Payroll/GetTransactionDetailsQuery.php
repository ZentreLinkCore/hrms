<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollRecurringEntry;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

/**
 * GetTransactionDetailsQuery
 *
 * Assembles payroll transaction detail prooflist records from two sources:
 *  1. `payroll_recurring_entry` joined with `transactiontype` and `transactionclass` — the canonical
 *     source for recurring allowances, earnings, deductions, and adjustments per employee.
 *  2. Falls back to `payroll_run_detail` breakdown_json for processed-cycle itemized transactions
 *     when recurring entries are absent.
 *
 * Returns: period info, KPI summary (totals by class), paginated transaction items, and total count.
 */
class GetTransactionDetailsQuery extends Query
{
    public static function execute($params = []): array
    {
        $periodId   = $params['idperiod'] ?? $params['period_id'] ?? null;
        $year       = !empty($params['year']) ? (int) $params['year'] : (int) date('Y');
        $search     = strtolower(trim((string) ($params['search'] ?? '')));
        $txClass    = trim((string) ($params['transaction_class'] ?? ''));
        $department = trim((string) ($params['department'] ?? ''));
        $perPage    = max(1, (int) ($params['per_page'] ?? 10));
        $page       = max(1, (int) ($params['page'] ?? 1));

        // 1. Resolve period info
        $period = self::resolvePeriodInfo($periodId, $year);

        // 2. Query payroll_recurring_entry joined with transactiontype, transactionclass, and vw_accounts_details
        $transactions = self::queryFromRecurringEntries(
            $period,
            $search,
            $txClass,
            $department,
            $periodId,
            $year
        );

        // 3. If no recurring entries found, fall back to payroll_run_detail breakdown_json items
        if ($transactions->isEmpty()) {
            $transactions = self::queryFromRunDetails($period, $search, $txClass, $department, $periodId, $year);
        }

        // 4. Format and paginate
        return self::formatResult($transactions, $period, $perPage, $page);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Private: Period Resolution
    // ──────────────────────────────────────────────────────────────────────────

    private static function resolvePeriodInfo($periodId, int $year): array
    {
        if (!empty($periodId) && strtoupper((string) $periodId) !== 'ALL') {
            $p = PayPeriod::find($periodId);
            if ($p) {
                return [
                    'id'                 => $p->id,
                    'period_start'       => $p->period_start,
                    'period_end'         => $p->period_end,
                    'paydate'            => $p->paydate ?? $p->period_end,
                    'pay_process_status' => (int) ($p->pay_process_status ?? 1),
                    'description'        => "{$p->period_start} to {$p->period_end}",
                ];
            }
        }

        return [
            'id'                 => '',
            'period_start'       => "{$year}-01-01",
            'period_end'         => "{$year}-12-31",
            'paydate'            => "{$year}-12-31",
            'pay_process_status' => 1,
            'description'        => "All Pay Periods ({$year})",
        ];
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Private: Tier 1 — payroll_recurring_entry + transactiontype + transactionclass
    // ──────────────────────────────────────────────────────────────────────────

    private static function queryFromRecurringEntries(
        array $period,
        string $search,
        string $txClass,
        string $department,
        $periodId,
        int $year
    ) {
        $query = DB::table('payroll_recurring_entry as re')
            ->join('transactiontype as tt', 'tt.id', '=', 're.idtranstype')
            ->join('transactionclass as tc', 'tc.id', '=', 'tt.idclass')
            ->join('vw_accounts_details as e', function ($join) {
                // idaccts is JSON-encoded array; use FIND_IN_SET on cast or cross-apply
                // For cross-DB compat, use JSON_CONTAINS if MySQL 5.7+
                $join->whereRaw('JSON_CONTAINS(re.idaccts, CAST(e.id AS JSON), \'$\')');
            })
            ->select([
                're.id',
                'e.id as idacct',
                'e.empid',
                'e.fullname',
                'e.unit as department',
                'e.position',
                'tc.desc as transaction_class',
                'tc.code as class_code',
                'tt.code as transaction_code',
                'tt.desc as transaction_name',
                'tt.istax as is_taxable_raw',
                're.amount',
                're.kind',
                're.frequency',
                're.remarks',
                're.active',
                're.start_period',
                're.end_period',
                're.created_at',
            ])
            ->where('re.active', 1);

        // Period filter: check if recurring entry covers the requested period
        if (!empty($periodId) && strtoupper((string) $periodId) !== 'ALL') {
            $query->where(function ($q) use ($periodId) {
                $q->whereNull('re.end_period')
                  ->orWhere('re.end_period', '>=', $periodId);
            })->where(function ($q) use ($periodId) {
                $q->whereNull('re.start_period')
                  ->orWhere('re.start_period', '<=', $periodId);
            });
        }

        // Search filter
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw('LOWER(e.empid)'), 'like', "%{$search}%")
                  ->orWhere(DB::raw('LOWER(e.fullname)'), 'like', "%{$search}%")
                  ->orWhere(DB::raw('LOWER(tt.code)'), 'like', "%{$search}%")
                  ->orWhere(DB::raw('LOWER(tt.desc)'), 'like', "%{$search}%");
            });
        }

        // Transaction class filter — match by class desc
        if (!empty($txClass)) {
            $query->where(DB::raw('LOWER(tc.desc)'), 'like', '%' . strtolower($txClass) . '%');
        }

        // Department filter
        if (!empty($department)) {
            $query->where('e.unit', $department);
        }

        return $query->orderBy('e.fullname')->get();
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Private: Tier 2 — payroll_run_detail (breakdown_json) for processed periods
    // ──────────────────────────────────────────────────────────────────────────

    private static function queryFromRunDetails(
        array $period,
        string $search,
        string $txClass,
        string $department,
        $periodId,
        int $year
    ) {
        // Find the payroll runs for this period / year
        $periodIds = [];
        if (!empty($periodId) && strtoupper((string) $periodId) !== 'ALL') {
            $periodIds = [$periodId];
        } else {
            $periodIds = PayPeriod::where(function ($q) use ($year) {
                $q->where('period_start', 'like', "{$year}%")
                  ->orWhere('period_end', 'like', "{$year}%");
            })->pluck('id')->toArray();
        }

        if (empty($periodIds)) {
            return collect();
        }

        $runIds = DB::table('payroll_run')
            ->whereIn('idpayperiod', $periodIds)
            ->pluck('id')
            ->toArray();

        if (empty($runIds)) {
            return collect();
        }

        $query = DB::table('payroll_run_detail as d')
            ->join('vw_accounts_details as e', 'e.id', '=', 'd.idacct')
            ->whereIn('d.idpayrun', $runIds)
            ->where(function ($q) {
                // Only pull rows that actually have non-statutory transaction amounts
                $q->where(DB::raw('COALESCE(d.adjustments, 0)'), '>', 0)
                  ->orWhere(DB::raw('COALESCE(d.retro, 0)'), '>', 0)
                  ->orWhere(DB::raw('COALESCE(d.other_deductions, 0)'), '>', 0);
            })
            ->select([
                'd.id',
                'd.idpayrun',
                'd.idpayperiod',
                'd.idacct',
                'e.empid',
                'e.fullname',
                'e.unit as department',
                'e.position',
                'd.adjustments',
                'd.retro',
                'd.other_deductions',
                'd.breakdown_json',
                'd.created_at',
                'd.updated_at',
            ]);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw('LOWER(e.empid)'), 'like', "%{$search}%")
                  ->orWhere(DB::raw('LOWER(e.fullname)'), 'like', "%{$search}%");
            });
        }

        if (!empty($department)) {
            $query->where('e.unit', $department);
        }

        return $query->orderBy('e.fullname')->get();
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Private: Format & paginate result
    // ──────────────────────────────────────────────────────────────────────────

    private static function formatResult($rawRows, array $period, int $perPage, int $page): array
    {
        $formatted = collect();

        foreach ($rawRows as $row) {
            // Tier 1 — from recurring_entry (has transaction_class column)
            if (isset($row->transaction_class)) {
                $classLabel = self::normalizeClassLabel((string) ($row->transaction_class ?? 'Allowance'));
                $isTaxable  = (int) ($row->is_taxable_raw ?? 0) === 1;
                $amount     = (float) ($row->amount ?? 0);
                $effectDate = $row->created_at
                    ? substr((string) $row->created_at, 0, 10)
                    : $period['period_end'];

                // Build a single breakdown row from the recurring entry itself
                $breakdown1 = [
                    [
                        'id'          => (int) $row->id,
                        'date'        => $effectDate,
                        'ref_no'      => 'RE-' . str_pad((int) $row->id, 5, '0', STR_PAD_LEFT),
                        'description' => 'Recurring payroll entry — ' . ($row->transaction_name ?? 'Transaction')
                                       . ' (' . ($row->frequency ?? 'semi-monthly') . ')',
                        'amount'      => $amount,
                        'entry_by'    => 'Payroll System',
                        'status'      => 'Posted',
                    ],
                ];

                $formatted->push([
                    'id'                => (int) $row->id,
                    'empid'             => $row->empid ?? 'N/A',
                    'fullname'          => $row->fullname ?? 'Unknown Employee',
                    'department'        => $row->department ?? 'General',
                    'position'          => $row->position ?? 'Staff',
                    'transaction_class' => $classLabel,
                    'transaction_code'  => $row->transaction_code ?? 'TXN',
                    'transaction_name'  => $row->transaction_name ?? 'Transaction',
                    'is_taxable'        => $isTaxable,
                    'amount'            => $amount,
                    'effective_date'    => $effectDate,
                    'remarks'           => $row->remarks ?? null,
                    'status'            => 'Processed',
                    'breakdown'         => $breakdown1,
                ]);
            } else {
                // Tier 2 — synthesize from payroll_run_detail breakdown_json
                $bj = [];
                if (!empty($row->breakdown_json)) {
                    $bj = is_array($row->breakdown_json)
                        ? $row->breakdown_json
                        : (json_decode($row->breakdown_json, true) ?? []);
                }

                $adjustments = (float) ($row->adjustments ?? 0);
                $retro       = (float) ($row->retro ?? 0);
                $otherDed    = (float) ($row->other_deductions ?? 0);
                $effectDate  = $row->created_at
                    ? substr((string) $row->created_at, 0, 10)
                    : $period['period_end'];
                $processedDate = $row->updated_at
                    ? substr((string) $row->updated_at, 0, 10)
                    : $effectDate;

                $baseId    = (int) $row->id;
                $runRef    = 'PRD-' . str_pad((int) ($row->idpayperiod ?? 0), 5, '0', STR_PAD_LEFT)
                           . '-RUN-' . str_pad((int) ($row->idpayrun ?? 0), 4, '0', STR_PAD_LEFT);

                // Extract adjustment sub-entries from breakdown_json if present
                $bjAdjItems = $bj['adjustments'] ?? [];
                $bjRetroItems = $bj['retro_entries'] ?? [];

                if ($adjustments > 0) {
                    // Build itemized breakdown — from breakdown_json.adjustments if available,
                    // otherwise synthesize a single audit row from payroll run info
                    if (!empty($bjAdjItems) && is_array($bjAdjItems)) {
                        $adjBreakdown = array_map(function ($item, $idx) use ($effectDate, $runRef) {
                            return [
                                'id'          => $idx + 1,
                                'date'        => $item['date'] ?? $effectDate,
                                'ref_no'      => $item['ref_no'] ?? $item['reference'] ?? ($runRef . '-A' . ($idx + 1)),
                                'description' => $item['description'] ?? $item['desc'] ?? 'Payroll adjustment entry',
                                'amount'      => (float) ($item['amount'] ?? 0),
                                'entry_by'    => $item['entry_by'] ?? $item['created_by'] ?? 'Payroll System',
                                'status'      => 'Posted',
                            ];
                        }, $bjAdjItems, array_keys($bjAdjItems));
                    } else {
                        $adjBreakdown = [
                            [
                                'id'          => $baseId,
                                'date'        => $processedDate,
                                'ref_no'      => $runRef . '-ADJ',
                                'description' => 'Payroll run adjustment entry — period '
                                               . ($period['period_start'] ?? '') . ' to ' . ($period['period_end'] ?? ''),
                                'amount'      => $adjustments,
                                'entry_by'    => 'Payroll System',
                                'status'      => 'Posted',
                            ],
                        ];
                    }

                    $formatted->push([
                        'id'                => $baseId,
                        'empid'             => $row->empid ?? 'N/A',
                        'fullname'          => $row->fullname ?? 'Unknown Employee',
                        'department'        => $row->department ?? 'General',
                        'position'          => $row->position ?? 'Staff',
                        'transaction_class' => 'Adjustment',
                        'transaction_code'  => 'ADJ-GEN',
                        'transaction_name'  => 'Payroll Adjustment',
                        'is_taxable'        => true,
                        'amount'            => $adjustments,
                        'effective_date'    => $effectDate,
                        'remarks'           => $bj['adjustment_remarks'] ?? null,
                        'status'            => 'Processed',
                        'breakdown'         => $adjBreakdown,
                    ]);
                }

                if ($retro > 0) {
                    if (!empty($bjRetroItems) && is_array($bjRetroItems)) {
                        $retroBreakdown = array_map(function ($item, $idx) use ($effectDate, $runRef) {
                            return [
                                'id'          => $idx + 1,
                                'date'        => $item['date'] ?? $effectDate,
                                'ref_no'      => $item['ref_no'] ?? ($runRef . '-R' . ($idx + 1)),
                                'description' => $item['description'] ?? $item['desc'] ?? 'Retroactive salary adjustment entry',
                                'amount'      => (float) ($item['amount'] ?? 0),
                                'entry_by'    => $item['entry_by'] ?? 'Payroll System',
                                'status'      => 'Posted',
                            ];
                        }, $bjRetroItems, array_keys($bjRetroItems));
                    } else {
                        $retroBreakdown = [
                            [
                                'id'          => $baseId + 10000,
                                'date'        => $processedDate,
                                'ref_no'      => $runRef . '-RETRO',
                                'description' => 'Retroactive salary adjustment — prior period differential credit',
                                'amount'      => $retro,
                                'entry_by'    => 'Payroll System',
                                'status'      => 'Posted',
                            ],
                        ];
                    }

                    $formatted->push([
                        'id'                => $baseId + 10000,
                        'empid'             => $row->empid ?? 'N/A',
                        'fullname'          => $row->fullname ?? 'Unknown Employee',
                        'department'        => $row->department ?? 'General',
                        'position'          => $row->position ?? 'Staff',
                        'transaction_class' => 'Adjustment',
                        'transaction_code'  => 'ADJ-RETRO',
                        'transaction_name'  => 'Retroactive Salary Adjustment',
                        'is_taxable'        => true,
                        'amount'            => $retro,
                        'effective_date'    => $effectDate,
                        'remarks'           => 'Retro pay for prior period',
                        'status'            => 'Processed',
                        'breakdown'         => $retroBreakdown,
                    ]);
                }

                if ($otherDed > 0) {
                    $bjOtherItems = $bj['other_deductions'] ?? $bj['deductions'] ?? [];
                    if (!empty($bjOtherItems) && is_array($bjOtherItems)) {
                        $otherBreakdown = array_map(function ($item, $idx) use ($effectDate, $runRef) {
                            return [
                                'id'          => $idx + 1,
                                'date'        => $item['date'] ?? $effectDate,
                                'ref_no'      => $item['ref_no'] ?? ($runRef . '-D' . ($idx + 1)),
                                'description' => $item['description'] ?? $item['desc'] ?? 'Other deduction entry',
                                'amount'      => (float) ($item['amount'] ?? 0),
                                'entry_by'    => $item['entry_by'] ?? 'Payroll System',
                                'status'      => 'Posted',
                            ];
                        }, $bjOtherItems, array_keys($bjOtherItems));
                    } else {
                        $otherBreakdown = [
                            [
                                'id'          => $baseId + 20000,
                                'date'        => $processedDate,
                                'ref_no'      => $runRef . '-DED',
                                'description' => 'Other/miscellaneous deduction — period '
                                               . ($period['period_start'] ?? '') . ' to ' . ($period['period_end'] ?? ''),
                                'amount'      => $otherDed,
                                'entry_by'    => 'Payroll System',
                                'status'      => 'Posted',
                            ],
                        ];
                    }

                    $formatted->push([
                        'id'                => $baseId + 20000,
                        'empid'             => $row->empid ?? 'N/A',
                        'fullname'          => $row->fullname ?? 'Unknown Employee',
                        'department'        => $row->department ?? 'General',
                        'position'          => $row->position ?? 'Staff',
                        'transaction_class' => 'Deduction',
                        'transaction_code'  => 'DED-OTH',
                        'transaction_name'  => 'Other Deductions',
                        'is_taxable'        => false,
                        'amount'            => $otherDed,
                        'effective_date'    => $effectDate,
                        'remarks'           => null,
                        'status'            => 'Processed',
                        'breakdown'         => $otherBreakdown,
                    ]);
                }
            }
        }

        // Compute KPI summary by class
        $summary = [
            'total_earnings'    => (float) $formatted->where('transaction_class', 'Earning')->sum('amount'),
            'total_deductions'  => (float) $formatted->where('transaction_class', 'Deduction')->sum('amount'),
            'total_adjustments' => (float) $formatted->where('transaction_class', 'Adjustment')->sum('amount'),
            'total_allowances'  => (float) $formatted->where('transaction_class', 'Allowance')->sum('amount'),
            'total_records'     => $formatted->count(),
        ];

        $totalCount = $formatted->count();
        $paged      = $formatted->slice(($page - 1) * $perPage, $perPage)->values()->toArray();

        return [
            'period'       => $period,
            'summary'      => $summary,
            'transactions' => $paged,
            'total'        => $totalCount,
        ];
    }

    // ──────────────────────────────────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Map the raw transactionclass.desc value to the four canonical UI labels
     * used by the frontend: Earning | Deduction | Adjustment | Allowance.
     */
    private static function normalizeClassLabel(string $raw): string
    {
        $lower = strtolower($raw);

        if (str_contains($lower, 'earn') || str_contains($lower, 'bonus') || str_contains($lower, 'incentive')) {
            return 'Earning';
        }

        if (str_contains($lower, 'ded') || str_contains($lower, 'penalty') || str_contains($lower, 'deposit')) {
            return 'Deduction';
        }

        if (str_contains($lower, 'adj') || str_contains($lower, 'retro') || str_contains($lower, 'correc')) {
            return 'Adjustment';
        }

        // Default: Allowance (covers rice, comm, transport, de minimis, etc.)
        return 'Allowance';
    }
}
