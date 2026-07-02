<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\Timesheet;

class GetNsdStatsQuery extends Query
{
    public static function execute($params = [])
    {
        // Fetch all night timesheet records and join overrides
        $timesheets = Timesheet::leftJoin('nsd_logs', 'timesheet.id', '=', 'nsd_logs.timesheet_id')
            ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id')
            ->select(
                'timesheet.idacct',
                'timesheet.np as calculated_hours',
                'nsd_logs.override_hours',
                'nsd_logs.status'
            )
            ->where(function ($q) {
                $q->where('shift.is_night_shift', 1)
                  ->orWhere('timesheet.np', '>', 0);
            })
            ->get();

        $totalHours = $timesheets->sum(function ($ts) {
            return $ts->override_hours !== null ? $ts->override_hours : $ts->calculated_hours;
        });

        $overridden = $timesheets->where('status', 'overridden')->count();
        $monitored = $timesheets->pluck('idacct')->unique()->count();
        $avgNightHours = $timesheets->count() > 0 ? ($totalHours / $timesheets->count()) : 0;

        return [
            'totalNsdHours' => (float)round($totalHours, 2),
            'monitoredEmployees' => $monitored,
            'overriddenCases' => $overridden,
            'avgNightHours' => (float)round($avgNightHours, 2),
        ];
    }
}
