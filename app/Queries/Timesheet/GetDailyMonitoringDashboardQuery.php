<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\Timesheet;
use Illuminate\Support\Facades\DB;

class GetDailyMonitoringDashboardQuery extends Query
{
    public static function execute($params = [])
    {
        $targetDate = $params['date'] ?? date('Y-m-d');

        // If no timesheets exist for today, pick max date from timesheet table as live fallback
        $hasLogsToday = Timesheet::where('date', $targetDate)->exists();
        if (!$hasLogsToday) {
            $maxDate = Timesheet::max('date');
            if ($maxDate) {
                $targetDate = is_string($maxDate) ? $maxDate : $maxDate->format('Y-m-d');
            }
        }

        // Monitored Headcount (Active Employees)
        $activeEmployees = AccountDetailVW::where('status', 1)->get();
        $headcount = $activeEmployees->count();

        // Timesheet logs for target date
        $timesheets = Timesheet::where('date', $targetDate)->get()->keyBy('idacct');

        // Approved Leaves for target date
        $onLeaveAcctIds = DB::table('app_leave')
            ->where('date', $targetDate)
            ->where('status', 1)
            ->pluck('idacct')
            ->toArray();

        $leaveCount = count($onLeaveAcctIds);
        $presentCount = 0;
        $lateCount = 0;
        $absentCount = 0;
        $underReviewCount = 0;

        foreach ($activeEmployees as $emp) {
            if (in_array($emp->id, $onLeaveAcctIds)) {
                continue;
            }

            $ts = $timesheets->get($emp->id);
            if ($ts && (!empty($ts->timein) && $ts->timein !== '--:--')) {
                $presentCount++;
                if ((float)$ts->late > 0) {
                    $lateCount++;
                }
                if (empty($ts->timeout) || $ts->timeout === '--:--') {
                    $underReviewCount++;
                }
            } else if ($ts && (float)$ts->absent > 0) {
                $absentCount++;
            } else {
                $absentCount++;
            }
        }

        $effectiveDenominator = max(1, $headcount - $leaveCount);
        $checkedInRate = min(100, (int)round(($presentCount / $effectiveDenominator) * 100));

        // Exceptions feed (reusing GetExceptionsQuery)
        $exceptions = GetExceptionsQuery::execute(['status' => 'Unresolved']);

        // Department breakdown
        $deptGroups = $activeEmployees->groupBy('unit');
        $deptBreakdown = [];

        foreach ($deptGroups as $deptName => $employees) {
            if (empty($deptName)) continue;

            $deptTotal = $employees->count();
            $deptPresent = 0;

            foreach ($employees as $emp) {
                $ts = $timesheets->get($emp->id);
                if ($ts && (!empty($ts->timein) && $ts->timein !== '--:--')) {
                    $deptPresent++;
                }
            }

            $deptBreakdown[] = [
                'name' => $deptName,
                'present' => $deptPresent,
                'total' => $deptTotal,
            ];
        }

        return [
            'stats' => [
                'headcount' => $headcount,
                'checkedInRate' => $checkedInRate,
                'present' => $presentCount,
                'late' => $lateCount,
                'absent' => $absentCount,
                'leave' => $leaveCount,
                'underReview' => $underReviewCount,
            ],
            'exceptions' => $exceptions,
            'deptBreakdown' => $deptBreakdown,
        ];
    }
}
