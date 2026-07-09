<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\AccountLeave;
use App\Models\AppLeave;
use Illuminate\Support\Facades\DB;

class GetLeaveBalancesQuery extends Query
{
    public static function execute($params = [])
    {
        $search = $params['search'] ?? null;
        $department = $params['department'] ?? null;
        $employeeType = $params['employeeType'] ?? null;

        // Build base query for employees
        $empQuery = AccountDetailVW::query()
            ->leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->where('vw_accounts_details.id', '<>', 1)
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.unit',
                'employee_status.type as employee_type',
                'vw_accounts_details.status'
            );

        if ($search) {
            $empQuery->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%");
            });
        }

        if ($department && $department !== 'All') {
            $empQuery->where('vw_accounts_details.unit', $department);
        }

        if ($employeeType && $employeeType !== 'All') {
            $empQuery->where('employee_status.type', $employeeType);
        }

        $employees = $empQuery->get();
        $employeeIds = $employees->pluck('id')->toArray();

        if (empty($employeeIds)) {
            return [];
        }

        // Fetch leave balances for these employees
        $leaveCounts = AppLeave::select('idleave', 'idacct')
            ->selectRaw('SUM(CASE WHEN `status` = 1 THEN 1 ELSE 0 END) AS used')
            ->selectRaw('SUM(CASE WHEN `status` = 0 THEN 1 ELSE 0 END) AS pending')
            ->whereIn('idacct', $employeeIds)
            ->groupBy('idleave', 'idacct');

        $balances = AccountLeave::from('account_leaves AS a')
            ->leftJoinSub($leaveCounts, 'lc', function ($join) {
                $join->on('a.idleave', '=', 'lc.idleave')
                     ->on('a.idacct', '=', 'lc.idacct');
            })
            ->leftJoin('leaves AS c', 'a.idleave', '=', 'c.id')
            ->select(
                'a.idacct',
                'c.alias',
                DB::raw('a.entitle - (IFNULL(lc.used, 0) + IFNULL(lc.pending, 0)) AS balance')
            )
            ->whereIn('a.idacct', $employeeIds)
            ->get()
            ->groupBy('idacct');

        // Map to expected frontend structure
        return $employees->map(function ($emp) use ($balances) {
            $empBalances = $balances->get($emp->id) ?? collect();

            $vl = 0.0;
            $sl = 0.0;
            $el = 0.0;
            $other = 0.0;

            foreach ($empBalances as $b) {
                $alias = strtoupper($b->alias ?? '');
                $bal = (float)$b->balance;
                if ($alias === 'VL') {
                    $vl = $bal;
                } elseif ($alias === 'SL') {
                    $sl = $bal;
                } elseif ($alias === 'EL') {
                    $el = $bal;
                } else {
                    $other += $bal;
                }
            }

            return [
                'empid' => $emp->empid,
                'fullname' => $emp->fullname,
                'unit' => $emp->unit,
                'type' => $emp->employee_type ?? 'Regular',
                'vl' => $vl,
                'sl' => $sl,
                'el' => $el,
                'other' => $other,
                'status' => (int)$emp->status
            ];
        })->toArray();
    }
}
