<?php

namespace App\Queries\Shift;

use App\Queries\Query;
use App\Queries\Shared\OrgOptionsQuery;
use App\Models\AccountDetailVW;
use App\Models\Shift;
use App\Models\AccountJob;
use App\Models\AppChangeShift;
use App\Models\Timesheet;
use App\Models\AppLeave;
use Carbon\Carbon;

class GetCalendarScheduleQuery extends Query
{
    public static function execute($params = [])
    {
        // 1. Determine date range (current month as fallback per spec §4)
        $startDate = $params['startDate'] ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate   = $params['endDate']   ?? Carbon::now()->endOfMonth()->toDateString();

        // 2. Fetch active employees matching filters
        $employeesQuery = AccountDetailVW::query()
            ->where('vw_accounts_details.status', 1);

        if (empty($params['search'])) {
            $employeesQuery->where('vw_accounts_details.id', '!=', 1);
        } else {
            $search = $params['search'];
            $employeesQuery->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }

        if (!empty($params['department']) && $params['department'] !== 'All' && $params['department'] !== 'all') {
            $employeesQuery->where('vw_accounts_details.unit', $params['department']);
        }

        $employees   = $employeesQuery->get();
        $employeeIds = $employees->pluck('id')->toArray();

        // 3. Batch-load scheduling data to prevent N+1
        $shifts = Shift::all()->keyBy('id');

        $accountJobs = AccountJob::whereIn('idacct', $employeeIds)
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

        // 4. Generate date range
        $periodDates = [];
        $start       = Carbon::parse($startDate);
        $end         = Carbon::parse($endDate);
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

        // 5. Build daily summaries using shared shift-resolution helper
        $scheduleDays = [];
        foreach ($periodDates as $dateStr) {
            $carbonDate = Carbon::parse($dateStr);
            $dayOfWeek  = $carbonDate->dayOfWeek;
            $field      = $daysOfWeekMap[$dayOfWeek];

            $dailyLeaves = isset($leaves[$dateStr])       ? $leaves[$dateStr]->keyBy('idacct')       : collect();
            $dailyCS     = isset($shiftChanges[$dateStr]) ? $shiftChanges[$dateStr]->keyBy('idacct') : collect();
            $dailyTS     = isset($timesheets[$dateStr])   ? $timesheets[$dateStr]->keyBy('idacct')   : collect();

            $resolved = ResolveDailyShiftAssignments::forEmployees(
                $employeeIds,
                $field,
                $shifts,
                $accountJobs,
                $dailyLeaves,
                $dailyCS,
                $dailyTS
            );

            $shiftCounts  = [];
            $workingCount = 0;
            $leaveCount   = 0;
            $restCount    = 0;

            foreach ($resolved as $row) {
                if ($row['isLeave']) {
                    $leaveCount++;
                } elseif ($row['isRest']) {
                    $restCount++;
                } else {
                    $workingCount++;
                    $shiftName              = $row['resolvedShift']->type;
                    $shiftCounts[$shiftName] = ($shiftCounts[$shiftName] ?? 0) + 1;
                }
            }

            // Find the dominant shift for this day
            $primaryShiftName  = 'Rest Day';
            $primaryShiftCount = $restCount;
            $primaryShiftColor = 'slate';

            if (!empty($shiftCounts)) {
                arsort($shiftCounts);
                $primaryShiftName  = key($shiftCounts);
                $primaryShiftCount = current($shiftCounts);
                $shiftObj          = Shift::where('type', $primaryShiftName)->first();
                $primaryShiftColor = $shiftObj ? ($shiftObj->color ?? 'emerald') : 'emerald';
            }

            $activeCount     = $workingCount + $leaveCount;
            $coveragePercent = $activeCount > 0 ? round(($workingCount / $activeCount) * 100) : 100;

            $scheduleDays[] = [
                'date'      => $dateStr,
                'label'     => $carbonDate->format('D'),
                'day'       => $carbonDate->format('d'),
                'shift'     => $primaryShiftName,
                'coverage'  => $coveragePercent . '%',
                'count'     => $primaryShiftCount,
                'highlight' => $dateStr === Carbon::now()->toDateString(),
                'color'     => $primaryShiftColor,
            ];
        }

        // 6. Build individual assignment list — status returned as raw int (Decision 3)
        $assignmentsQuery = AppChangeShift::query()
            ->join('vw_accounts_details', 'app_shift.idacct', '=', 'vw_accounts_details.id')
            ->join('shift', 'app_shift.newshiftid', '=', 'shift.id')
            ->whereBetween('app_shift.date', [$startDate, $endDate])
            ->where('vw_accounts_details.status', 1);

        if (!empty($params['search'])) {
            $search = $params['search'];
            $assignmentsQuery->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }

        if (!empty($params['department']) && $params['department'] !== 'All' && $params['department'] !== 'all') {
            $assignmentsQuery->where('vw_accounts_details.unit', $params['department']);
        }

        $assignments = $assignmentsQuery
            ->select(
                'app_shift.id',
                'vw_accounts_details.fullname as employee',
                'vw_accounts_details.position as role',
                'shift.type as shift',
                'app_shift.date',
                'app_shift.status'  // raw int: 0=Pending, 1=Approved, 2=Disapproved
            )
            ->orderBy('app_shift.date', 'asc')
            ->get()
            ->map(fn ($item) => [
                'id'       => $item->id,
                'employee' => $item->employee,
                'role'     => $item->role,
                'shift'    => $item->shift,
                'date'     => $item->date,
                'status'   => (int) $item->status,  // raw int — no string vocabulary
            ]);

        // 7. Build Calendar Setup Matrix matching legacy system table (Shift Profiles with Sun - Sat breakdown)
        $shiftsList = Shift::where('status', 1)->orderBy('id', 'asc')->get();

        $matrix = $shiftsList->map(function ($s) {
            $formattedTime = ($s->stime && $s->ftime)
                ? date('g:iA', strtotime($s->stime)) . ' - ' . date('g:iA', strtotime($s->ftime))
                : '';
            $nameStr = $formattedTime ? "{$s->type} {$formattedTime}" : $s->type;
            
            $isRest = (stripos($s->type, 'Rest') !== false || stripos($s->code ?? '', 'REST') !== false);
            $workShiftStr = $isRest ? 'Rest Day' : $nameStr;

            return [
                'id'       => $s->id,
                'name'     => $nameStr,
                'code'     => $s->code ?? "SF-{$s->id}",
                'sunShift' => 'Rest Day',
                'monShift' => $workShiftStr,
                'tueShift' => $workShiftStr,
                'wedShift' => $workShiftStr,
                'thuShift' => $workShiftStr,
                'friShift' => $workShiftStr,
                'satShift' => $workShiftStr,
            ];
        });

        // Filter matrix by search if search param is provided
        if (!empty($params['search'])) {
            $search = strtolower($params['search']);
            $matrix = $matrix->filter(function ($row) use ($search) {
                return str_contains(strtolower($row['name']), $search) || str_contains(strtolower($row['code']), $search);
            })->values();
        }

        return [
            'success' => true,
            'data'    => [
                'days'        => $scheduleDays,
                'assignments' => $assignments,
                'departments' => OrgOptionsQuery::departments(),  // Decision 4
                'matrix'      => $matrix,
            ],
        ];
    }
}
