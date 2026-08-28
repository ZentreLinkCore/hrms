<?php

namespace App\Queries\Shift;

use App\Queries\Query;
use App\Queries\Team\GetManagedEmployeesQuery;
use App\Models\AccountDetailVW;
use App\Models\Shift;
use App\Models\AccountJob;
use App\Models\AppChangeShift;
use App\Models\RosterDraft;
use App\Models\Timesheet;
use App\Models\AppLeave;
use App\Models\PayPeriod;
use App\Models\RosterUnitLock;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GetDutyRosterQuery extends Query
{
    public static function execute($params = [])
    {
        // 1. Determine date range (defaults to current week Sunday–Saturday if not supplied)
        $startDate = $params['startDate'] ?? Carbon::now()->startOfWeek(Carbon::SUNDAY)->format('Y-m-d');
        $endDate   = $params['endDate'] ?? Carbon::now()->endOfWeek(Carbon::SATURDAY)->format('Y-m-d');

        // 2. Fetch active employees (excluding administrative/softdev test accounts)
        $employeesQuery = AccountDetailVW::query()
            ->where('vw_accounts_details.id', '!=', 1)
            ->where('vw_accounts_details.status', 1);

        if (!empty($params['team_only'])) {
            $userId = Auth::id();

            // Units directly headed by this user plus every descendant unit.
            $allManagedUnitIds = GetManagedEmployeesQuery::managedUnitIds((int) $userId);

            $employeesQuery->whereIn('vw_accounts_details.unit_id', $allManagedUnitIds);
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
            $deptId = (int) $params['department'];

            // Recursively collect the selected unit + all its descendants (AC-39)
            $allUnitsForDept = DB::table('units')
                ->where('status', 1)
                ->select('id', 'idunder')
                ->get();

            $unitsMap = [];
            foreach ($allUnitsForDept as $u) {
                $pId = $u->idunder ? (int) $u->idunder : 0;
                $unitsMap[$pId][] = (int) $u->id;
            }

            $deptUnitIds = [];
            $queue = [$deptId];

            while (!empty($queue)) {
                $current = array_shift($queue);
                $deptUnitIds[] = $current;
                if (!empty($unitsMap[$current])) {
                    foreach ($unitsMap[$current] as $childId) {
                        if (!in_array($childId, $deptUnitIds) && !in_array($childId, $queue)) {
                            $queue[] = $childId;
                        }
                    }
                }
            }

            $employeesQuery->whereIn('vw_accounts_details.unit_id', $deptUnitIds);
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

        // Resolve pay periods covering this date range and unit locks
        $payPeriods = PayPeriod::where('period_start', '<=', $endDate)
            ->where('period_end', '>=', $startDate)
            ->get();
        $targetPeriod = $payPeriods->firstWhere('period_start', $startDate) 
            ?? $payPeriods->firstWhere('period_end', $endDate) 
            ?? $payPeriods->first();
        $payPeriodIds = $targetPeriod ? [$targetPeriod->id] : $payPeriods->pluck('id')->toArray();
        $isAnyPeriodClosed = $targetPeriod ? ((int)$targetPeriod->tk_process_status === 1) : false;

        $lockedUnitIds = RosterUnitLock::whereIn('idpayperiod', $payPeriodIds)
            ->where('is_locked', 1)
            ->pluck('idunit')
            ->toArray();

        $allUnits = Unit::where('status', 1)->select('id', 'idunder')->get()->keyBy('id');
        $isUnitLocked = function($unitId) use ($lockedUnitIds, $allUnits, $isAnyPeriodClosed) {
            if ($isAnyPeriodClosed) return true;
            if (!$unitId) return false;
            $curr = (int) $unitId;
            while ($curr) {
                if (in_array($curr, $lockedUnitIds)) return true;
                $unitObj = $allUnits->get($curr);
                $curr = ($unitObj && $unitObj->idunder != $curr && $unitObj->idunder) ? (int)$unitObj->idunder : null;
            }
            return false;
        };

        // 3. Map employees to frontend expectations
        $formattedEmployees = [];
        foreach ($employees as $emp) {
            $formattedEmployees[] = [
                'id'         => (int) $emp->id,
                'db_id'      => (int) $emp->id,
                'empid'      => $emp->empid,
                'fullname'   => $emp->fullname,
                'name'       => $emp->fullname,
                'avatar'     => $emp->profile ?? '',
                'unit_id'    => $emp->unit_id ? (int) $emp->unit_id : null,
                'department' => $emp->unit ?? '',
                'position'   => $emp->position ?? '',
                'location'   => (is_string($emp->site) && !is_numeric($emp->site) && $emp->site) ? $emp->site : 'Main Office',
                'is_locked'  => $isUnitLocked($emp->unit_id),
            ];
        }

        // 4. Batch query scheduling data to prevent N+1 performance bottlenecks
        $shifts = Shift::all()->keyBy('id');

        $accountJobs = AccountJob::whereIn('idacct', $employeeIds)
            ->select('accountjob.*')
            ->get()
            ->keyBy('idacct');

        // Drafts from roster_draft (manager workspace — not yet in app_shift)
        $rosterDrafts = RosterDraft::whereIn('idacct', $employeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->groupBy('idacct');

        // Approved/Pending from app_shift (skip status=3 Draft — now in roster_draft)
        $shiftChanges = AppChangeShift::whereIn('idacct', $employeeIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->whereIn('status', [0, 1]) // Pending, Approved only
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
            $empLocked = $isUnitLocked($emp->unit_id);

            // Get specific collections
            $empJob        = $accountJobs->get($empId);
            $empDrafts     = $rosterDrafts->get($empId, collect())->keyBy('date');
            $empChanges    = $shiftChanges->get($empId, collect())->keyBy('date');
            $empTimesheets = $timesheets->get($empId, collect())->keyBy('date');
            $empLeaves     = $leaves->get($empId, collect())->keyBy('date');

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
                        'location' => 'On Leave',
                        'status' => $statusStr,
                        'supervisor' => 'HR Department',
                        'notes' => $leave->remarks ?? 'Approved Leave',
                        'history' => [
                            ['date' => $leave->created_at ? $leave->created_at->format('Y-m-d') : $dateStr, 'user' => 'System', 'action' => 'Leave Application Lodged']
                        ]
                    ];
                }

                // Priority 2: Manager draft (roster_draft — not yet submitted)
                if (!$shiftDetails) {
                    $draft = $empDrafts->get($dateStr);
                    if ($draft) {
                        $s = $shifts->get($draft->newshiftid);
                        if ($s) {
                            $shiftDetails = self::mapShiftToRoster($s, 'Draft', $draft->remarks ?? 'Roster Draft', $draft->created_at ? $draft->created_at->format('Y-m-d') : null);
                        }
                    }
                }

                // Priority 3: app_shift — Pending (0) or Approved (1)
                if (!$shiftDetails) {
                    $change = $empChanges->get($dateStr);
                    if ($change) {
                        $s = $shifts->get($change->newshiftid);
                        if ($s) {
                            $statusStr = $change->status == 1 ? 'Approved' : 'Pending';
                            $shiftDetails = self::mapShiftToRoster($s, $statusStr, $change->remarks ?? 'Shift Change Applied', $change->created_at ? $change->created_at->format('Y-m-d') : null);
                        }
                    }
                }

                // Priority 4: Actual Timesheet Shift Assignment
                if (!$shiftDetails) {
                    $ts = $empTimesheets->get($dateStr);
                    if ($ts && $ts->idshift) {
                        $s = $shifts->get($ts->idshift);
                        if ($s) {
                            $shiftDetails = self::mapShiftToRoster($s, 'Approved', 'Timesheet schedule record');
                        }
                    }
                }

                // Priority 5: Weekly Template Fallback & Standard Schedule
                if (!$shiftDetails) {
                    $dayIndex = Carbon::parse($dateStr)->dayOfWeek;
                    $field = $daysOfWeekMap[$dayIndex] ?? 'shiftmon';
                    $isWeekend = ($dayIndex === 0 || $dayIndex === 6);

                    $shiftId = null;
                    if ($empJob) {
                        if ($isWeekend) {
                            // Weekends (Sat/Sun): Only use explicit weekend shift, otherwise default to Rest Day (1)
                            $shiftId = $empJob->$field ?? 1;
                        } else {
                            // Workdays (Mon-Fri): Use weekday shift, or fallback to default wshift, or first work shift
                            $shiftId = $empJob->$field ?? $empJob->wshift ?? null;
                            if (!$shiftId || $shiftId == 0) {
                                $defaultWorkShift = $shifts->first(fn($s) => $s->id != 1 && stripos($s->type, 'Rest') === false);
                                $shiftId = $defaultWorkShift ? $defaultWorkShift->id : 2;
                            }
                        }
                    } else {
                        $shiftId = $isWeekend ? 1 : 2;
                    }

                    if ($shiftId) {
                        $s = $shifts->get($shiftId);
                        if (!$s && $shiftId != 1) {
                            $s = $shifts->first(fn($shift) => $shift->id != 1);
                        }
                        if ($s) {
                            $isRest = ($s->id == 1 || stripos($s->type, 'Rest') !== false);
                            $statusStr = $isRest ? 'Rest Day' : 'Scheduled';
                            $shiftDetails = self::mapShiftToRoster($s, $statusStr, 'Assigned default template schedule');
                        }
                    }

                    // Fallback to Rest Day if still null
                    if (!$shiftDetails) {
                        $shiftDetails = [
                            'shiftName' => 'Rest Day',
                            'shiftCode' => 'REST',
                            'timeRange' => 'Off Duty',
                            'location' => 'Off Duty',
                            'status' => 'Rest Day',
                            'supervisor' => 'System',
                            'notes' => 'Weekly Rest Day',
                            'history' => [
                                ['date' => $dateStr, 'user' => 'System Auto', 'action' => 'Assigned default schedule']
                            ]
                        ];
                    }
                }

                if ($shiftDetails) {
                    $shiftDetails['is_locked'] = $empLocked;
                }

                $empRoster[$dateStr] = $shiftDetails;
            }

            if (!empty($empEmpid)) {
                $roster[$empEmpid] = $empRoster;
            }
            if (!empty($empId)) {
                $roster[$empId] = $empRoster;
            }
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
