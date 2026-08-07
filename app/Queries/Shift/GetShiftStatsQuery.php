<?php

namespace App\Queries\Shift;

use App\Queries\Query;
use App\Models\Shift;
use App\Models\AccountJob;
use App\Models\AccountDetailVW;

class GetShiftStatsQuery extends Query
{
    public static function execute($params = [])
    {
        $active = Shift::where('status', 1)->count();
        
        $night = Shift::where(function ($q) {
            $q->where('is_night_shift', true)->orWhere('color', 'indigo');
        })->count();

        $rest = Shift::where(function ($q) {
            $q->where('color', 'slate')->orWhereRaw('LOWER(type) LIKE ?', ['%rest%']);
        })->count();

        $assignedEmployeeIds = AccountJob::whereNotNull('wshift')
            ->where('wshift', '!=', 0)
            ->pluck('idacct')
            ->toArray();

        $assignedEmployees = AccountDetailVW::whereIn('id', $assignedEmployeeIds)
            ->where('status', 1)
            ->count();

        return [
            'success' => true,
            'data' => [
                'activeShiftTemplates' => $active,
                'nightShiftTemplates' => $night,
                'employeesOnDefaultSchedule' => $assignedEmployees,
                'restDayTemplates' => $rest,
            ]
        ];
    }
}
