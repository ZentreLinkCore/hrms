<?php

namespace Database\Seeders\Leaves;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountLeaves extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $credits = [
            'SL' => 10,
            'VL' => 10,
            'EL' => 3,
        ];

        $leaveIds = DB::table('leaves')
            ->whereIn('alias', array_keys($credits))
            ->pluck('id', 'alias');

        $accountIds = DB::table('accounts')->pluck('id');

        $now = now();

        foreach ($accountIds as $idacct) {
            foreach ($credits as $alias => $entitle) {
                if (! isset($leaveIds[$alias])) {
                    continue;
                }

                DB::table('account_leaves')->updateOrInsert(
                    ['idacct' => $idacct, 'idleave' => $leaveIds[$alias]],
                    [
                        'entitle' => $entitle,
                        'carry_over' => 0,
                        'isclosed' => 0,
                        'prev_used' => 0,
                        'conversion' => 0,
                        'eto_stat' => 0,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }
        }
    }
}
