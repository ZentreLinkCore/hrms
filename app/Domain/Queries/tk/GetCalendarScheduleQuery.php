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

class GetCalendarScheduleQuery extends Query
{
    public static function execute($params = [])
    {
        // 1. Determine date range
        $startDate = $params['startDate'] ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $params['endDate'] ?? Carbon::now()->endOfMonth()->toDateString();

        // 2. Fetch active employees matching filters
        $employeesQuery = AccountDetailVW::query()
            ->where('vw_accounts_details.status', 1)
            ->where('vw_accounts_details.id', '!=', 1);

        if (!empty($params['search'])) {
            $search = $params['search'];
            $employeesQuery->where(function($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }

        if (!empty($params['department']) && $params['department'] !== 'All') {
            $employeesQuery->where('vw_accounts_details.unit', $params['department']);
        }

        $employees = $employeesQuery->get();
        $employeeIds = $employees->pluck('id')->toArray();

        // 3. Batch query scheduling data to prevent N+1 performance bottlenecks
        $shifts = Shift::all()->keyBy('id');

        $accountJobs = AccountJob::whereIn('idacct', $employeeIds)
            ->leftJoin('shift', 'accountjob.wshift', '=', 'shift.id')
            ->select('accountjob.idacct', 'shift.*')
            ->get()
            ->keyBy('idacct');

        $leaves = AppLeave::whereIn('idacct', $employeeIds)
            ->where('status', 1) // Approved leaves only
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->groupBy('date');

        $shiftChanges = AppChangeShift::whereIn('idacct', $employeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->groupBy('date');

        $timesheets = Timesheet::whereIn('idacct', $employeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->groupBy('date');

        // 4. Generate dates array
        $periodDates = [];
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $periodDates[] = $date->format('Y-m-d');
        }

        $daysOfWeekMap = [
            0 => 'shiftsun',
            1 => 'shiftmon',
            2 => 'shifttue',
            3 => 'shiftwed',
            4 => 'shiftthu',
            5 => 'shiftfri',
            6 => 'shiftsat',
        ];

        // 5. Build daily summaries (scheduleDays)
        $scheduleDays = [];
        foreach ($periodDates as $dateStr) {
            $carbonDate = Carbon::parse($dateStr);
            $dayOfWeek = $carbonDate->dayOfWeek;
            $field = $daysOfWeekMap[$dayOfWeek];

            $dailyLeaves = isset($leaves[$dateStr]) ? $leaves[$dateStr]->keyBy('idacct') : collect();
            $dailyCS = isset($shiftChanges[$dateStr]) ? $shiftChanges[$dateStr]->keyBy('idacct') : collect();
            $dailyTimesheets = isset($timesheets[$dateStr]) ? $timesheets[$dateStr]->keyBy('idacct') : collect();

            $shiftCounts = [];
            $workingCount = 0;
            $leaveCount = 0;
            $restCount = 0;

            foreach ($employees as $emp) {
                $idacct = $emp->id;
                $resolvedShift = null;
                $isRest = false;
                $isLeave = false;

                // Priority 1: Leaves
                if ($dailyLeaves->has($idacct)) {
                    $isLeave = true;
                    $leaveCount++;
                }

                // Priority 2: Shift change
                if (!$isLeave && $dailyCS->has($idacct)) {
                    $change = $dailyCS->get($idacct);
                    // Only count as override if it's approved (status = 1)
                    if ($change->status == 1) {
                        $s = $shifts->get($change->newshiftid);
                        if ($s) {
                            $resolvedShift = $s;
                        }
                    }
                }

                // Priority 3: Timesheet
                if (!$isLeave && !$resolvedShift && $dailyTimesheets->has($idacct)) {
                    $ts = $dailyTimesheets->get($idacct);
                    if ($ts->idshift) {
                        $s = $shifts->get($ts->idshift);
                        if ($s) {
                            $resolvedShift = $s;
                        }
                    }
                }

                // Priority 4: Default job template
                if (!$isLeave && !$resolvedShift && $accountJobs->has($idacct)) {
                    $job = $accountJobs->get($idacct);
                    $shiftId = $job->$field;
                    if ($shiftId) {
                        $s = $shifts->get($shiftId);
                        if ($s) {
                            $resolvedShift = $s;
                        }
                    }
                }

                if (!$isLeave) {
                    if ($resolvedShift) {
                        $isRest = ($resolvedShift->id == 1 || stripos($resolvedShift->type, 'Rest') !== false);
                        if ($isRest) {
                            $restCount++;
                        } else {
                            $workingCount++;
                            $shiftName = $resolvedShift->type;
                            $shiftCounts[$shiftName] = ($shiftCounts[$shiftName] ?? 0) + 1;
                        }
                    } else {
                        // Default to rest day if no shift can be resolved
                        $restCount++;
                    }
                }
            }

            // Find primary shift
            $primaryShiftName = 'Rest Day';
            $primaryShiftCount = $restCount;
            $primaryShiftColor = 'slate';

            if (!empty($shiftCounts)) {
                arsort($shiftCounts);
                $primaryShiftName = key($shiftCounts);
                $primaryShiftCount = current($shiftCounts);

                // Find the color of this shift
                $shiftObj = Shift::where('type', $primaryShiftName)->first();
                $primaryShiftColor = $shiftObj ? ($shiftObj->color ?? 'emerald') : 'emerald';
            }

            $activeCount = $workingCount + $leaveCount;
            $coveragePercent = $activeCount > 0 ? round(($workingCount / $activeCount) * 100) : 100;

            $scheduleDays[] = [
                'date' => $dateStr,
                'label' => $carbonDate->format('D'),
                'day' => $carbonDate->format('d'),
                'shift' => $primaryShiftName,
                'coverage' => $coveragePercent . '%',
                'count' => $primaryShiftCount,
                'highlight' => $dateStr === Carbon::now()->toDateString(),
                'color' => $primaryShiftColor
            ];
        }

        // 6. Build assignments (individual shift change requests)
        $assignmentsQuery = AppChangeShift::query()
            ->join('vw_accounts_details', 'app_shift.idacct', '=', 'vw_accounts_details.id')
            ->join('shift', 'app_shift.newshiftid', '=', 'shift.id')
            ->whereBetween('app_shift.date', [$startDate, $endDate])
            ->where('vw_accounts_details.status', 1);

        if (!empty($params['search'])) {
            $search = $params['search'];
            $assignmentsQuery->where(function($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }

        if (!empty($params['department']) && $params['department'] !== 'All') {
            $assignmentsQuery->where('vw_accounts_details.unit', $params['department']);
        }

        $assignments = $assignmentsQuery->select(
                'app_shift.id',
                'vw_accounts_details.fullname as employee',
                'vw_accounts_details.position as role',
                'shift.type as shift',
                'app_shift.date',
                'app_shift.status'
            )
            ->orderBy('app_shift.date', 'asc')
            ->get()
            ->map(function($item) {
                $statusStr = 'pending';
                if ($item->status == 1) {
                    $statusStr = 'confirmed';
                } elseif ($item->status == 2) {
                    $statusStr = 'review';
                }
                return [
                    'id' => $item->id,
                    'employee' => $item->employee,
                    'role' => $item->role,
                    'shift' => $item->shift,
                    'date' => $item->date,
                    'status' => $statusStr
                ];
            });

        return [
            'success' => true,
            'data' => [
                'days' => $scheduleDays,
                'assignments' => $assignments
            ]
        ];
    }
}
