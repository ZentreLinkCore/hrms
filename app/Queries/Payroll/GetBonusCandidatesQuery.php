<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;

class GetBonusCandidatesQuery extends Query
{
    /**
     * Return active employees eligible to receive a bonus entry.
     *
     * Pulls from `vw_accounts_details` (the canonical employee view).
     * Each row returned matches the BonusCandidate TS interface:
     *   { empid, fullname, department, position, amount: 0, selected: false }
     *
     * Filters:
     *   - search     : string — matches empid or fullname (fname+lname)
     *   - department : string — exact match on unit
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = [])
    {
        $search     = $params['search']     ?? null;
        $department = $params['department'] ?? null;

        $query = AccountDetailVW::query()
            ->where('status', 1)         // active employees only
            ->select([
                'id',
                'empid',
                'fname',
                'lname',
                'unit',
                'position',
            ])
            ->orderBy('fname')
            ->orderBy('lname');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('empid', 'like', "%{$search}%")
                  ->orWhereRaw("CONCAT(fname, ' ', lname) LIKE ?", ["%{$search}%"]);
            });
        }

        if (!empty($department)) {
            $query->where('unit', $department);
        }

        $employees = $query->get();

        return $employees->map(function ($emp) {
            return [
                'empid'      => $emp->empid,
                'fullname'   => trim("{$emp->fname} {$emp->lname}"),
                'department' => $emp->unit     ?? 'General',
                'position'   => $emp->position ?? 'Staff',
                'amount'     => 0,
                'selected'   => false,
            ];
        })->values()->all();
    }
}
