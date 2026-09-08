<?php

namespace App\Actions\Overtime;

use App\Actions\Action;
use App\Handlers\Timesheet\HandleTimesheetLogs;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Actions\Shift\ResolveShiftForDateAction;
use App\Models\Shift;
use Illuminate\Support\Facades\Auth;
use DateTime;
use Exception;

class CalculateOvertimePlanHoursAction extends Action
{
    public static function execute(array $items): float
    {
        $targetAcct = $items['idacct'] ?? Auth::id();
        $dateVal = $items['dfrom'] ?? null;
        $getTimeLogs = HandleTimesheetLogs::checkTimeLogs($dateVal, $targetAcct, 'ot');
        $logs = $getTimeLogs['timelogs'] ?? null;

        // Fall back to an APPROVED attendance adjustment whenever the timesheet
        // row cannot answer the question. The condition used to be
        // `! $getTimeLogs['timelogs']`, which only asked whether a timesheet ROW
        // exists — and one exists for every rostered day, empty logs included. So
        // on a day with no biometric punches the fallback never ran, the approved
        // adjustment that was filed precisely to cover that day was never read,
        // and overtime could not be requested at all.
        $hasUsableLogs = ! empty($logs) && ! empty($logs['timein']) && ! empty($logs['timeout']);

        if (! $hasUsableLogs) {
            $adjustment = HandleAttendanceAdjustmentQuery::checkAdjustmentLogs($dateVal, $targetAcct);

            if (! empty($adjustment)) {
                $logs = $adjustment;
            }
        }

        $planhrs = 0;

        $timein  = $logs['timein'] ?? null;
        $timeout = $logs['timeout'] ?? null;
        $ftime   = $logs['ftime'] ?? null;

        // Resolve effective shift (AppChangeShift > RosterDraft > Timesheet > Template)
        $effectiveShiftId = ResolveShiftForDateAction::execute($targetAcct, $dateVal ?: date('Y-m-d'));
        $effectiveShift = Shift::find($effectiveShiftId);
        if ($effectiveShift && !empty($effectiveShift->ftime)) {
            $ftime = $effectiveShift->ftime;
        }

        // Report what is actually missing. All of these used to fall through to
        // the duration check and surface as "Overtime must be at least 1 hour" —
        // a message about length, when the real problem is that there is nothing
        // to measure.
        if (empty($timein) && empty($timeout)) {
            throw new Exception('No attendance record found for that date. Log your time in and out, or have an attendance adjustment approved, before requesting overtime.');
        }

        if (empty($timeout)) {
            throw new Exception('That date has a time-in but no time-out log, so overtime hours cannot be computed. File an attendance adjustment for the missing log and have it approved first.');
        }

        if (empty($timein)) {
            throw new Exception('That date has a time-out but no time-in log, so overtime hours cannot be computed. File an attendance adjustment for the missing log and have it approved first.');
        }

        // On Rest Days (idshift = 1, per the employee's roster schedule) there is no
        // "regular" shift portion — the entire worked duration counts as overtime.
        $isRestDayOT = ($effectiveShiftId === 1) || ((int) ($items['idshift'] ?? 0) === 1);
        $measureFromShiftEnd = ! $isRestDayOT && ! empty($ftime);
        $referenceStartTime = $measureFromShiftEnd ? $ftime : $timein;

        if (empty($referenceStartTime)) {
            throw new Exception('That date has no time-in log to measure overtime from. File an attendance adjustment for the missing log first.');
        }

        // Anchor every moment to a real DATE, and anchor it off the ACTUAL time-in.
        //
        // This used to compare bare clock times — `new DateTime('07:30:00')` against
        // `new DateTime('06:56:00')`, both defaulting to today — so the only signal
        // left was the clock face. Leaving early looks exactly like working past
        // midnight under that comparison, and the `+1 day` correction fired for
        // both: an employee 15 minutes short of their shift end was measured as
        // having worked 23.75 hours of overtime.
        //
        // The shift's own stime/ftime cannot anchor it either: a shift recorded as
        // 00:00-08:00 is worked by clocking in at 23:45 the evening before, so its
        // nominal start says nothing about which calendar day the shift ends on.
        // The one reliable anchor is the punch itself — the shift ends at the FIRST
        // occurrence of `ftime` at or after the employee actually clocked in.
        $dateIn = $logs['date_in'] ?? $logs['date'] ?? ($items['dfrom'] ?? null);

        if (empty($dateIn)) {
            throw new Exception('That date has no attendance date recorded, so overtime hours cannot be computed.');
        }

        $dateIn = date('Y-m-d', strtotime((string) $dateIn));
        $timeInAt = new DateTime($dateIn . ' ' . $timein);

        // The timesheet row carries date_out. An approved attendance adjustment
        // carries only `date`, so roll the finish to the next day when the clock wraps.
        $dateOut = $logs['date_out'] ?? null;

        if (empty($dateOut)) {
            $finishedAt = new DateTime($dateIn . ' ' . $timeout);

            if ($finishedAt <= $timeInAt) {
                $finishedAt->modify('+1 day');
            }
        } else {
            $finishedAt = new DateTime(date('Y-m-d', strtotime((string) $dateOut)) . ' ' . $timeout);
        }

        if ($measureFromShiftEnd) {
            $referenceAt = new DateTime($dateIn . ' ' . $referenceStartTime);

            if ($referenceAt <= $timeInAt) {
                $referenceAt->modify('+1 day');
            }
        } else {
            // Rest day, or no shift end on record: the whole worked span is overtime.
            $referenceAt = $timeInAt;
        }

        // Finishing at or before the reference moment is a short day, not overtime.
        // Floor at zero rather than wrapping a day onto it.
        if ($finishedAt > $referenceAt) {
            // Raw seconds, not DateInterval->h: the hour component wraps at 24 and
            // would silently drop whole days from a genuinely long span.
            $planhrs = round(($finishedAt->getTimestamp() - $referenceAt->getTimestamp()) / 3600, 2);
        }

        if ($planhrs < 1) {
            throw new Exception('Overtime must be at least 1 hour.');
        }

        return $planhrs;
    }
}
