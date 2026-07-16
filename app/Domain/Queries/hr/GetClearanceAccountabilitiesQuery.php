<?php

namespace App\Domain\Queries\hr;

use App\Domain\Queries\Query;
use App\Models\EmployeeSeparation;
use App\Models\EmployeeClearance;

class GetClearanceAccountabilitiesQuery extends Query
{
    /**
     * HR exit-clearance accountabilities for an employee — the amounts flagged
     * "With Accountability" during clearance, which flow to Payroll Final Pay as
     * deductions. Sourced from the latest active employee_separation.
     *
     * Consumed by TK Final Pay Processing (endorsement view) and, once built, the
     * Payroll Final Pay computation. HR records the amounts; Payroll subtracts them
     * (no double entry).
     *
     * @param array $params { idacct }
     * @return array{ total: float, items: array<int, array{area:string, description:?string, amount:float}> }
     */
    public static function execute($params = [])
    {
        $empty = ['total' => 0.0, 'items' => []];

        $idacct = $params['idacct'] ?? null;
        if (!$idacct) {
            return $empty;
        }

        // Latest active separation (SoftDeletes excludes cancelled ones).
        $separation = EmployeeSeparation::where('idacct', $idacct)->latest('id')->first();
        if (!$separation) {
            return $empty;
        }

        $rows = EmployeeClearance::where('id_separation', $separation->id)
            ->where('status', 'With Accountability')
            ->where('amount', '>', 0)
            ->get();

        return [
            'total' => (float) $rows->sum('amount'),
            'items' => $rows->map(fn ($c) => [
                'area'        => $c->area,
                'description' => $c->accountability,
                'amount'      => (float) $c->amount,
            ])->values()->all(),
        ];
    }
}
