<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use Illuminate\Support\Facades\DB;

/**
 * Accounts that carry a position and a unit, which `vw_accounts_details` reads from `accountjob`,
 * `positions` and `units`. An account made without them has a NULL position and unit in the view.
 */
trait MakesDirectoryAccounts
{
    protected function makeAccountWithJob(array $attributes = [], ?string $position = null, ?string $unit = null): Account
    {
        $account = $this->makeAccount($attributes);
        $now = now();

        $unitId = $unit === null ? null : DB::table('units')->insertGetId([
            'name' => $unit, 'unittype' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now,
        ]);
        $positionId = $position === null ? null : DB::table('positions')->insertGetId([
            'name' => $position, 'status' => 1, 'created_at' => $now, 'updated_at' => $now,
        ]);

        DB::table('accountjob')->insert([
            'idacct' => $account->id, 'posid' => $positionId, 'unitid' => $unitId,
            'created_at' => $now, 'updated_at' => $now,
        ]);

        return $account;
    }
}
