<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\Shift;
use App\Models\AccountJob;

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

        $assignedEmployees = AccountJob::whereNotNull('wshift')
            ->whereHas('account', function ($q) {
                $q->where('status', 1);
            })->count();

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
