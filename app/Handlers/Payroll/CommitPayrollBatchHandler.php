<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PayPeriod;
use App\Models\PayrollEntryBatch;
use App\Models\PayrollEntry;
use App\Models\AccountDetailVW;
use App\Models\TransactionTypes;
use App\Models\TransactionClass;
use App\Queries\Payroll\GetBatchEntriesQuery;
use Illuminate\Support\Facades\DB;
use Exception;

class CommitPayrollBatchHandler extends Handler
{
    /**
     * Commit valid previewed rows into a payroll_entry_batch header + payroll_entry records.
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = [])
    {
        $idpayperiod = $params['idpayperiod'] ?? null;
        $filename    = $params['filename'] ?? 'batch_upload.xlsx';
        $rows        = $params['rows'] ?? $params['entries'] ?? [];
        $createdBy   = $params['created_by'] ?? null;

        if (!$idpayperiod) {
            throw new Exception("Pay period ID is required.");
        }

        // 1. Validate period status
        $period = PayPeriod::find($idpayperiod);
        if (!$period) {
            throw new Exception("Pay period #{$idpayperiod} not found.");
        }
        if ((int)$period->pay_process_status === 1) {
            throw new Exception("Cannot commit: Pay period '{$period->period}' is closed for payroll processing.");
        }

        // 2. Filter valid rows
        $validRows = array_filter($rows, fn($r) => !empty($r['is_valid']));
        if (empty($validRows)) {
            throw new Exception("No valid rows provided to commit.");
        }

        return DB::transaction(function () use ($idpayperiod, $filename, $validRows, $createdBy) {
            // Load lookups
            $accounts = AccountDetailVW::all()->keyBy(function ($item) {
                return strtolower(trim($item->empid ?? ''));
            });

            $transactionTypes = TransactionTypes::where('status', 1)->get()->keyBy(function ($item) {
                return strtolower(trim($item->code ?? ''));
            });

            $classes = TransactionClass::all()->keyBy('id');

            $totalAmount = array_reduce($validRows, fn($sum, $r) => $sum + (float)($r['amount'] ?? 0), 0.0);

            // 3. Create batch header
            $batch = PayrollEntryBatch::create([
                'idpayperiod'        => $idpayperiod,
                'filename'           => $filename,
                'total_rows'         => count($validRows),
                'posted_rows'        => count($validRows),
                'valid_rows_count'   => count($validRows),
                'invalid_rows_count' => 0,
                'total_amount'       => round($totalAmount, 2),
                'status'             => 'committed',
                'created_by'         => $createdBy,
            ]);

            // 4. Create payroll_entry for each valid row
            foreach ($validRows as $row) {
                $empidRaw = strtolower(trim((string)($row['empid'] ?? '')));
                $ttypeRaw = strtolower(trim((string)($row['transaction_type'] ?? '')));

                $account = $accounts->get($empidRaw);
                $ttype   = $transactionTypes->get($ttypeRaw);

                if (!$account || !$ttype) {
                    continue; // Skip if missing in DB during commit race condition
                }

                $tclass = $classes->get($ttype->idclass);
                $kind = 'earning';
                if ($tclass && !empty($tclass->transtype)) {
                    $kind = strtolower($tclass->transtype) === 'deduction' ? 'deduction' : 'earning';
                }

                $taxable = true;
                if (isset($ttype->istax)) {
                    $taxable = (bool)$ttype->istax;
                } elseif ($tclass && isset($tclass->istax)) {
                    $taxable = (bool)$tclass->istax;
                }

                PayrollEntry::create([
                    'idacct'      => $account->id,
                    'idpayperiod' => $idpayperiod,
                    'idtranstype' => $ttype->id,
                    'description' => $ttype->desc ?? $row['transaction_type'],
                    'kind'        => $kind,
                    'amount'      => (float)$row['amount'],
                    'taxable'     => $taxable,
                    'source'      => 'batch',
                    'source_ref'  => $batch->id,
                    'remarks'     => $row['remarks'] ?? null,
                    'status'      => 1, // 1 = Posted
                    'created_by'  => $createdBy,
                ]);
            }

            $detail = GetBatchEntriesQuery::detail($batch->id);
            return $detail['batch'];
        });
    }
}
