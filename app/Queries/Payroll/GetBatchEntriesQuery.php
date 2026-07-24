<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollEntryBatch;
use App\Models\PayrollEntry;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;
use Exception;

class GetBatchEntriesQuery extends Query
{
    /**
     * Paginated list of payroll entry batch header records.
     *
     * Filters:
     *   - search      : string — searches filename or created_by_name
     *   - idpayperiod : int    — filter by pay period ID
     *   - status      : string — staged | committed
     *   - per_page    : int    — items per page (default 10)
     *   - page        : int    — current page
     */
    public static function execute($params = [])
    {
        $search     = $params['search']     ?? null;
        $idperiod   = $params['idpayperiod'] ?? null;
        $status     = $params['status']     ?? null;
        $perPage    = (int)($params['per_page'] ?? $params['entries'] ?? 10);
        $page       = (int)($params['page'] ?? 1);

        $query = PayrollEntryBatch::query()
            ->leftJoin('payroll_period', 'payroll_period.id', '=', 'payroll_entry_batch.idpayperiod')
            ->leftJoin('accounts', 'accounts.id', '=', 'payroll_entry_batch.created_by')
            ->select([
                'payroll_entry_batch.*',
                'payroll_period.period as payperiod_name',
                'payroll_period.period_start',
                'payroll_period.period_end',
                DB::raw("CONCAT(accounts.fname, ' ', accounts.lname) as created_by_name"),
            ])
            ->orderBy('payroll_entry_batch.id', 'desc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('payroll_entry_batch.filename', 'like', "%{$search}%")
                  ->orWhereRaw("CONCAT(accounts.fname, ' ', accounts.lname) LIKE ?", ["%{$search}%"]);
            });
        }

        if (!empty($idperiod)) {
            $query->where('payroll_entry_batch.idpayperiod', $idperiod);
        }

        if (!empty($status)) {
            $query->where('payroll_entry_batch.status', $status);
        }

        $paginated = $query->paginate($perPage, ['*'], 'page', $page);

        $items = collect($paginated->items())->map(function ($b) {
            $periodLabel = $b->payperiod_name;
            if (empty($periodLabel) && !empty($b->period_start) && !empty($b->period_end)) {
                $periodLabel = date('M d', strtotime($b->period_start)) . ' - ' . date('M d, Y', strtotime($b->period_end));
            }

            return [
                'id'                 => (int)$b->id,
                'idpayperiod'        => (int)$b->idpayperiod,
                'payperiod_name'     => $periodLabel ?? 'Pay Period #' . $b->idpayperiod,
                'filename'           => $b->filename,
                'total_rows'         => (int)$b->total_rows,
                'posted_rows'        => (int)$b->posted_rows,
                'valid_rows_count'   => (int)$b->valid_rows_count,
                'invalid_rows_count' => (int)$b->invalid_rows_count,
                'total_amount'       => (float)$b->total_amount,
                'status'             => $b->status,
                'created_by_name'    => trim($b->created_by_name ?? '') ?: 'System',
                'created_at'         => (string)$b->created_at,
                'updated_at'         => (string)$b->updated_at,
            ];
        });

        return [
            'data'     => $items->values()->all(),
            'total'    => $paginated->total(),
            'page'     => $paginated->currentPage(),
            'per_page' => $paginated->perPage(),
        ];
    }

    /**
     * Fetch detail of a single batch + all its payroll_entry records.
     */
    public static function detail(int $id)
    {
        $batch = PayrollEntryBatch::query()
            ->leftJoin('payroll_period', 'payroll_period.id', '=', 'payroll_entry_batch.idpayperiod')
            ->leftJoin('accounts', 'accounts.id', '=', 'payroll_entry_batch.created_by')
            ->select([
                'payroll_entry_batch.*',
                'payroll_period.period as payperiod_name',
                'payroll_period.period_start',
                'payroll_period.period_end',
                DB::raw("CONCAT(accounts.fname, ' ', accounts.lname) as created_by_name"),
            ])
            ->where('payroll_entry_batch.id', $id)
            ->first();

        if (!$batch) {
            throw new Exception("Batch #{$id} not found.");
        }

        $periodLabel = $batch->payperiod_name;
        if (empty($periodLabel) && !empty($batch->period_start) && !empty($batch->period_end)) {
            $periodLabel = date('M d', strtotime($batch->period_start)) . ' - ' . date('M d, Y', strtotime($batch->period_end));
        }

        $batchFormatted = [
            'id'                 => (int)$batch->id,
            'idpayperiod'        => (int)$batch->idpayperiod,
            'payperiod_name'     => $periodLabel ?? 'Pay Period #' . $batch->idpayperiod,
            'filename'           => $batch->filename,
            'total_rows'         => (int)$batch->total_rows,
            'posted_rows'        => (int)$batch->posted_rows,
            'valid_rows_count'   => (int)$batch->valid_rows_count,
            'invalid_rows_count' => (int)$batch->invalid_rows_count,
            'total_amount'       => (float)$batch->total_amount,
            'status'             => $batch->status,
            'created_by_name'    => trim($batch->created_by_name ?? '') ?: 'System',
            'created_at'         => (string)$batch->created_at,
            'updated_at'         => (string)$batch->updated_at,
        ];

        $entries = PayrollEntry::query()
            ->where('source', 'batch')
            ->where('source_ref', $id)
            ->leftJoin('accounts', 'accounts.id', '=', 'payroll_entry.idacct')
            ->leftJoin('account_job', 'account_job.idacct', '=', 'payroll_entry.idacct')
            ->leftJoin('units', 'units.id', '=', 'account_job.idunit')
            ->leftJoin('transactiontype', 'transactiontype.id', '=', 'payroll_entry.idtranstype')
            ->select([
                'payroll_entry.*',
                'accounts.empid',
                'accounts.fname',
                'accounts.lname',
                'units.name as department',
                'transactiontype.desc as transtype_name',
                'transactiontype.code as transtype_code',
            ])
            ->orderBy('payroll_entry.id', 'asc')
            ->get()
            ->map(function ($e) {
                return [
                    'id'             => (int)$e->id,
                    'idpayperiod'    => (int)$e->idpayperiod,
                    'idacct'         => (int)$e->idacct,
                    'idtranstype'    => (int)$e->idtranstype,
                    'transtype_name' => $e->transtype_name ?? $e->description,
                    'transtype_code' => $e->transtype_code ?? '',
                    'empid'          => $e->empid ?? '',
                    'employee_name'  => trim(($e->fname ?? '') . ' ' . ($e->lname ?? '')),
                    'department'     => $e->department ?? 'General',
                    'kind'           => $e->kind,
                    'amount'         => (float)$e->amount,
                    'taxable'        => (bool)$e->taxable,
                    'source'         => $e->source,
                    'source_ref'     => (int)$e->source_ref,
                    'remarks'        => $e->remarks ?? $e->description,
                    'status'         => (int)$e->status,
                    'created_at'     => (string)$e->created_at,
                ];
            });

        return [
            'batch'   => $batchFormatted,
            'entries' => $entries->all(),
        ];
    }
}
