<?php

namespace App\Handlers\Shift;

use App\Handlers\Handler;
use App\Models\PayPeriod;
use App\Models\RosterUnitLock;
use App\Models\TkPeriodLockHistory;
use App\Models\Unit;
use Carbon\Carbon;

class SyncRosterLockForPeriodHandler extends Handler
{
    /**
     * Synchronize roster unit locks automatically when a pay period is closed or re-opened.
     *
     * @param int    $periodId
     * @param int    $userId
     * @param bool   $lock
     * @param string $comments
     * @return int Number of units synchronized
     */
    public static function execute(int $periodId, int $userId, bool $lock, string $comments = ''): int
    {
        $now = Carbon::now();
        $syncedCount = 0;

        if ($lock) {
            // Auto-lock all active units (AC-17, AC-20, AC-21)
            $activeUnits = Unit::where('status', 1)->get();
            $defaultComment = $comments ?: 'Auto-locked upon timesheet period closing.';

            foreach ($activeUnits as $unit) {
                $unitId = (int) $unit->id;

                $existing = RosterUnitLock::where('idunit', $unitId)
                    ->where('idpayperiod', $periodId)
                    ->first();

                // If already manually locked, preserve manual lock source and state (AC-21)
                if ($existing && (int) $existing->is_locked === 1 && $existing->lock_source === 'manual') {
                    continue;
                }

                RosterUnitLock::updateOrCreate(
                    [
                        'idunit'      => $unitId,
                        'idpayperiod' => $periodId,
                    ],
                    [
                        'is_locked'   => 1,
                        'lock_source' => 'auto',
                        'locked_by'   => $userId,
                        'locked_at'   => $now,
                        'comments'    => $defaultComment,
                    ]
                );

                TkPeriodLockHistory::create([
                    'idpayperiod' => $periodId,
                    'idunit'      => $unitId,
                    'action'      => 'Roster Locked',
                    'comments'    => $defaultComment,
                    'created_by'  => $userId,
                ]);

                $syncedCount++;
            }
        } else {
            // Auto-unlock ONLY rows that were locked via 'auto' (Decision 7 Option A, AC-22)
            $defaultComment = $comments ?: 'Auto-unlocked upon timesheet period reopening.';

            $autoLockedRows = RosterUnitLock::where('idpayperiod', $periodId)
                ->where('is_locked', 1)
                ->where('lock_source', 'auto')
                ->get();

            foreach ($autoLockedRows as $row) {
                $row->update([
                    'is_locked' => 0,
                    'locked_by' => $userId,
                    'locked_at' => $now,
                    'comments'  => $defaultComment,
                ]);

                TkPeriodLockHistory::create([
                    'idpayperiod' => $periodId,
                    'idunit'      => $row->idunit,
                    'action'      => 'Roster Unlocked',
                    'comments'    => $defaultComment,
                    'created_by'  => $userId,
                ]);

                $syncedCount++;
            }
        }

        return $syncedCount;
    }
}
