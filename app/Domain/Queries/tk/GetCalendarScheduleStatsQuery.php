<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\Shift;
use App\Models\AccountJob;
use App\Models\AppChangeShift;
use App\Models\Timesheet;
use App\Models\AppLeave;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GetCalendarScheduleStatsQuery extends Query
{
    public static function execute($params = [])
    {
        $today = Carbon::now()->toDateString();

        // 1. Fetch active employees
        $employees = AccountDetailVW::where('vw_accounts_details.status', 1)
            ->where('vw_accounts_details.id', '!=', 1)
            ->get();
        $employeeIds = $employees->pluck('id')->toArray();

        // 2. Fetch shifts and template fallback
        $shifts = Shift::all()->keyBy('id');
        $accountJobs = AccountJob::whereIn('idacct', $employeeIds)
            ->leftJoin('shift', 'accountjob.wshift', '=', 'shift.id')
            ->select('accountjob.idacct', 'shift.*')
            ->get()
            ->keyBy('idacct');

        // 3. Fetch leaves, shift changes and timesheets for today
        $leaves = AppLeave::whereIn('idacct', $employeeIds)
            ->where('date', $today)
            ->get()
            ->keyBy('idacct');

        $shiftChanges = AppChangeShift::whereIn('idacct', $employeeIds)
            ->where('date', $today)
            ->get()
            ->keyBy('idacct');

        $timesheets = Timesheet::whereIn('idacct', $employeeIds)
            ->where('date', $today)
            ->get()
            ->keyBy('idacct');

        $daysOfWeekMap = [
            0 => 'shiftsun',
            1 => 'shiftmon',
            2 => 'shifttue',
            3 => 'shiftwed',
            4 => 'shiftthu',
            5 => 'shiftfri',
            6 => 'shiftsat',
        ];
        $dayIndex = Carbon::parse($today)->dayOfWeek;
        $field = $daysOfWeekMap[$dayIndex];

        $activeSchedules = 0;
        $workingCount = 0;
        $leaveCount = 0;
        $restCount = 0;

        foreach ($employees as $emp) {
            $idacct = $emp->id;
            $shiftId = null;
            $isLeave = false;
            $isCS = false;

            // 1. Approved Leave
            if ($leaves->has($idacct) && $leaves->get($idacct)->status == 1) {
                $isLeave = true;
            }

            // 2. Approved CS override
            if (!$isLeave && $shiftChanges->has($idacct) && $shiftChanges->get($idacct)->status == 1) {
                $shiftId = $shiftChanges->get($idacct)->newshiftid;
                $isCS = true;
            }

            // 3. Timesheet
            if (!$isLeave && !$isCS && $timesheets->has($idacct)) {
                $shiftId = $timesheets->get($idacct)->idshift;
            }

            // 4. Default job
            if (!$isLeave && !$isCS && !$shiftId && $accountJobs->has($idacct)) {
                $shiftId = $accountJobs->get($idacct)->$field;
            }

            if ($isLeave) {
                $leaveCount++;
            } elseif ($shiftId) {
                $s = $shifts->get($shiftId);
                $isRest = ($shiftId == 1 || ($s && stripos($s->type, 'Rest') !== false));
                if ($isRest) {
                    $restCount++;
                } else {
                    $workingCount++;
                    $activeSchedules++;
                }
            }
        }

        $activeCount = $workingCount + $leaveCount;
        $coverageRate = $activeCount > 0 ? round(($workingCount / $activeCount) * 100) : 100;

        // Pending swaps (all pending AppChangeShift in system)
        $pendingSwaps = AppChangeShift::where('status', 0)->count();

        return [
            'success' => true,
            'data' => [
                'activeSchedules' => $activeSchedules,
                'coverageRate' => $coverageRate . '%',
                'pendingSwaps' => $pendingSwaps,
                'nextPublish' => '08:00 AM'
            ]
        ];
    }
}
