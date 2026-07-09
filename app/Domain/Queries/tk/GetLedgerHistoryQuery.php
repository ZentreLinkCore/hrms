<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\AccountLeave;
use App\Models\AppLeave;
use App\Models\LeaveLedgerEntry;
use Carbon\Carbon;

class GetLedgerHistoryQuery extends Query
{
    public static function execute($params = [])
    {
        $empid = $params['empid'] ?? ($params[0] ?? null);
        if (!$empid) {
            return [];
        }

        $account = AccountDetailVW::where('empid', $empid)->first();
        if (!$account) {
            return [];
        }

        $idacct = $account->id;

        // Fetch leave entitlements configured for this employee
        $accountLeaves = AccountLeave::where('idacct', $idacct)
            ->leftJoin('leaves', 'account_leaves.idleave', '=', 'leaves.id')
            ->select('account_leaves.*', 'leaves.alias as leave_type', 'leaves.type as leave_name')
            ->get();

        // Fetch manual adjustments
        $adjustments = LeaveLedgerEntry::where('idacct', $idacct)
            ->leftJoin('leaves', 'leave_ledger_entries.idleave', '=', 'leaves.id')
            ->select('leave_ledger_entries.*', 'leaves.alias as leave_type')
            ->get();

        // Fetch approved availed leaves (status = 1)
        $availedLeaves = AppLeave::where('idacct', $idacct)
            ->where('status', 1)
            ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->select('app_leave.*', 'leaves.alias as leave_type')
            ->get();

        $ledgerHistory = collect();

        foreach ($accountLeaves as $al) {
            $idleave = $al->idleave;
            $leaveType = strtoupper($al->leave_type ?? 'VL');

            // Sum adjustments and availed leaves to reverse-calculate the initial allocation
            $typeAdjustments = $adjustments->where('idleave', $idleave);
            $typeAvailed = $availedLeaves->where('idleave', $idleave);

            $sumAdjustments = $typeAdjustments->sum('change');
            $sumAvailed = $typeAvailed->sum(function ($l) {
                return (float)($l->days ?? 0.0);
            });

            // initial_allocation = current_entitlement - sum(adjustments)
            $initialAllocation = (float)$al->entitle - $sumAdjustments;
            if ($initialAllocation < 0) {
                $initialAllocation = 0.0;
            }

            // Create base Allocation entry
            $allocationDate = $al->created_at ? $al->created_at->format('Y-m-d') : '2026-01-01';
            
            $entries = collect();

            // Add the initial allocation
            $entries->push([
                'id' => 'alloc_' . $idleave,
                'date' => $allocationDate,
                'type' => 'Allocation',
                'leave_type' => $leaveType,
                'change' => (float)$initialAllocation,
                'operator' => 'System Reset',
                'remarks' => "Annual {$al->leave_name} credit allocation",
                'sort_date' => Carbon::parse($allocationDate)->startOfDay()
            ]);

            // Add availed entries
            foreach ($typeAvailed as $av) {
                $entries->push([
                    'id' => 'avail_' . $av->id,
                    'date' => $av->date,
                    'type' => 'Availed',
                    'leave_type' => $leaveType,
                    'change' => -(float)($av->days ?? 1.0),
                    'operator' => $av->docnumber ? ($av->docnumber . ' Approval') : 'System Approval',
                    'remarks' => $av->remarks ?? 'Filed Leave Approved',
                    'sort_date' => Carbon::parse($av->date)->addHours(8) // sort after allocation on same day
                ]);
            }

            // Add adjustment entries
            foreach ($typeAdjustments as $adj) {
                $entries->push([
                    'id' => 'adj_' . $adj->id,
                    'date' => $adj->date,
                    'type' => 'Adjustment',
                    'leave_type' => $leaveType,
                    'change' => (float)$adj->change,
                    'operator' => $adj->operator ?? 'Admin (HR)',
                    'remarks' => $adj->remarks ?? 'Leave adjustment',
                    'sort_date' => Carbon::parse($adj->date)->addHours(12) // sort after availed on same day
                ]);
            }

            // Sort chronologically for this leave type and calculate running balance
            $sortedEntries = $entries->sortBy('sort_date')->values();
            $runningBalance = 0.0;
            
            foreach ($sortedEntries as $entry) {
                $runningBalance += $entry['change'];
                $updatedEntry = $entry;
                unset($updatedEntry['sort_date']);
                $updatedEntry['balance'] = (float)number_format($runningBalance, 2, '.', '');
                
                $ledgerHistory->push($updatedEntry);
            }
        }

        // Sort the entire merged history by date desc so the latest updates show first in the ledger timeline
        return $ledgerHistory->sortByDesc(function ($entry) {
            return $entry['date'] . '_' . ($entry['type'] === 'Allocation' ? '1' : ($entry['type'] === 'Availed' ? '2' : '3'));
        })->values()->toArray();
    }
}
