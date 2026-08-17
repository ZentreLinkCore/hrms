<?php

namespace App\Queries\DailyTemperature;

use App\Queries\Query;
use App\Handlers\HandleGlobal;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * GetDailyTemperatureQuery
 *
 * Query service for Daily Temperature monitoring report.
 * Provides optimized filtering by date range, search query, status, and department.
 */
class GetDailyTemperatureQuery extends Query
{
    public static function execute(array $params = [])
    {
        $sort = strtolower($params['sort'] ?? 'asc');
        $sort = in_array($sort, ['asc', 'desc']) ? $sort : 'asc';
        $search = $params['search'] ?? null;
        $entries = (int) ($params['entries'] ?? 10);

        $dateFrom = $params['datefrom'] ?? null;
        $dateTo = $params['dateto'] ?? null;
        $statusFilter = $params['statusFilter'] ?? ($params['status'] ?? null);
        $unitId = $params['unit_id'] ?? null;

        $query = DB::table('timesheet')
            ->leftJoin('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('units', 'vw_accounts_details.unit_id', '=', 'units.id')
            ->where('vw_accounts_details.id', '!=', 1)
            ->select(
                'timesheet.id',
                'timesheet.idacct',
                'timesheet.date',
                'timesheet.temp',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.profile',
                'vw_accounts_details.position',
                'units.name as unit'
            )
            ->orderBy('vw_accounts_details.fullname', $sort);

        // Date filter
        if ($dateFrom && $dateTo) {
            $query->whereBetween('timesheet.date', [$dateFrom, $dateTo]);
        } elseif ($dateFrom) {
            $query->where('timesheet.date', '>=', $dateFrom);
        } elseif ($dateTo) {
            $query->where('timesheet.date', '<=', $dateTo);
        } else {
            $query->where('timesheet.date', '=', Carbon::today()->toDateString());
        }

        // Unit / Department filter
        if ($unitId && $unitId !== 'all') {
            $query->where('vw_accounts_details.unit_id', $unitId);
        }

        // Status Filter (Normal vs Fever)
        if ($statusFilter === 'normal') {
            $query->where('timesheet.temp', '<', 37.5);
        } elseif ($statusFilter === 'fever') {
            $query->where('timesheet.temp', '>=', 37.5);
        }

        // Text Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                    ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                    ->orWhere('vw_accounts_details.position', 'like', "%{$search}%")
                    ->orWhere('units.name', 'like', "%{$search}%")
                    ->orWhere('timesheet.date', 'like', "%{$search}%")
                    ->orWhere('timesheet.temp', 'like', "%{$search}%");
            });
        }

        $dailytemp = $query->paginate($entries);

        $filter = [
            'employees' => HandleGlobal::getFilterEmployees(),
            'joblvl' => HandleGlobal::getFilterJoblvl(),
            'positions' => HandleGlobal::getFilterPosition(),
            'units' => HandleGlobal::getFilterUnits(),
        ];

        return [
            'dailytemp' => $dailytemp,
            'filter' => $filter,
        ];
    }
}
