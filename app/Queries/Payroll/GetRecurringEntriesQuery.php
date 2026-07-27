<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollRecurringEntry;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetRecurringEntriesQuery extends Query
{
    /**
     * Paginated recurring entry template list with resolved employee and transaction item names.
     *
     * Filters:
     *   - search      : string — searches empid, employee fullname, transtype name/code, or remarks
     *   - idtranstype : int    — filter by transaction item
     *   - kind        : string — earning | deduction
     *   - frequency   : string — every | monthly | first_half | second_half
     *   - active      : string — 1 | 0
     *   - per_page    : int    — items per page (default 10)
     *   - page        : int    — current page
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = [])
    {
        $search     = $params['search']     ?? null;
        $idtranstype= $params['idtranstype']?? null;
        $kind       = $params['kind']       ?? null;
        $frequency  = $params['frequency']  ?? null;
        $active     = $params['active']     ?? null;
        $perPage    = (int)($params['per_page'] ?? $params['entries'] ?? 10);

        $idperiod   = $params['idpayperiod'] ?? null;
        if (empty($idperiod)) {
            $openPeriod = PayPeriod::where('pay_process_status', 0)->orderBy('id', 'desc')->first();
            $idperiod = $openPeriod ? $openPeriod->id : null;
        }

        $query = PayrollRecurringEntry::query()
            ->leftJoin('vw_accounts_details', 'vw_accounts_details.id', '=', 'payroll_recurring_entry.idacct')
            ->leftJoin('transactiontype', 'transactiontype.id', '=', 'payroll_recurring_entry.idtranstype')
            ->leftJoin('payroll_period as start_p', 'start_p.id', '=', 'payroll_recurring_entry.start_period')
            ->leftJoin('payroll_period as end_p', 'end_p.id', '=', 'payroll_recurring_entry.end_period')
            ->select([
                'payroll_recurring_entry.*',
                'vw_accounts_details.empid',
                'vw_accounts_details.fname',
                'vw_accounts_details.lname',
                'vw_accounts_details.unit as department_name',
                'transactiontype.desc as transtype_name',
                'transactiontype.code as transtype_code',
                'start_p.period as start_period_name',
                'end_p.period as end_period_name',
            ]);

        if (!empty($idperiod)) {
            $query->selectSub(
                DB::table('payroll_entry')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('payroll_entry.source_ref', 'payroll_recurring_entry.id')
                    ->where('payroll_entry.source', 'recurring')
                    ->where('payroll_entry.idpayperiod', $idperiod),
                'generated_count_for_period'
            );
        }

        $query->orderBy('payroll_recurring_entry.id', 'desc');

        // ── Filters ────────────────────────────────────────────────────────
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhereRaw("CONCAT(vw_accounts_details.fname, ' ', vw_accounts_details.lname) LIKE ?", ["%{$search}%"])
                  ->orWhere('transactiontype.desc', 'like', "%{$search}%")
                  ->orWhere('transactiontype.code', 'like', "%{$search}%")
                  ->orWhere('payroll_recurring_entry.remarks', 'like', "%{$search}%");
            });
        }

        if (!empty($idtranstype)) {
            $query->where('payroll_recurring_entry.idtranstype', $idtranstype);
        }

        if (!empty($kind)) {
            $query->where('payroll_recurring_entry.kind', $kind);
        }

        if (!empty($frequency)) {
            $query->where('payroll_recurring_entry.frequency', $frequency);
        }

        if ($active !== null && $active !== '') {
            $query->where('payroll_recurring_entry.active', (int)$active);
        }

        $paginated = $query->paginate($perPage);

        // Compute metrics summary across all templates
        $allEntries = PayrollRecurringEntry::where('active', 1)->get();
        $totalActiveMonthlyAmount = $allEntries->reduce(function ($carry, $item) {
            $multiplier = $item->frequency === 'every' ? 2 : 1;
            return $carry + ((float)$item->amount * $multiplier);
        }, 0.00);

        $metrics = [
            'totalTemplatesCount'     => PayrollRecurringEntry::count(),
            'activeEarningsCount'     => PayrollRecurringEntry::where('active', 1)->where('kind', 'earning')->count(),
            'activeDeductionsCount'   => PayrollRecurringEntry::where('active', 1)->where('kind', 'deduction')->count(),
            'totalActiveMonthlyAmount'=> $totalActiveMonthlyAmount,
        ];

        // Format items to match Gate-1 frontend interface shape
        $formattedData = collect($paginated->items())->map(function ($item) {
            return [
                'id'               => (int)$item->id,
                'idacct'           => (int)$item->idacct,
                'employee_name'    => trim("{$item->fname} {$item->lname}"),
                'empid'            => $item->empid ?? '—',
                'department_name'  => $item->department_name ?? 'General',
                'idtranstype'      => (int)$item->idtranstype,
                'transtype_name'   => $item->transtype_name ?? 'Item #' . $item->idtranstype,
                'transtype_code'   => $item->transtype_code ?? 'ITEM',
                'kind'             => $item->kind,
                'amount'           => (float)$item->amount,
                'frequency'        => $item->frequency,
                'start_period'     => $item->start_period ? (int)$item->start_period : null,
                'start_period_name'=> $item->start_period_name ?? null,
                'end_period'       => $item->end_period ? (int)$item->end_period : null,
                'end_period_name'  => $item->end_period_name ?? null,
                'active'           => (int)$item->active,
                'is_generated'     => isset($item->generated_count_for_period) ? ((int)$item->generated_count_for_period > 0) : false,
                'remarks'          => $item->remarks,
                'created_by'       => $item->created_by ? (int)$item->created_by : null,
                'created_at'       => $item->created_at ? (string)$item->created_at : null,
                'updated_at'       => $item->updated_at ? (string)$item->updated_at : null,
            ];
        });

        return [
            'data'         => $formattedData,
            'total'        => $paginated->total(),
            'per_page'     => $paginated->perPage(),
            'current_page' => $paginated->currentPage(),
            'last_page'    => $paginated->lastPage(),
            'from'         => $paginated->firstItem(),
            'to'           => $paginated->lastItem(),
            'metrics'      => $metrics,
        ];
    }
}
