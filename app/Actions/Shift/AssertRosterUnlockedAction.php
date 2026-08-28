<?php

namespace App\Actions\Shift;

use App\Actions\Action;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use App\Models\RosterUnitLock;
use App\Models\Unit;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;

class AssertRosterUnlockedAction extends Action
{
    /**
     * Per-request static cache for units hierarchy and period locks.
     */
    protected static array $unitCache = [];
    protected static array $unitAncestryCache = [];
    protected static array $periodLocksCache = [];
    protected static array $employeeUnitCache = [];

    /**
     * Clear memoized static cache (for testing or long-lived workers).
     */
    public static function clearCache(): void
    {
        self::$unitCache = [];
        self::$unitAncestryCache = [];
        self::$periodLocksCache = [];
        self::$employeeUnitCache = [];
    }

    /**
     * Assert that the duty roster for the given employee on the given date is not locked.
     *
     * @param int    $idacct
     * @param string $date
     * @throws HttpResponseException
     */
    public static function execute(int $idacct, string $date): void
    {
        // 1. Resolve pay period covering the date
        $payPeriod = PayPeriod::where('period_start', '<=', $date)
            ->where('period_end', '>=', $date)
            ->first();

        // If date falls outside any registered period, proceed (edge case §6b)
        if (!$payPeriod) {
            return;
        }

        // 2. Check whole-period timesheet closing status
        if ((int) $payPeriod->tk_process_status === 1) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Cannot submit roster changes for a locked pay period.'
                ], 422)
            );
        }

        // 3. Resolve employee's unit_id
        $unitId = self::resolveEmployeeUnitId($idacct);
        if (!$unitId) {
            return;
        }

        // 4. Resolve unit ancestry chain (employee unit first, then parents)
        $ancestry = self::getUnitAncestry($unitId);
        if (empty($ancestry)) {
            return;
        }

        // 5. Resolve all active locks for this pay period
        $periodLocks = self::getPeriodLocks($payPeriod->id);
        if (empty($periodLocks)) {
            return;
        }

        $directUnit = $ancestry[0] ?? null;
        $directUnitName = $directUnit['name'] ?? "Unit #{$unitId}";

        // Check if direct unit or any ancestor is locked
        foreach ($ancestry as $index => $unitItem) {
            $checkUnitId = $unitItem['id'];
            if (isset($periodLocks[$checkUnitId]) && (int) $periodLocks[$checkUnitId]['is_locked'] === 1) {
                if ($index === 0) {
                    // Direct unit lock (AC-3)
                    $msg = "Duty roster for {$directUnitName} is locked for the period {$payPeriod->period_start} to {$payPeriod->period_end}.";
                } else {
                    // Inherited ancestor lock (AC-9)
                    $ancestorName = $unitItem['name'] ?? "Unit #{$checkUnitId}";
                    $msg = "Duty roster for {$directUnitName} is locked for the period {$payPeriod->period_start} to {$payPeriod->period_end} (locked at {$ancestorName}).";
                }

                throw new HttpResponseException(
                    response()->json([
                        'success' => false,
                        'message' => $msg
                    ], 422)
                );
            }
        }
    }

    /**
     * Resolve and memoize employee's unit ID.
     */
    protected static function resolveEmployeeUnitId(int $idacct): ?int
    {
        if (isset(self::$employeeUnitCache[$idacct])) {
            return self::$employeeUnitCache[$idacct];
        }

        $employee = AccountDetailVW::where('id', $idacct)->first();
        $unitId = $employee && $employee->unit_id ? (int) $employee->unit_id : null;

        self::$employeeUnitCache[$idacct] = $unitId;
        return $unitId;
    }

    /**
     * Resolve and memoize unit ancestry chain [unit, parent, grand_parent, ...].
     */
    protected static function getUnitAncestry(int $unitId): array
    {
        if (isset(self::$unitAncestryCache[$unitId])) {
            return self::$unitAncestryCache[$unitId];
        }

        self::loadUnitsMap();

        $chain = [];
        $currentId = $unitId;

        while ($currentId && isset(self::$unitCache[$currentId])) {
            $unit = self::$unitCache[$currentId];
            $chain[] = $unit;
            $currentId = $unit['idunder'] ? (int) $unit['idunder'] : null;

            // Guard against cyclic parent references
            if (count($chain) > 20) {
                break;
            }
        }

        self::$unitAncestryCache[$unitId] = $chain;
        return $chain;
    }

    /**
     * Load all active units into memory cache once per request.
     */
    protected static function loadUnitsMap(): void
    {
        if (!empty(self::$unitCache)) {
            return;
        }

        $units = DB::table('units')
            ->select('id', 'name', 'idunder')
            ->where('status', 1)
            ->get();

        foreach ($units as $u) {
            self::$unitCache[(int) $u->id] = [
                'id'      => (int) $u->id,
                'name'    => $u->name,
                'idunder' => $u->idunder ? (int) $u->idunder : null,
            ];
        }
    }

    /**
     * Load and memoize all unit locks for a pay period.
     */
    protected static function getPeriodLocks(int $payPeriodId): array
    {
        if (isset(self::$periodLocksCache[$payPeriodId])) {
            return self::$periodLocksCache[$payPeriodId];
        }

        $locks = RosterUnitLock::where('idpayperiod', $payPeriodId)
            ->where('is_locked', 1)
            ->get(['idunit', 'is_locked', 'lock_source'])
            ->keyBy('idunit')
            ->toArray();

        self::$periodLocksCache[$payPeriodId] = $locks;
        return $locks;
    }
}
