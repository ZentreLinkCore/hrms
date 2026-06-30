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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GetDutyRosterQuery extends Query
{
    public static function execute($params = [])
    {
        // 1. Determine date range (default to June 2026 mock data range if not supplied)
        $startDate = $params['startDate'] ?? '2026-06-01';
        $endDate = $params['endDate'] ?? '2026-06-30';

        // 2. Fetch active employees (excluding administrative/softdev test accounts)
        $employeesQuery = AccountDetailVW::query()
            ->where('vw_accounts_details.id', '!=', 1)
            ->where('vw_accounts_details.status', 1);

        if (!empty($params['team_only'])) {
            $userId = Auth::id();
            $managedUnitIds = DB::table('units')
                ->where('idhead', $userId)
                ->where('status', 1)
                ->pluck('id')
                ->toArray();
            if (!empty($managedUnitIds)) {
                $employeesQuery->whereIn('vw_accounts_details.unit_id', $managedUnitIds);
            }
        }

        if (!empty($params['search'])) {
            $search = $params['search'];
            $employeesQuery->where(function($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }

        if (!empty($params['department']) && $params['department'] !== 'all') {
            $employeesQuery->where('vw_accounts_details.unit', $params['department']);
        }

        $entries = isset($params['entries']) ? (int) $params['entries'] : 10;

        if ($entries === -1) {
            $employees = $employeesQuery->orderBy('vw_accounts_details.fullname', 'asc')->get();
            $currentPage = 1;
            $lastPage = 1;
            $total = count($employees);
            $perPage = $total;
        } else {
            $paginated = $employeesQuery->orderBy('vw_accounts_details.fullname', 'asc')->paginate($entries);
            $employees = collect($paginated->items());
            $currentPage = $paginated->currentPage();
            $lastPage = $paginated->lastPage();
            $total = $paginated->total();
            $perPage = $paginated->perPage();
        }
        $employeeIds = $employees->pluck('id')->toArray();

        // 3. Map employees to frontend expectations
        $formattedEmployees = [];
        foreach ($employees as $emp) {
            $formattedEmployees[] = [
                'id' => $emp->empid, // UI matches employeeId by empid string
                'db_id' => $emp->id,
                'empid' => $emp->empid,
                'name' => $emp->fullname,
                'avatar' => $emp->profile ?? '',
                'department' => $emp->unit ?? '',
                'position' => $emp->position ?? '',
                'location' => $emp->site ?? 'Main Office',
            ];
        }

        // 4. Batch query scheduling data to prevent N+1 performance bottlenecks
        $shifts = Shift::all()->keyBy('id');

        $accountJobs = AccountJob::whereIn('idacct', $employeeIds)
            ->leftJoin('shift', 'accountjob.wshift', '=', 'shift.id')
            ->select('accountjob.idacct', 'shift.*')
            ->get()
            ->keyBy('idacct');

        $shiftChanges = AppChangeShift::whereIn('idacct', $employeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->groupBy('idacct');

        $timesheets = Timesheet::whereIn('idacct', $employeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->groupBy('idacct');

        $leaves = AppLeave::whereIn('idacct', $employeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->groupBy('idacct');

        // 5. Generate dates array
        $periodDates = [];
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $periodDates[] = $date->format('Y-m-d');
        }

        // 6. Build the roster schedule mapping
        $roster = [];
        $daysOfWeekMap = [
            0 => 'shiftsun',
            1 => 'shiftmon',
            2 => 'shifttue',
            3 => 'shiftwed',
            4 => 'shiftthu',
            5 => 'shiftfri',
            6 => 'shiftsat',
        ];

        foreach ($employees as $emp) {
            $empRoster = [];
            $empId = $emp->id;
            $empEmpid = $emp->empid;

            // Get specific collections
            $empJob = $accountJobs->get($empId);
            $empChanges = $shiftChanges->get($empId, collect())->keyBy('date');
            $empTimesheets = $timesheets->get($empId, collect())->keyBy('date');
            $empLeaves = $leaves->get($empId, collect())->keyBy('date');

            foreach ($periodDates as $dateStr) {
                $shiftDetails = null;

                // Priority 1: Approved/Pending Leaves
                $leave = $empLeaves->get($dateStr);
                if ($leave) {
                    $statusStr = $leave->status == 1 ? 'Leave' : ($leave->status == 2 ? 'Disapproved' : 'Pending');
                    $shiftDetails = [
                        'shiftName' => 'On Leave',
                        'shiftCode' => 'LEAV',
                        'timeRange' => 'Off Duty',
                        'location' => $emp->site ?? 'Main Office',
                        'status' => $statusStr,
                        'supervisor' => 'HR Department',
                        'notes' => $leave->remarks ?? 'Approved Leave',
                        'history' => [
                            ['date' => $leave->created_at->format('Y-m-d'), 'user' => 'System', 'action' => 'Leave Application Lodged']
                        ]
                    ];
                }

                // Priority 2: Shift Change Request overrides (approved or pending)
                if (!$shiftDetails) {
                    $change = $empChanges->get($dateStr);
                    if ($change) {
                        $s = $shifts->get($change->newshiftid);
                        if ($s) {
                            $statusStr = $change->status == 1 ? 'Approved' : ($change->status == 2 ? 'Disapproved' : 'Pending');
                            $shiftDetails = self::mapShiftToRoster($s, $statusStr, $change->remarks ?? 'Shift Change Applied', $change->created_at ? $change->created_at->format('Y-m-d') : null);
                        }
                    }
                }

                // Priority 3: Actual Timesheet Shift Assignment
                if (!$shiftDetails) {
                    $ts = $empTimesheets->get($dateStr);
                    if ($ts && $ts->idshift) {
                        $s = $shifts->get($ts->idshift);
                        if ($s) {
                            $shiftDetails = self::mapShiftToRoster($s, 'Approved', 'Timesheet schedule record');
                        }
                    }
                }

                // Priority 4: Weekly Template Fallback
                if (!$shiftDetails && $empJob) {
                    $dayIndex = Carbon::parse($dateStr)->dayOfWeek;
                    $field = $daysOfWeekMap[$dayIndex];
                    $shiftId = $empJob->$field;
                    
                    if ($shiftId) {
                        $s = $shifts->get($shiftId);
                        if ($s) {
                            $statusStr = $s->id == 1 ? 'Rest Day' : 'Scheduled';
                            $shiftDetails = self::mapShiftToRoster($s, $statusStr, 'Assigned default template schedule');
                        }
                    }
                }

                $empRoster[$dateStr] = $shiftDetails;
            }

            $roster[$empEmpid] = $empRoster;
        }

        return [
            'employees' => $formattedEmployees,
            'roster' => $roster,
            'pagination' => [
                'current_page' => $currentPage,
                'last_page' => $lastPage,
                'total' => $total,
                'per_page' => $perPage,
            ]
        ];
    }

    private static function mapShiftToRoster($shift, $status, $notes = '', $createdAt = null)
    {
        $isRest = ($shift->id == 1 || stripos($shift->type, 'Rest') !== false);
        $isWfh = (stripos($shift->type, 'WFH') !== false || stripos($shift->type, 'Work From Home') !== false);

        if ($isRest) {
            return [
                'shiftName' => 'Rest Day',
                'shiftCode' => 'REST',
                'timeRange' => 'Off Duty',
                'location' => 'Off Duty',
                'status' => 'Rest Day',
                'supervisor' => 'System',
                'notes' => 'Weekly Rest Day',
                'history' => [
                    ['date' => $createdAt ?? '2026-05-25', 'user' => 'System Auto', 'action' => 'Assigned default template schedule']
                ]
            ];
        }

        $timeRange = '08:00 AM - 05:00 PM';
        if ($shift->stime && $shift->ftime) {
            $timeRange = Carbon::parse($shift->stime)->format('h:i A') . ' - ' . Carbon::parse($shift->ftime)->format('h:i A');
        }

        $shiftCode = 'MORN';
        if ($isWfh) {
            $shiftCode = 'WFH';
        } else if ($shift->stime) {
            $hour = (int) Carbon::parse($shift->stime)->format('H');
            if ($hour >= 18 || $hour < 5) {
                $shiftCode = 'NGHT';
            }
        }

        return [
            'shiftName' => $shift->type,
            'shiftCode' => $shiftCode,
            'timeRange' => $timeRange,
            'location' => $isWfh ? 'Remote' : 'Main Office',
            'status' => $status,
            'supervisor' => 'James Harrison',
            'notes' => $notes,
            'history' => [
                ['date' => $createdAt ?? '2026-05-25', 'user' => 'System Auto', 'action' => $notes]
            ]
        ];
    }
}
