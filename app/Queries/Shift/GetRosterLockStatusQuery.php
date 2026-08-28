<?php

namespace App\Queries\Shift;

use App\Queries\Query;
use App\Models\Unit;
use App\Models\AccountDetailVW;
use App\Models\RosterUnitLock;
use App\Models\AppChangeShift;
use App\Models\RosterDraft;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\DB;

class GetRosterLockStatusQuery extends Query
{
    /**
     * Retrieve duty roster lock status, unit table rows, and metrics for a pay period.
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = [])
    {
        // 1. Normalize period_key if passed
        if (empty($params['from']) && empty($params['to']) && !empty($params['period_key']) && str_contains($params['period_key'], '_')) {
            [$params['from'], $params['to']] = explode('_', $params['period_key']);
        }

        // 2. Resolve pay period
        $cutoff = HandlePayPeriodQuery::handlePeriod($params);

        if (!is_array($cutoff) || empty($cutoff['id'])) {
            return [
                'period' => null,
                'units'  => [],
                'stats'  => [
                    'unitsLocked'       => 0,
                    'unitsOpen'         => 0,
                    'employeesCovered'  => 0,
                    'pendingApproval'   => 0,
                    'unsubmittedDrafts' => 0,
                ]
            ];
        }

        $periodId = (int) $cutoff['id'];
        $periodStart = $cutoff['period_start'];
        $periodEnd = $cutoff['period_end'];

        // 3. Batch fetch all active units (excluding root Startup Builder / unit 1)
        $allUnits = Unit::where('status', 1)
            ->where('id', '!=', 1)
            ->where('name', '!=', 'Startup Builder')
            ->select('id', 'name', 'idunder', 'idhead')
            ->orderBy('idunder', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $unitsById = $allUnits->keyBy('id');

        // 4. Batch fetch employee headcount per unit
        $headcounts = AccountDetailVW::where('status', 1)
            ->whereNotNull('unit_id')
            ->select('unit_id', DB::raw('count(*) as count'))
            ->groupBy('unit_id')
            ->pluck('count', 'unit_id')
            ->toArray();

        // 5. Batch fetch lock records for this period
        $locks = RosterUnitLock::where('idpayperiod', $periodId)
            ->with(['account:id,fname,lname,empid'])
            ->get()
            ->keyBy('idunit');

        $unitsList = [];
        $unitsLockedCount = 0;
        $unitsOpenCount = 0;
        $employeesCoveredCount = 0;

        foreach ($allUnits as $unit) {
            $unitId = (int) $unit->id;
            $directLock = $locks->get($unitId);
            $isDirectlyLocked = $directLock && (int) $directLock->is_locked === 1;

            // Check inherited lock from ancestors
            $inheritedFrom = null;
            if (!$isDirectlyLocked) {
                $currentUnder = $unit->idunder ? (int) $unit->idunder : null;
                $loopGuard = 0;
                while ($currentUnder && isset($unitsById[$currentUnder]) && $loopGuard < 20) {
                    $ancestorLock = $locks->get($currentUnder);
                    if ($ancestorLock && (int) $ancestorLock->is_locked === 1) {
                        $inheritedFrom = $unitsById[$currentUnder]->name ?? "Unit #{$currentUnder}";
                        break;
                    }
                    $currentUnder = $unitsById[$currentUnder]->idunder ? (int) $unitsById[$currentUnder]->idunder : null;
                    $loopGuard++;
                }
            }

            $effectiveLocked = $isDirectlyLocked || !empty($inheritedFrom);
            $headcount = $headcounts[$unitId] ?? 0;

            if ($effectiveLocked) {
                $unitsLockedCount++;
                $employeesCoveredCount += $headcount;
            } else {
                $unitsOpenCount++;
            }

            $lockedByName = null;
            if ($directLock && $directLock->account) {
                $lockedByName = trim(($directLock->account->fname ?? '') . ' ' . ($directLock->account->lname ?? ''));
            }

            $unitsList[] = [
                'id'             => $unitId,
                'name'           => $unit->name,
                'idunder'        => $unit->idunder ? (int) $unit->idunder : null,
                'headcount'      => $headcount,
                'is_locked'      => $effectiveLocked,
                'is_direct_lock' => $isDirectlyLocked,
                'lock_source'    => $directLock ? $directLock->lock_source : null,
                'locked_by_name' => $lockedByName,
                'locked_at'      => $directLock && $directLock->locked_at ? $directLock->locked_at->format('Y-m-d H:i:s') : null,
                'comments'       => $directLock ? $directLock->comments : null,
                'inherited_from' => $inheritedFrom,
            ];
        }

        // 6. Compute pending approvals in period
        $pendingApprovalCount = AppChangeShift::where('status', 0)
            ->whereNotNull('filed_by')
            ->whereBetween('date', [$periodStart, $periodEnd])
            ->count();

        // 7. Compute unsubmitted drafts in period
        $unsubmittedDraftsCount = RosterDraft::whereBetween('date', [$periodStart, $periodEnd])
            ->count();

        $formattedPeriod = date('M d', strtotime($periodStart)) . ' – ' . date('M d, Y', strtotime($periodEnd));

        return [
            'period' => [
                'id'                => $periodId,
                'period_start'      => $periodStart,
                'period_end'        => $periodEnd,
                'tk_process_status' => (int) ($cutoff['tk_process_status'] ?? 0),
                'formatted'         => $formattedPeriod,
            ],
            'units'  => $unitsList,
            'stats'  => [
                'unitsLocked'        => $unitsLockedCount,
                'unitsOpen'          => $unitsOpenCount,
                'employeesCovered'   => $employeesCoveredCount,
                'pendingApproval'    => $pendingApprovalCount,
                'unsubmittedDrafts'  => $unsubmittedDraftsCount,
            ]
        ];
    }
}
