<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use App\Models\PayrollEntry;
use App\Models\PayrollServiceCharge;
use App\Models\PayrollServiceChargeShare;
use App\Models\TimesheetSummary;
use App\Models\TransactionTypes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class DistributeServiceChargeHandler extends Handler
{
    /**
     * Distribute a collected service-charge pool across eligible employees
     * (accountjob.sc_stat = 1), creating one earning payroll_entry per employee
     * plus a payroll_service_charge_share audit row.
     *
     * Authoritative share computation:
     *   hours method → SC hourly rate = pool ÷ Σ worked hours; share_i = hours_i × rate
     *   equal method → share_i = pool ÷ headcount
     * Implemented uniformly as share_i = round(pool × weight_i / Σ weight, 2), then the
     * centavo remainder is reconciled onto the largest share so Σ shares == pool exactly.
     *
     * Params (from $request->all()):
     *   - idpayperiod : int    — required
     *   - idtranstype : int    — earning transaction type (nullable)
     *   - pool_amount : float  — total collected pool (> 0)
     *   - method      : string — 'hours' | 'equal'
     *
     * @param array $params
     * @return PayrollServiceCharge
     * @throws Exception
     */
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $idpayperiod = (int)($params['idpayperiod'] ?? 0);
            $idtranstype = !empty($params['idtranstype']) ? (int)$params['idtranstype'] : null;
            $poolAmount  = round((float)($params['pool_amount'] ?? 0), 2);
            $method      = $params['method'] ?? 'hours';

            if (!in_array($method, ['hours', 'equal'], true)) {
                throw new Exception("Invalid distribution method '{$method}'.");
            }
            if ($poolAmount <= 0) {
                throw new Exception('Pool amount must be greater than zero.');
            }

            // ── 1. Resolve and gate the pay period ────────────────────────────
            $period = PayPeriod::findOrFail($idpayperiod);
            if ((int)$period->pay_process_status === 1) {
                throw new Exception(
                    "Cannot distribute service charge: the pay period '{$period->period}' is already closed."
                );
            }

            // ── 1b. Guard: block if already distributed; allow upgrade from draft ─
            $existingPool = PayrollServiceCharge::where('idpayperiod', $idpayperiod)->first();
            if ($existingPool && (int)$existingPool->status === 1) {
                throw new Exception(
                    "A service-charge pool is already distributed for this pay period. " .
                    "Delete the existing pool before re-distributing."
                );
            }
            // $existingPool (if status=0) will be updated in step 6 instead of creating a new record.

            // ── 2. Resolve the eligible set (sc_stat = 1, active) ─────────────
            $eligible = AccountDetailVW::query()
                ->where('sc_stat', 1)
                ->where('status', 1)
                ->get(['id', 'empid', 'fullname']);

            if ($eligible->isEmpty()) {
                throw new Exception('No eligible employees (sc_stat = 1) found for this period.');
            }

            // Worked hours per employee (hours-method weight).
            $hoursByAcct = TimesheetSummary::where('idpayperiod', $idpayperiod)
                ->whereIn('idacct', $eligible->pluck('id'))
                ->get(['idacct', 'worked_hrs', 'reg_hrs'])
                ->keyBy('idacct');

            // ── 3. Resolve weight per employee for the chosen method ──────────
            //   hours → weight = worked hours;  equal → weight = 1 (per head)
            $rows = [];
            $totalWeight    = 0.0;
            $totalWorkhours = 0.0;
            foreach ($eligible as $emp) {
                $summary = $hoursByAcct->get($emp->id);
                $hours   = $summary ? (float)($summary->worked_hrs ?: $summary->reg_hrs) : 0.0;
                $totalWorkhours += $hours;

                $weight = $method === 'hours' ? $hours : 1.0;

                $rows[] = [
                    'idacct' => (int)$emp->id,
                    'hours'  => round($hours, 2),
                    'weight' => (float)$weight,
                    'share'  => 0.0,
                ];
                $totalWeight += (float)$weight;
            }

            if ($totalWeight <= 0) {
                throw new Exception(
                    $method === 'hours'
                        ? 'Total worked hours is zero — cannot distribute the pool by hours for this period.'
                        : 'No eligible employees to distribute the pool to.'
                );
            }

            // SC hourly rate (hours method): pool ÷ total worked hours. Informational for equal.
            $scHourlyRate = ($method === 'hours' && $totalWorkhours > 0)
                ? round($poolAmount / $totalWorkhours, 4)
                : 0.0;

            // ── 4. Compute shares + reconcile remainder onto the largest share ─
            $distributed = 0.0;
            $largestIdx = 0;
            foreach ($rows as $i => &$r) {
                $r['share'] = round(($poolAmount * $r['weight']) / $totalWeight, 2);
                $distributed = round($distributed + $r['share'], 2);
                if ($r['share'] > $rows[$largestIdx]['share']) {
                    $largestIdx = $i;
                }
            }
            unset($r);

            $remainder = round($poolAmount - $distributed, 2);
            if ($remainder !== 0.0) {
                $rows[$largestIdx]['share'] = round($rows[$largestIdx]['share'] + $remainder, 2);
            }

            // ── 5. Resolve transaction type (kind + taxability) ───────────────
            $transType = $idtranstype ? TransactionTypes::find($idtranstype) : null;
            $kind    = $transType ? (strtolower($transType->entrytype ?? 'E') === 'd' ? 'deduction' : 'earning') : 'earning';
            $taxable = $transType ? ((int)($transType->istax ?? 0) === 1) : true;

            // ── 6. Persist header, child shares, and payroll_entry rows ───────
            // If a Draft exists for this period, upgrade it → Distributed.
            // Otherwise create a fresh pool record.
            $poolData = [
                'idpayperiod'     => $idpayperiod,
                'idtranstype'     => $idtranstype,
                'pool_amount'     => $poolAmount,
                'method'          => $method,
                'total_weight'    => round($totalWeight, 2),
                'total_workhours' => round($totalWorkhours, 2),
                'sc_hourly_rate'  => $scHourlyRate,
                'headcount'       => count($rows),
                'status'          => 1, // Distributed
                'created_by'      => Auth::id(),
            ];

            if ($existingPool && (int)$existingPool->status === 0) {
                $existingPool->update($poolData);
                $pool = $existingPool->fresh();
            } else {
                $pool = PayrollServiceCharge::create($poolData);
            }

            $now = now();
            $shareRows = [];
            $entryRows = [];
            $periodLabel = "{$period->period_start} - {$period->period_end}";

            foreach ($rows as $r) {
                $shareRows[] = [
                    'idsvcharge'   => $pool->id,
                    'idacct'       => $r['idacct'],
                    'hours'        => $r['hours'],
                    'weight'       => $r['weight'],
                    'share_amount' => $r['share'],
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];

                if ($r['share'] > 0) {
                    $entryRows[] = [
                        'idacct'      => $r['idacct'],
                        'idpayperiod' => $idpayperiod,
                        'description' => "Service Charge ({$periodLabel})",
                        'kind'        => $kind,
                        'source'      => 'service_charge',
                        'source_ref'  => $pool->id,
                        'idtranstype' => $idtranstype,
                        'amount'      => $r['share'],
                        'taxable'     => $taxable ? 1 : 0,
                        'status'      => 1, // posted (pending regular cycle)
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ];
                }
            }

            if (!empty($shareRows)) {
                PayrollServiceChargeShare::insert($shareRows);
            }
            if (!empty($entryRows)) {
                PayrollEntry::insert($entryRows);
            }

            return $pool->fresh();
        });
    }
}
