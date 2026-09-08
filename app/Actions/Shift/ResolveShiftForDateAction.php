<?php

namespace App\Actions\Shift;

use App\Actions\Action;
use App\Models\Timesheet;
use App\Models\AppChangeShift;
use App\Models\RosterDraft;
use App\Models\AccountJob;
use App\Models\Shift;
use Carbon\Carbon;

/**
 * Resolves the effective shift ID for an employee on a given date.
 *
 * Priority order (mirrors GetDutyRosterQuery so the swap always acts on
 * the same shift the grid is displaying):
 *   1. Timesheet row's idshift.
 *   2. roster_draft — manager draft (highest edit priority).
 *   3. Active app_shift — Approved (1) > Pending (0). Skip Disapproved (2).
 *   4. AccountJob weekly template: day column → wshift → first non-rest shift.
 * Falls back to 1 (Rest Day) when nothing matches.
 */
class ResolveShiftForDateAction extends Action
{
    /**
     * @param  int|string  $idacct  Employee account id.
     * @param  string      $date    Target date (Y-m-d).
     * @return int  Resolved shift id (1 = Rest Day default).
     */
    public static function execute($idacct, $date)
    {
        // 1. roster_draft — manager draft takes edit priority over older app_shift records
        $draft = RosterDraft::where('idacct', $idacct)->where('date', $date)->first();
        if ($draft && $draft->newshiftid) {
            return (int) $draft->newshiftid;
        }

        // 2. Active app_shift — Approved (1) > Pending (0). Skip Disapproved (2) and Draft (3).
        // Change shift applications override the default timesheet and weekly schedule.
        $change = AppChangeShift::where('idacct', $idacct)
            ->where('date', $date)
            ->whereIn('status', [0, 1])
            ->orderByRaw('FIELD(status, 1, 0)')
            ->first();
        if ($change && $change->newshiftid) {
            return (int) $change->newshiftid;
        }

        // 3. Timesheet row
        $ts = Timesheet::where('idacct', $idacct)->where('date', $date)->first();
        if ($ts && $ts->idshift) {
            return (int) $ts->idshift;
        }

        // 4. AccountJob weekly template — mirrors GetDutyRosterQuery Priority 4 exactly
        $job = AccountJob::where('idacct', $idacct)->select('accountjob.*')->first();

        if ($job) {
            $dayIndex  = Carbon::parse($date)->dayOfWeek; // 0=Sun … 6=Sat
            $isWeekend = ($dayIndex === 0 || $dayIndex === 6);

            $daysOfWeekMap = [
                0 => 'shiftsun',
                1 => 'shiftmon',
                2 => 'shifttue',
                3 => 'shiftwed',
                4 => 'shiftthu',
                5 => 'shiftfri',
                6 => 'shiftsat',
            ];
            $field   = $daysOfWeekMap[$dayIndex];
            $shiftId = $job->$field;

            if ($isWeekend) {
                return ($shiftId && $shiftId != 0) ? (int) $shiftId : 1;
            }

            // Weekday: day column → wshift → first non-rest shift
            if (!$shiftId || $shiftId == 0) {
                $shiftId = $job->wshift ?? null;
            }
            if (!$shiftId || $shiftId == 0) {
                $fallback = Shift::where('id', '!=', 1)
                    ->whereRaw("LOWER(type) NOT LIKE '%rest%'")
                    ->orderBy('id')
                    ->first();
                $shiftId = $fallback ? $fallback->id : 2;
            }

            return (int) $shiftId;
        }

        return 1; // Default Rest Day
    }
}
