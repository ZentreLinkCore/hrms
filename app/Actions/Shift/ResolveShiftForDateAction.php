<?php

namespace App\Actions\Shift;

use App\Actions\Action;
use App\Models\Timesheet;
use App\Models\AppChangeShift;
use App\Models\AccountJob;
use Carbon\Carbon;

/**
 * Resolves the effective shift id for an employee on a given date, in priority order:
 *   1. An existing timesheet row's shift.
 *   2. An approved shift change (app_shift) for that date.
 *   3. The account job's weekly template shift for that day of week.
 * Falls back to 1 (Rest Day) when nothing matches.
 *
 * Single source of truth shared by SaveShiftAssignmentHandler and SwapShiftHandler
 * (previously duplicated via a ReflectionMethod call into a private handler method).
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
        // 1. Check timesheet
        $ts = Timesheet::where('idacct', $idacct)->where('date', $date)->first();
        if ($ts && $ts->idshift) {
            return $ts->idshift;
        }

        // 2. Check approved app_shift
        $change = AppChangeShift::where('idacct', $idacct)->where('date', $date)->where('status', 1)->first();
        if ($change) {
            return $change->newshiftid;
        }

        // 3. Check account job template weekly schedule
        $job = AccountJob::where('idacct', $idacct)
            ->leftJoin('shift', 'accountjob.wshift', '=', 'shift.id')
            ->select('shift.*')
            ->first();

        if ($job) {
            $dayOfWeek = Carbon::parse($date)->format('l');
            $daysOfWeekMap = [
                'Sunday' => 'shiftsun',
                'Monday' => 'shiftmon',
                'Tuesday' => 'shifttue',
                'Wednesday' => 'shiftwed',
                'Thursday' => 'shiftthu',
                'Friday' => 'shiftfri',
                'Saturday' => 'shiftsat',
            ];
            $field = $daysOfWeekMap[$dayOfWeek];
            return $job->$field ?? 1;
        }

        return 1; // Default Rest Day
    }
}
