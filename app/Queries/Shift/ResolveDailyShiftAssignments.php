<?php

namespace App\Queries\Shift;

use App\Queries\Query;
use Illuminate\Support\Collection;

/**
 * Shared helper that resolves each employee's shift for a given date using
 * the canonical priority order:
 *
 *   1. Approved Leave (status = 1)  → mark as "on leave"
 *   2. Approved Shift Change (status = 1)  → use the new shift
 *   3. Timesheet record  → use its assigned shift
 *   4. Default weekly job template (accountjob.shiftmon…shiftsun)
 *   5. Nothing resolved → rest day
 *
 * Previously this loop was copy-pasted into GetCalendarScheduleQuery and
 * GetCalendarScheduleStatsQuery.  Both callers now delegate here so any
 * future correction happens in one place.
 *
 * OUT OF SCOPE (follow-up): GetDutyRosterQuery / DutyRosterController::metrics()
 * also duplicate this logic.  They can be migrated onto this helper later
 * without another rewrite.
 */
class ResolveDailyShiftAssignments extends Query
{
    /**
     * Resolve every employee's shift state for a single date.
     *
     * @param  array<int>               $employeeIds   IDs to resolve
     * @param  string                   $weekdayField  e.g. 'shiftmon', 'shifttue', …
     * @param  Collection               $shifts        All Shift models keyed by id
     * @param  Collection               $accountJobs   AccountJob models keyed by idacct
     * @param  Collection               $dailyLeaves   AppLeave models keyed by idacct (for this date)
     * @param  Collection               $dailyChanges  AppChangeShift models keyed by idacct (for this date)
     * @param  Collection               $dailySheets   Timesheet models keyed by idacct (for this date)
     *
     * @return array<int, array{
     *   idacct: int,
     *   isLeave: bool,
     *   resolvedShift: object|null,
     *   isRest: bool
     * }>  Keyed by idacct.
     */
    public static function forEmployees(
        array $employeeIds,
        string $weekdayField,
        Collection $shifts,
        Collection $accountJobs,
        Collection $dailyLeaves,
        Collection $dailyChanges,
        Collection $dailySheets
    ): array {
        $results = [];

        foreach ($employeeIds as $idacct) {
            $resolvedShift = null;
            $isLeave       = false;
            $isRest        = false;

            // Priority 1: Approved leave
            if ($dailyLeaves->has($idacct) && $dailyLeaves->get($idacct)->status == 1) {
                $isLeave = true;
            }

            // Priority 2: Approved shift change
            if (!$isLeave && $dailyChanges->has($idacct)) {
                $change = $dailyChanges->get($idacct);
                if ($change->status == 1) {
                    $s = $shifts->get($change->newshiftid);
                    if ($s) {
                        $resolvedShift = $s;
                    }
                }
            }

            // Priority 3: Timesheet
            if (!$isLeave && !$resolvedShift && $dailySheets->has($idacct)) {
                $ts = $dailySheets->get($idacct);
                if ($ts->idshift) {
                    $s = $shifts->get($ts->idshift);
                    if ($s) {
                        $resolvedShift = $s;
                    }
                }
            }

            // Priority 4: Default weekly job template
            if (!$isLeave && !$resolvedShift && $accountJobs->has($idacct)) {
                $job = $accountJobs->get($idacct);
                $isWeekend = ($weekdayField === 'shiftsun' || $weekdayField === 'shiftsat');

                if ($isWeekend) {
                    // Weekends (Sat/Sun): Only use explicit weekend shift assignment, otherwise default to Rest Day
                    $shiftId = $job->$weekdayField ?? null;
                } else {
                    // Workdays (Mon-Fri): Use weekday shift, or fallback to default wshift
                    $shiftId = $job->$weekdayField ?? $job->wshift ?? null;

                    if (!$shiftId || $shiftId == 0) {
                        $defaultWorkShift = $shifts->first(fn($s) => stripos($s->type, 'Rest') === false && stripos($s->code ?? '', 'REST') === false);
                        if ($defaultWorkShift) {
                            $shiftId = $defaultWorkShift->id;
                        }
                    }
                }

                if ($shiftId) {
                    $s = $shifts->get($shiftId);
                    if ($s) {
                        $resolvedShift = $s;
                    }
                }
            }

            // Determine rest-day flag
            if (!$isLeave) {
                if ($resolvedShift) {
                    $isRest = (stripos($resolvedShift->type, 'Rest') !== false || stripos($resolvedShift->code ?? '', 'REST') !== false);
                } else {
                    $isRest = true; // nothing resolved → treat as rest
                }
            }

            $results[$idacct] = [
                'idacct'        => $idacct,
                'isLeave'       => $isLeave,
                'resolvedShift' => $resolvedShift,
                'isRest'        => $isRest,
            ];
        }

        return $results;
    }
}
