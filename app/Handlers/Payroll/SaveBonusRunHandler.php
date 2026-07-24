<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use App\Models\PayrollBonusRun;
use App\Models\PayrollEntry;
use App\Models\TransactionTypes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class SaveBonusRunHandler extends Handler
{
    /**
     * Create or update a payroll bonus run and its employee entries.
     * Supports both full payload saves and partial status updates (e.g. posting via status=1).
     *
     * Params (from $request->all()):
     *   - id?               : int     — if present, updates the existing run
     *   - idpayperiod?      : int     — required on create
     *   - idtranstype?      : int     — required on create; drives kind + taxable
     *   - name?             : string  — run label
     *   - mode?             : string  — 'fixed' | 'per_employee'
     *   - entries?          : array   — [{ empid: string, amount: numeric }]
     *   - status?           : int     — 0=Draft (default), 1=Posted
     *
     * @param array $params
     * @return PayrollBonusRun
     * @throws Exception
     */
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $isExisting  = !empty($params['id']);
            $existingRun = $isExisting ? PayrollBonusRun::findOrFail($params['id']) : null;

            $idpayperiod = $params['idpayperiod'] ?? ($existingRun ? $existingRun->idpayperiod : 0);
            $idtranstype = $params['idtranstype'] ?? ($existingRun ? $existingRun->idtranstype : 0);

            // ── 1. Resolve and validate the pay period ─────────────────────
            $period = PayPeriod::findOrFail($idpayperiod);

            if ((int)$period->pay_process_status === 1) {
                throw new Exception(
                    "Cannot create or edit a bonus run: the pay period '{$period->period}' is already closed."
                );
            }

            // ── 2. Resolve the transaction type (drives kind + taxability) ─
            $transType = TransactionTypes::findOrFail($idtranstype);

            // entrytype: 'E' = earning, 'D' = deduction
            $kind    = strtolower($transType->entrytype ?? 'E') === 'd' ? 'deduction' : 'earning';
            $taxable = (bool)($transType->rate ?? false);

            $status = isset($params['status']) ? (int)$params['status'] : ($existingRun ? $existingRun->status : 0);

            // ── 3. Upsert header ──────────────────────────────────────────
            if ($existingRun) {
                $existingRun->update([
                    'idpayperiod' => $idpayperiod,
                    'idtranstype' => $idtranstype,
                    'name'        => $params['name'] ?? $existingRun->name,
                    'kind'        => $kind,
                    'mode'        => $params['mode'] ?? $existingRun->mode,
                    'status'      => $status,
                ]);
                $run = $existingRun;
            } else {
                $run = PayrollBonusRun::create([
                    'idpayperiod' => $idpayperiod,
                    'idtranstype' => $idtranstype,
                    'name'        => $params['name'] ?? '',
                    'kind'        => $kind,
                    'mode'        => $params['mode'] ?? 'fixed',
                    'status'      => $status,
                    'created_by'  => Auth::id(),
                ]);
            }

            // ── 4. Re-sync entries if passed in payload ───────────────────
            if (isset($params['entries'])) {
                $rawEntries = $params['entries'];
                if (empty($rawEntries)) {
                    throw new Exception('A bonus run must have at least one employee entry.');
                }

                $empIds   = array_column($rawEntries, 'empid');
                $accounts = AccountDetailVW::whereIn('empid', $empIds)
                    ->select('id', 'empid')
                    ->get()
                    ->keyBy('empid');

                PayrollEntry::where('source', 'bonus')
                    ->where('source_ref', $run->id)
                    ->delete();

                $now         = now();
                $entryRows   = [];
                $totalAmount = 0.0;

                foreach ($rawEntries as $e) {
                    $empid  = $e['empid']  ?? null;
                    $amount = (float)($e['amount'] ?? 0);

                    if (!$empid || $amount < 0) {
                        continue;
                    }

                    $account = $accounts->get($empid);
                    if (!$account) {
                        continue;
                    }

                    $entryRows[] = [
                        'idacct'      => $account->id,
                        'idpayperiod' => $run->idpayperiod,
                        'description' => $run->name,
                        'kind'        => $kind,
                        'source'      => 'bonus',
                        'source_ref'  => $run->id,
                        'idtranstype' => $run->idtranstype,
                        'amount'      => $amount,
                        'taxable'     => $taxable ? 1 : 0,
                        'status'      => 1,
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ];

                    $totalAmount += $amount;
                }

                if (!empty($entryRows)) {
                    PayrollEntry::insert($entryRows);
                }

                $run->update([
                    'total_amount' => round($totalAmount, 2),
                    'headcount'    => count($entryRows),
                ]);
            }

            return $run->fresh();
        });
    }
}
