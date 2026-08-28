<?php

namespace App\Handlers\Shift;

use App\Handlers\Handler;
use App\Models\PayPeriod;
use App\Models\RosterUnitLock;
use App\Models\TkPeriodLockHistory;
use App\Models\Unit;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;

class LockRosterUnitHandler extends Handler
{
    /**
     * Lock duty roster for one or multiple units in a pay period.
     *
     * @param array $params
     * @return array
     * @throws Exception|HttpResponseException
     */
    public static function execute($params = [])
    {
        $unitIds = $params['unit_ids'] ?? [];
        $periodKey = $params['period_key'] ?? '';
        $comments = trim($params['comments'] ?? '');
        $userId = $params['user_id'] ?? null;

        if (empty($unitIds) || !is_array($unitIds)) {
            throw new HttpResponseException(
                response()->json(['message' => 'The unit ids field is required.'], 422)
            );
        }

        if (empty($comments)) {
            $comments = 'Roster locked by Timekeeping.';
        }

        // Resolve pay period by period_key (e.g. 2026-06-01_2026-06-15)
        $start = null;
        $end = null;
        if (str_contains($periodKey, '_')) {
            $parts = explode('_', $periodKey);
            $start = $parts[0];
            $end = $parts[1];
        }

        if (!$start || !$end) {
            throw new HttpResponseException(
                response()->json(['message' => 'Target pay period not found.'], 422)
            );
        }

        $payPeriod = PayPeriod::where('period_start', $start)
            ->where('period_end', $end)
            ->first();

        if (!$payPeriod) {
            throw new HttpResponseException(
                response()->json(['message' => 'Target pay period not found.'], 422)
            );
        }

        $lockedCount = 0;

        DB::transaction(function () use ($unitIds, $payPeriod, $userId, $comments, &$lockedCount) {
            $now = Carbon::now();

            foreach ($unitIds as $unitId) {
                $unitId = (int) $unitId;

                // Re-read with lockForUpdate to prevent race conditions (AC-15)
                $existing = RosterUnitLock::where('idunit', $unitId)
                    ->where('idpayperiod', $payPeriod->id)
                    ->lockForUpdate()
                    ->first();

                // If already locked, reject the entire request with 409 (AC-13, AC-16)
                if ($existing && (int) $existing->is_locked === 1) {
                    $unit = Unit::find($unitId);
                    $unitName = $unit ? $unit->name : "Unit #{$unitId}";
                    throw new HttpResponseException(
                        response()->json([
                            'message' => "Duty roster for {$unitName} is already locked for this period."
                        ], 409)
                    );
                }

                // Upsert manual lock record
                RosterUnitLock::updateOrCreate(
                    [
                        'idunit'      => $unitId,
                        'idpayperiod' => $payPeriod->id,
                    ],
                    [
                        'is_locked'   => 1,
                        'lock_source' => 'manual',
                        'locked_by'   => $userId,
                        'locked_at'   => $now,
                        'comments'    => $comments,
                    ]
                );

                // Write audit history log
                TkPeriodLockHistory::create([
                    'idpayperiod' => $payPeriod->id,
                    'idunit'      => $unitId,
                    'action'      => 'Roster Locked',
                    'comments'    => $comments,
                    'created_by'  => $userId,
                ]);

                $lockedCount++;
            }
        });

        return [
            'success' => true,
            'locked'  => $lockedCount
        ];
    }
}
