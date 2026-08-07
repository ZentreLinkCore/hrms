<?php

namespace App\Queries\Shift;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\Shift;
use App\Models\AccountJob;
use App\Models\AppChangeShift;
use App\Models\Timesheet;
use App\Models\AppLeave;
use Carbon\Carbon;

class GetCalendarScheduleStatsQuery extends Query
{
    public static function execute($params = [])
    {
        // Resolve the date to compute stats for — defaults to today (spec §4)
        $today = Carbon::now()->toDateString();

        // Support optional date override (frontend passes startDate from the
        // currently visible calendar range so KPI cards stay in sync — Finding 5 fix)
        $statsDate = !empty($params['startDate']) ? $params['startDate'] : $today;

        // 1. Fetch active employees, optionally scoped to search or department
        $employeeQuery = AccountDetailVW::where('vw_accounts_details.status', 1);

        if (empty($params['search'])) {
            $employeeQuery->where('vw_accounts_details.id', '!=', 1);
        } else {
            $search = $params['search'];
            $employeeQuery->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }

        if (!empty($params['department']) && $params['department'] !== 'All' && $params['department'] !== 'all') {
            $employeeQuery->where('vw_accounts_details.unit', $params['department']);
        }

        $employees   = $employeeQuery->get();
        $employeeIds = $employees->pluck('id')->toArray();

        // 2. Batch-load shift reference data
        $shifts      = Shift::all()->keyBy('id');
        $accountJobs = AccountJob::whereIn('idacct', $employeeIds)
            ->get()
            ->keyBy('idacct');

        // 3. Fetch per-date data for the stats date
        $leaves = AppLeave::whereIn('idacct', $employeeIds)
            ->where('date', $statsDate)
            ->where('status', 1)
            ->get()
            ->keyBy('idacct');

        $shiftChanges = AppChangeShift::whereIn('idacct', $employeeIds)
            ->where('date', $statsDate)
            ->get()
            ->keyBy('idacct');

        $timesheets = Timesheet::whereIn('idacct', $employeeIds)
            ->where('date', $statsDate)
            ->get()
            ->keyBy('idacct');

        // 4. Determine the weekday field for the job template
        $daysOfWeekMap = [
            0 => 'shiftsun',
            1 => 'shiftmon',
            2 => 'shifttue',
            3 => 'shiftwed',
            4 => 'shiftthu',
            5 => 'shiftfri',
            6 => 'shiftsat',
        ];
        $field = $daysOfWeekMap[Carbon::parse($statsDate)->dayOfWeek];

        // 5. Resolve each employee using the shared priority helper
        $resolved = ResolveDailyShiftAssignments::forEmployees(
            $employeeIds,
            $field,
            $shifts,
            $accountJobs,
            $leaves,
            $shiftChanges,
            $timesheets
        );

        $activeSchedules = 0;
        $workingCount    = 0;
        $leaveCount      = 0;

        foreach ($resolved as $row) {
            if ($row['isLeave']) {
                $leaveCount++;
            } elseif (!$row['isRest'] && $row['resolvedShift']) {
                $workingCount++;
                $activeSchedules++;
            }
        }

        $activeCount  = $workingCount + $leaveCount;
        $coverageRate = $activeCount > 0 ? round(($workingCount / $activeCount) * 100) : 100;

        // Pending swaps across the system (company-wide, independent of department filter)
        $pendingSwaps = AppChangeShift::where('status', 0)->count();

        return [
            'success' => true,
            'data'    => [
                'activeSchedules' => $activeSchedules,
                'coverageRate'    => $coverageRate . '%',
                'pendingSwaps'    => $pendingSwaps,
                'nextPublish'     => '08:00 AM',
            ],
        ];
    }
}
