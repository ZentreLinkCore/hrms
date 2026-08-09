<?php

namespace App\Actions\Overtime;

use App\Actions\Action;
use App\Handlers\Timesheet\HandleTimesheetLogs;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use Illuminate\Support\Facades\Auth;
use DateTime;
use Exception;

class CalculateOvertimePlanHoursAction extends Action
{
    public static function execute(array $items): float
    {
        $getTimeLogs = HandleTimesheetLogs::checkTimeLogs($items['dfrom'] ?? null, Auth::id(), 'ot');
        if (empty($getTimeLogs) || !$getTimeLogs['timelogs']) {
            $getTimeLogs['timelogs'] = HandleAttendanceAdjustmentQuery::checkAdjustmentLogs($items['dfrom'] ?? null, Auth::id());
        }

        if (!$getTimeLogs) {
            throw new Exception('No attendance records found. Please log your time first.');
        }

        $planhrs = 0;

        $timein  = $getTimeLogs['timelogs']['timein'] ?? null;
        $timeout = $getTimeLogs['timelogs']['timeout'] ?? null;
        $ftime   = $getTimeLogs['timelogs']['ftime'] ?? null;

        // On Rest Days (idshift = 1, per the employee's roster schedule) there is no
        // "regular" shift portion — the entire worked duration counts as overtime.
        // Relying only on shift.ftime is not enough because the timesheet row's
        // joined shift may still carry a real end time even on a rest day, so we
        // also check the submitted item's roster-derived idshift explicitly.
        $isRestDayOT = (int) ($items['idshift'] ?? 0) === 1;
        $referenceStartTime = ($isRestDayOT || empty($ftime)) ? $timein : $ftime;

        if ($referenceStartTime && $timeout) {
            $shiftEndTime = new DateTime($referenceStartTime);
            $submittedEndTime = new DateTime($timeout);

            // If submitted end time is before shift end time, add a day (for overnight shifts)
            if ($submittedEndTime < $shiftEndTime) {
                $submittedEndTime->modify('+1 day');
            }

            $interval = $shiftEndTime->diff($submittedEndTime);
            $planhrs = round($interval->h + ($interval->i / 60), 2);
        }

        if ($planhrs < 1) {
            throw new Exception('Overtime must be at least 1 hour.');
        }

        return $planhrs;
    }
}
