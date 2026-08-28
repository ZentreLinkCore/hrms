<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use App\Queries\Team\GetManagedEmployeesQuery;
use Illuminate\Http\Request;
use App\Queries\Shift\GetDutyRosterQuery;
use App\Handlers\Shift\SaveShiftAssignmentHandler;
use App\Handlers\Shift\SwapShiftHandler;
use App\Handlers\Shift\SubmitDutyRosterHandler;
use App\Handlers\Shift\SaveBulkRosterHandler;
use App\Actions\Shift\ParseRosterFileAction;
use App\Models\Shift;
use App\Models\AppChangeShift;
use App\Models\RosterDraft;
use App\Models\Timesheet;
use App\Models\AccountDetailVW;
use App\Models\AppLeave;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DutyRosterController extends Controller
{
    /**
     * Get Duty Roster Grid and Employees
     */
    public function index(Request $request)
    {
        try {
            $data = GetDutyRosterQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving duty roster: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get Daily Summary Metrics
     */
    public function metrics(Request $request)
    {
        try {
            $targetDate = $request->input('date', Carbon::today()->format('Y-m-d'));

            $employeesQuery = AccountDetailVW::where('vw_accounts_details.id', '!=', 1)
                ->where('vw_accounts_details.status', 1);

            if ($request->input('team_only')) {
                $userId = Auth::id();

                // Units directly headed by this user plus every descendant unit.
                $allManagedUnitIds = GetManagedEmployeesQuery::managedUnitIds((int) $userId);

                $employeesQuery->whereIn('vw_accounts_details.unit_id', $allManagedUnitIds);
            }


            $employees = $employeesQuery->get();
            $employeeIds = $employees->pluck('id')->toArray();

            // Load roster data batch for calculations on this single date
            $shifts = Shift::all()->keyBy('id');
            
            $timesheets = Timesheet::whereIn('idacct', $employeeIds)
                ->where('date', $targetDate)
                ->get()
                ->keyBy('idacct');

            $shiftChanges = AppChangeShift::whereIn('idacct', $employeeIds)
                ->where('date', $targetDate)
                ->get()
                ->keyBy('idacct');

            $leaves = AppLeave::whereIn('idacct', $employeeIds)
                ->where('date', $targetDate)
                ->get()
                ->keyBy('idacct');

            $defaultJobs = \App\Models\AccountJob::whereIn('idacct', $employeeIds)
                ->leftJoin('shift', 'accountjob.wshift', '=', 'shift.id')
                ->select('accountjob.idacct', 'shift.*')
                ->get()
                ->keyBy('idacct');

            $totalScheduled = 0;
            $workingToday = 0;
            $onLeave = 0;
            $restDay = 0;
            $missingSchedule = 0;
            $openShifts = 4; // Simulated open shift vacancies

            $dayOfWeek = Carbon::parse($targetDate)->format('l');
            $daysOfWeekMap = [
                'Sunday' => 'shiftsun',
                'Monday' => 'shiftmon',
                'Tuesday' => 'shifttue',
                'Wednesday' => 'shiftwed',
                'Thursday' => 'shiftthu',
                'Friday' => 'shiftfri',
                'Saturday' => 'shiftsat',
            ];
            $field = $daysOfWeekMap[$dayOfWeek] ?? 'shiftmon';

            foreach ($employees as $emp) {
                $idacct = $emp->id;
                $shiftId = null;
                $isLeave = false;
                $isApprovedCS = false;

                // Priority 1: Check leaves
                if ($leaves->has($idacct)) {
                    $leave = $leaves->get($idacct);
                    if ($leave->status == 1) {
                        $isLeave = true;
                    }
                }

                // Priority 2: Check change shift override
                if (!$isLeave && $shiftChanges->has($idacct)) {
                    $change = $shiftChanges->get($idacct);
                    if ($change->status == 1) {
                        $shiftId = $change->newshiftid;
                        $isApprovedCS = true;
                    }
                }

                // Priority 3: Check timesheet
                if (!$isLeave && !$isApprovedCS && $timesheets->has($idacct)) {
                    $ts = $timesheets->get($idacct);
                    if ($ts->idshift) {
                        $shiftId = $ts->idshift;
                    }
                }

                // Priority 4: Default weekly schedule
                if (!$isLeave && !$isApprovedCS && !$shiftId && $defaultJobs->has($idacct)) {
                    $job = $defaultJobs->get($idacct);
                    $shiftId = $job->$field;
                }

                // Resolve counters
                if ($isLeave) {
                    $onLeave++;
                    $totalScheduled++;
                } else if (!$shiftId) {
                    $missingSchedule++;
                } else {
                    $totalScheduled++;
                    if ($shiftId == 1) {
                        $restDay++;
                    } else {
                        $workingToday++;
                    }
                }
            }

            return response()->json([
                'totalScheduled' => $totalScheduled,
                'workingToday' => $workingToday,
                'onLeave' => $onLeave,
                'restDay' => $restDay,
                'missingSchedule' => $missingSchedule,
                'openShifts' => $openShifts
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error computing metrics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get list of database Shifts for modal selection
     */
    public function getShifts()
    {
        try {
            $shifts = Shift::where('status', 1)
                ->select('id', 'type', 'stime', 'ftime', 'reghrs')
                ->orderBy('type', 'asc')
                ->get()
                ->map(function($s) {
                    // Check if it is a rest day
                    $isRest = ($s->id == 1 || stripos($s->type, 'Rest') !== false);
                    $time = 'Off Duty';
                    if (!$isRest && $s->stime && $s->ftime) {
                        $time = Carbon::parse($s->stime)->format('h:i A') . ' - ' . Carbon::parse($s->ftime)->format('h:i A');
                    }

                    return [
                        'id' => $s->id,
                        'name' => $isRest ? 'Rest Day' : $s->type,
                        'time' => $time,
                        'reghrs' => $s->reghrs,
                    ];
                });

            return response()->json([
                'shifts' => $shifts
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error loading shifts: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save/Assign Shift schedule
     */
    public function store(Request $request)
    {
        $request->validate([
            'employeeId' => 'required',
            'date' => 'required|date_format:Y-m-d',
        ]);

        try {
            $updated = SaveShiftAssignmentHandler::execute(
                $request->input('employeeId'),
                $request->input('date'),
                $request->all()
            );

            return response()->json([
                'success' => true,
                'updatedAssignment' => $updated
            ], 200);

        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Swap Shifts between two employees
     */
    public function swap(Request $request)
    {
        $request->validate([
            'empId1' => 'required',
            'date1' => 'required|date_format:Y-m-d',
            'empId2' => 'required',
            'date2' => 'required|date_format:Y-m-d',
        ]);

        try {
            SwapShiftHandler::execute(
                $request->input('empId1'),
                $request->input('date1'),
                $request->input('empId2'),
                $request->input('date2')
            );

            return response()->json([
                'success' => true,
                'message' => 'Shifts swapped successfully.'
            ], 200);

        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Remove custom shift assignment (deletes app_shift overrides on date)
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'employeeId' => 'required',
            'date' => 'required|date_format:Y-m-d',
        ]);

        try {
            $employee = AccountDetailVW::where('id', $request->input('employeeId'))
                ->orWhere('empid', $request->input('employeeId'))
                ->first();

            if (!$employee) {
                return response()->json(['success' => false, 'message' => 'Employee not found.'], 404);
            }

            $idacct = $employee->id;
            $date = $request->input('date');

            // Delete from roster_draft (manager workspace)
            RosterDraft::where('idacct', $idacct)->where('date', $date)->delete();

            // Clear timesheet record if it has no timein log
            Timesheet::where('idacct', $idacct)->where('date', $date)->whereNull('timein')->delete();

            return response()->json([
                'success' => true,
                'message' => 'Shift assignment removed successfully.'
            ], 200);

        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get site locations from database
     */
    public function getLocations()
    {
        try {
            $locations = DB::table('vw_site')->select('id', 'name')->get();
            return response()->json([
                'locations' => $locations
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving locations: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active departments/units from database
     */
    public function getDepartments()
    {
        try {
            $userId = Auth::id();

            // Unit 1 (the company root) is excluded from the traversal entirely,
            // as it was before this was extracted — it is not a selectable department.
            $allManagedUnitIds = GetManagedEmployeesQuery::managedUnitIds((int) $userId, [
                'exclude_unit_ids' => [1],
            ]);

            $departments = DB::table('units')
                ->whereIn('id', $allManagedUnitIds)
                ->select('id', 'name')
                ->get()
                ->map(fn($u) => ['id' => $u->id, 'name' => $u->name])
                ->sortBy('name')
                ->values();

            return response()->json(['departments' => $departments], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving departments: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Submit draft schedules in date range for approval
     */
    public function publish(Request $request)
    {
        $request->validate([
            'startDate' => 'required|date_format:Y-m-d',
            'endDate' => 'required|date_format:Y-m-d',
        ]);

        try {
            $startDate = $request->input('startDate');
            $endDate = $request->input('endDate');
            $userId = Auth::id();

            $result = SubmitDutyRosterHandler::execute($userId, $startDate, $endDate);

            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Parse uploaded roster file
     */
    public function upload(Request $request)
    {
        try {
            $file = $request->file('file');
            if (!$file) {
                return response()->json([
                    'success' => false,
                    'message' => 'No file uploaded. Please upload a valid CSV or Excel file.'
                ], 422);
            }

            $result = ParseRosterFileAction::execute($file);
            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Store bulk imported schedules
     */
    public function storeBulk(Request $request)
    {
        $request->validate([
            'schedules' => 'required|array',
        ]);

        try {
            $schedules = $request->input('schedules', []);
            $result = SaveBulkRosterHandler::execute($schedules);
            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error importing bulk schedules: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Get Roster Unit Lock Status & Summary Metrics for a Pay Period
     * GET api/timekeeping/duty-roster/lock-status
     */
    public function lockStatus(Request $request)
    {
        try {
            \App\Actions\Access\AssertPortalAccessAction::execute('tk_portal_access');
            $data = \App\Queries\Shift\GetRosterLockStatusQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving lock status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active organizational units list with employee headcounts
     * GET api/timekeeping/duty-roster/units
     */
    public function units(Request $request)
    {
        try {
            $units = \App\Models\Unit::where('status', 1)
                ->where('id', '!=', 1)
                ->where('name', '!=', 'Startup Builder')
                ->select('id', 'name', 'idunder')
                ->orderBy('name', 'asc')
                ->get();

            $headcounts = AccountDetailVW::where('status', 1)
                ->whereNotNull('unit_id')
                ->select('unit_id', DB::raw('count(*) as count'))
                ->groupBy('unit_id')
                ->pluck('count', 'unit_id')
                ->toArray();

            $mapped = $units->map(function ($u) use ($headcounts) {
                return [
                    'id'        => (int) $u->id,
                    'name'      => $u->name,
                    'idunder'   => $u->idunder ? (int) $u->idunder : null,
                    'headcount' => $headcounts[$u->id] ?? 0,
                ];
            });

            return response()->json($mapped, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving units: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get Roster Lock Audit Trail History
     * GET api/timekeeping/duty-roster/lock-history
     */
    public function lockHistory(Request $request)
    {
        try {
            \App\Actions\Access\AssertPortalAccessAction::execute('tk_portal_access');
            $params = $request->all();
            if (!isset($params['idunit'])) {
                $params['idunit'] = 'all';
            }

            $history = \App\Queries\Timesheet\GetPeriodLockHistoryQuery::execute($params);
            return response()->json($history, 200);
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving lock history: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lock Duty Roster for one or multiple units
     * POST api/timekeeping/duty-roster/lock
     */
    public function lock(Request $request)
    {
        $request->validate([
            'unit_ids'   => 'required|array',
            'period_key' => 'required|string',
            'comments'   => 'nullable|string|max:500',
        ]);

        try {
            \App\Actions\Access\AssertPortalAccessAction::execute('tk_portal_access');
            $params = $request->all();
            $params['user_id'] = Auth::id();

            $result = \App\Handlers\Shift\LockRosterUnitHandler::execute($params);
            return response()->json($result, 200);
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Unlock Duty Roster for one or multiple units
     * POST api/timekeeping/duty-roster/unlock
     */
    public function unlock(Request $request)
    {
        $request->validate([
            'unit_ids'   => 'required|array',
            'period_key' => 'required|string',
            'comments'   => 'nullable|string|max:500',
        ]);

        try {
            \App\Actions\Access\AssertPortalAccessAction::execute('tk_portal_access');
            $params = $request->all();
            $params['user_id'] = Auth::id();

            $result = \App\Handlers\Shift\UnlockRosterUnitHandler::execute($params);
            return response()->json($result, 200);
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
