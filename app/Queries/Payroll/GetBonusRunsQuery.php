<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollBonusRun;
use Illuminate\Support\Facades\DB;

class GetBonusRunsQuery extends Query
{
    /**
     * Paginated bonus run list joined with payroll_period and transactiontype.
     *
     * Filters:
     *   - search      : string  — searches run name or transaction type desc
     *   - idpayperiod : int     — filter by pay period
     *   - idtranstype : int     — filter by transaction type
     *   - status      : int     — 0=Draft, 1=Posted
     *   - per_page    : int     — items per page (default 10)
     *   - page        : int     — current page
     *
     * @param array $params
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public static function execute($params = [])
    {
        $search      = $params['search']      ?? null;
        $idpayperiod = $params['idpayperiod'] ?? null;
        $idtranstype = $params['idtranstype'] ?? null;
        $status      = $params['status']      ?? null;
        $perPage     = (int)($params['per_page'] ?? $params['entries'] ?? 10);

        $query = PayrollBonusRun::query()
            ->leftJoin('payroll_period', 'payroll_period.id', '=', 'payroll_bonus_run.idpayperiod')
            ->leftJoin('transactiontype', 'transactiontype.id', '=', 'payroll_bonus_run.idtranstype')
            ->leftJoin('accounts as creator', 'creator.id', '=', 'payroll_bonus_run.created_by')
            ->select([
                'payroll_bonus_run.*',
                DB::raw("CONCAT(payroll_period.period_start, ' - ', payroll_period.period_end) as payperiod_name"),
                'transactiontype.desc  as transtype_name',
                'transactiontype.code  as transtype_code',
                DB::raw("CONCAT(creator.fname, ' ', creator.lname) as created_by_name"),
            ])
            ->orderBy('payroll_bonus_run.id', 'desc');

        // ── Filters ────────────────────────────────────────────────────────
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('payroll_bonus_run.name', 'like', "%{$search}%")
                  ->orWhere('transactiontype.desc', 'like', "%{$search}%");
            });
        }

        if (!empty($idpayperiod)) {
            $query->where('payroll_bonus_run.idpayperiod', $idpayperiod);
        }

        if (!empty($idtranstype)) {
            $query->where('payroll_bonus_run.idtranstype', $idtranstype);
        }

        if ($status !== null && $status !== '') {
            $query->where('payroll_bonus_run.status', (int)$status);
        }

        $paginated = $query->paginate($perPage);

        // ── Shape the response to match the Gate-1 frontend contract ───────
        $paginated->getCollection()->transform(function ($run) {
            return [
                'id'               => $run->id,
                'idpayperiod'      => $run->idpayperiod,
                'payperiod_name'   => $run->payperiod_name ?? 'N/A',
                'idtranstype'      => $run->idtranstype,
                'transtype_name'   => $run->transtype_name ?? 'N/A',
                'transtype_code'   => $run->transtype_code ?? '',
                'name'             => $run->name,
                'kind'             => $run->kind,
                'mode'             => $run->mode,
                'total_amount'     => (float)$run->total_amount,
                'headcount'        => (int)$run->headcount,
                'status'           => (int)$run->status,
                'created_by_name'  => $run->created_by_name ?? null,
                'created_at'       => optional($run->created_at)->format('Y-m-d H:i:s'),
                'updated_at'       => optional($run->updated_at)->format('Y-m-d H:i:s'),
            ];
        });

        return $paginated;
    }

    /**
     * Fetch a single bonus run along with its payroll_entry rows.
     *
     * @param int $id
     * @return array
     */
    public static function detail(int $id): array
    {
        $run = PayrollBonusRun::with([
            'payPeriod:id,period_start,period_end',
            'transactionType:id,code,desc,entrytype',
        ])->findOrFail($id);

        $entries = \App\Models\PayrollEntry::with(['account:id,empid,fname,lname'])
            ->where('source', 'bonus')
            ->where('source_ref', $id)
            ->get()
            ->map(function ($entry) use ($run) {
                $account = $entry->account;
                return [
                    'id'            => $entry->id,
                    'idbonusrun'    => $run->id,
                    'idacct'        => $entry->idacct,
                    'empid'         => $account ? $account->empid : null,
                    'employee_name' => $account
                        ? trim($account->fname . ' ' . $account->lname)
                        : 'Unknown',
                    'department'    => null,
                    'position'      => null,
                    'amount'        => (float)$entry->amount,
                    'notes'         => $run->name,
                ];
            })->values()->all();

        return [
            'run' => [
                'id'             => $run->id,
                'idpayperiod'    => $run->idpayperiod,
                'payperiod_name' => $run->payPeriod
                    ? "{$run->payPeriod->period_start} - {$run->payPeriod->period_end}"
                    : 'N/A',
                'idtranstype'    => $run->idtranstype,
                'transtype_name' => optional($run->transactionType)->desc,
                'transtype_code' => optional($run->transactionType)->code,
                'name'           => $run->name,
                'kind'           => $run->kind,
                'mode'           => $run->mode,
                'total_amount'   => (float)$run->total_amount,
                'headcount'      => (int)$run->headcount,
                'status'         => (int)$run->status,
                'created_at'     => optional($run->created_at)->format('Y-m-d H:i:s'),
                'updated_at'     => optional($run->updated_at)->format('Y-m-d H:i:s'),
            ],
            'entries' => $entries,
        ];
    }
}
