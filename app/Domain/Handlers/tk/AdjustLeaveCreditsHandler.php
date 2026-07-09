<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\AccountLeave;
use App\Models\AppLeave;
use App\Models\Leave;
use App\Models\LeaveLedgerEntry;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class AdjustLeaveCreditsHandler extends Handler
{
    public static function execute($params = [])
    {
        $empid = $params['empid'] ?? null;
        $leaveType = $params['leaveType'] ?? null;
        $operation = $params['operation'] ?? 'Add';
        $amount = (float)($params['amount'] ?? 0);
        $comments = $params['comments'] ?? '';
        $operator = $params['operator'] ?? 'Timekeeper Admin';

        if (!$empid || !$leaveType || $amount <= 0 || !$comments) {
            throw new Exception("Invalid adjustment parameters.");
        }

        $account = AccountDetailVW::where('empid', $empid)->first();
        if (!$account) {
            throw new Exception("Employee not found.");
        }

        $leave = Leave::where('alias', $leaveType)->first();
        if (!$leave) {
            throw new Exception("Leave type not found.");
        }

        $accountLeave = AccountLeave::firstOrCreate(
            ['idacct' => $account->id, 'idleave' => $leave->id],
            ['entitle' => 0]
        );

        // Fetch used and pending leaves to compute current balance
        $leaveCounts = AppLeave::where('idacct', $account->id)
            ->where('idleave', $leave->id)
            ->selectRaw('SUM(CASE WHEN `status` = 1 THEN 1 ELSE 0 END) AS used')
            ->selectRaw('SUM(CASE WHEN `status` = 0 THEN 1 ELSE 0 END) AS pending')
            ->first();

        $used = $leaveCounts ? (float)$leaveCounts->used : 0.0;
        $pending = $leaveCounts ? (float)$leaveCounts->pending : 0.0;
        $currentBalance = (float)$accountLeave->entitle - ($used + $pending);

        $sign = strtolower($operation) === 'deduct' ? -1 : 1;
        $change = $amount * $sign;

        if (strtolower($operation) === 'deduct' && $currentBalance < $amount) {
            throw new Exception("Insufficient {$leaveType} credits. Available balance is only {$currentBalance} days.");
        }

        $newEntitle = (float)$accountLeave->entitle + $change;

        return DB::transaction(function () use ($accountLeave, $newEntitle, $account, $leave, $change, $operator, $comments) {
            // Update entitlement
            $accountLeave->entitle = $newEntitle;
            $accountLeave->save();

            // Record adjustment log
            LeaveLedgerEntry::create([
                'idacct' => $account->id,
                'idleave' => $leave->id,
                'date' => Carbon::now()->format('Y-m-d'),
                'type' => 'Adjustment',
                'change' => $change,
                'operator' => $operator,
                'remarks' => $comments,
            ]);

            // Re-fetch all balances for this user to return updated balances matching UI expectations
            $balances = AccountLeave::where('idacct', $account->id)
                ->leftJoin('leaves', 'account_leaves.idleave', '=', 'leaves.id')
                ->select('account_leaves.*', 'leaves.alias')
                ->get();

            // Calculate current balances dynamically
            $leaveCountsAll = AppLeave::select('idleave')
                ->selectRaw('SUM(CASE WHEN `status` = 1 THEN 1 ELSE 0 END) AS used')
                ->selectRaw('SUM(CASE WHEN `status` = 0 THEN 1 ELSE 0 END) AS pending')
                ->where('idacct', $account->id)
                ->groupBy('idleave')
                ->get()
                ->keyBy('idleave');

            $vl = 0.0;
            $sl = 0.0;
            $el = 0.0;
            $other = 0.0;

            foreach ($balances as $b) {
                $alias = strtoupper($b->alias ?? '');
                $counts = $leaveCountsAll->get($b->idleave);
                $usedVal = $counts ? (float)$counts->used : 0.0;
                $pendingVal = $counts ? (float)$counts->pending : 0.0;
                $bal = (float)$b->entitle - ($usedVal + $pendingVal);

                if ($alias === 'VL') {
                    $vl = $bal;
                } elseif ($alias === 'SL') {
                    $sl = $bal;
                } elseif ($alias === 'EL') {
                    $el = $bal;
                } else {
                    $other += $bal;
                }
            }

            return [
                'empid' => $account->empid,
                'fullname' => $account->fullname,
                'unit' => $account->unit,
                'type' => 'Regular', // employee type
                'vl' => $vl,
                'sl' => $sl,
                'el' => $el,
                'other' => $other,
                'status' => (int)$account->status
            ];
        });
    }
}
