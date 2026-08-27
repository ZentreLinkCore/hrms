<?php

namespace App\Queries\Team;

use App\Models\AccountDetailVW;
use App\Queries\Query;
use Illuminate\Support\Facades\DB;

/**
 * The single definition of "the employees this manager manages".
 *
 * The recursive `units.idhead` → `units.idunder` walk that resolves a
 * manager's scope was copy-pasted in five places (MyTeamController,
 * GetDutyRosterQuery, GetManagementReportsQuery, and DutyRosterController
 * twice). Each copy had drifted slightly, so a scope change had to be made
 * five times and the AI tool policy had no definition to point at at all.
 *
 * The options below exist purely to preserve each existing call site's exact
 * behaviour; new callers should take the defaults.
 */
class GetManagedEmployeesQuery extends Query
{
    /**
     * Per-request memo, keyed by user + options. The walk reads every active
     * unit, and managesEmpid() is called once per AI tool invocation.
     *
     * @var array<string, array<int, int>>
     */
    protected static array $unitCache = [];

    /**
     * Unit IDs headed by $userId, plus every descendant unit beneath them.
     *
     * Supported $options:
     *   'include_null_status'  — also treat units with a NULL status as active
     *   'exclude_unit_ids'     — unit IDs removed from the traversal pool entirely
     *   'fallback_to_own_unit' — when the user heads no unit, fall back to the
     *                            unit they belong to. OFF by default: an
     *                            authorization caller must not grant scope to a
     *                            manager who heads nothing.
     *
     * @param  array<string, mixed>  $options
     * @return array<int, int>
     */
    public static function managedUnitIds(int $userId, array $options = []): array
    {
        $includeNullStatus = (bool) ($options['include_null_status'] ?? false);
        $excludeUnitIds    = array_map('intval', $options['exclude_unit_ids'] ?? []);
        $fallbackToOwnUnit = (bool) ($options['fallback_to_own_unit'] ?? false);

        $cacheKey = $userId.'|'.(int) $includeNullStatus.'|'.(int) $fallbackToOwnUnit.'|'.implode(',', $excludeUnitIds);
        if (isset(self::$unitCache[$cacheKey])) {
            return self::$unitCache[$cacheKey];
        }

        $unitsQuery = DB::table('units')->select('id', 'idunder', 'idhead');

        if ($includeNullStatus) {
            $unitsQuery->where(function ($q) {
                $q->where('status', 1)->orWhereNull('status');
            });
        } else {
            $unitsQuery->where('status', 1);
        }

        if (! empty($excludeUnitIds)) {
            $unitsQuery->whereNotIn('id', $excludeUnitIds);
        }

        $allUnits = $unitsQuery->get();

        // Units this user directly heads.
        $directUnitIds = $allUnits
            ->filter(fn ($u) => (int) ($u->idhead ?? 0) === $userId)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->toArray();

        if (empty($directUnitIds) && $fallbackToOwnUnit) {
            $userAcc = DB::table('vw_accounts_details')->where('id', $userId)->first();
            if ($userAcc && ! empty($userAcc->unit_id)) {
                $directUnitIds = [(int) $userAcc->unit_id];
            }
        }

        // Walk down: children, grandchildren, and so on.
        $managedUnitIds = [];
        $queue = $directUnitIds;

        while (! empty($queue)) {
            foreach ($queue as $uid) {
                $managedUnitIds[] = (int) $uid;
            }

            $children = $allUnits
                ->whereIn('idunder', $queue)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->toArray();

            $queue = array_values(array_diff($children, $managedUnitIds));
        }

        return self::$unitCache[$cacheKey] = array_values(array_unique($managedUnitIds));
    }

    /**
     * Does $empid sit inside a unit this user manages?
     *
     * Deliberately strict: a user who heads no unit manages nobody, so every
     * empid-scoped request from them is denied rather than silently widened.
     */
    public static function managesEmpid(int $userId, string $empid): bool
    {
        if ($empid === '') {
            return false;
        }

        $unitIds = self::managedUnitIds($userId);
        if (empty($unitIds)) {
            return false;
        }

        return DB::table('vw_accounts_details')
            ->whereIn('unit_id', $unitIds)
            ->where(function ($q) use ($empid) {
                $q->where('empid', $empid);

                // Stored IDs are zero-padded; a caller (or the CastNumericStrings
                // trait) may hand us the unpadded form. Match those numerically
                // rather than denying the manager their own team.
                if (ctype_digit($empid)) {
                    $q->orWhere(function ($n) use ($empid) {
                        $n->whereRaw("empid REGEXP '^[0-9]+$'")
                          ->whereRaw('CAST(empid AS UNSIGNED) = ?', [(int) $empid]);
                    });
                }
            })
            ->exists();
    }

    /**
     * Active employees inside the units this user manages.
     *
     * @param  array<string, mixed>  $params
     * @return \Illuminate\Database\Eloquent\Collection<int, AccountDetailVW>
     */
    public static function execute(int $userId, array $params = [])
    {
        $unitIds = self::managedUnitIds($userId, $params['options'] ?? []);

        $query = AccountDetailVW::query()
            ->where('vw_accounts_details.id', '!=', 1)
            ->where('vw_accounts_details.status', 1)
            ->whereIn('vw_accounts_details.unit_id', $unitIds ?: [0]);

        if (! empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }

        return $query->get();
    }
}
