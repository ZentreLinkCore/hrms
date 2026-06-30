<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domain\Queries\tk\GetDutyRosterQuery;
use App\Domain\Handlers\tk\SaveShiftAssignmentHandler;
use App\Domain\Handlers\tk\SwapShiftHandler;
use App\Models\Shift;
use App\Models\AppChangeShift;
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
            $targetDate = $request->input('date', '2026-06-19');

            $employeesQuery = AccountDetailVW::where('vw_accounts_details.id', '!=', 1)
                ->where('vw_accounts_details.status', 1);

            if ($request->input('team_only')) {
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

            // Delete overrides
            AppChangeShift::where('idacct', $idacct)->where('date', $date)->delete();

            // Clear timesheet record if it has no timein log
            Timesheet::where('idacct', $idacct)->where('date', $date)->whereNull('timein')->delete();

            return response()->json([
                'success' => true,
                'message' => 'Shift assignment removed successfully.'
            ], 200);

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
     * Publish draft schedules in date range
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

            // Find managed unit IDs
            $managedUnitIds = DB::table('units')
                ->where('idhead', $userId)
                ->where('status', 1)
                ->pluck('id')
                ->toArray();

            // Find all active employees in these units
            $employeeIds = AccountDetailVW::whereIn('vw_accounts_details.unit_id', $managedUnitIds)
                ->where('vw_accounts_details.status', 1)
                ->pluck('id')
                ->toArray();

            // Update status of draft shifts to Published/Approved
            $updated = AppChangeShift::whereIn('idacct', $employeeIds)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('status', 0) // Draft
                ->update(['status' => 1, 'date_approve' => Carbon::now()->toDateString()]);

            return response()->json([
                'success' => true,
                'count' => $updated,
                'message' => "Successfully published $updated draft shifts."
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error publishing shifts: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Parse uploaded roster file
     */
    public function upload(Request $request)
    {
        try {
            // Simulated validation results matching the frontend template instructions
            $mockParsedSchedules = [
                ['row' => 2, 'empId' => 'EMP-001', 'name' => 'Maria Santos', 'date' => '2026-06-22', 'shiftCode' => 'MORN', 'shiftName' => 'Morning Shift', 'location' => 'Main Office', 'status' => 'valid', 'message' => 'Valid row'],
                ['row' => 3, 'empId' => 'EMP-002', 'name' => 'John Dela Cruz', 'date' => '2026-06-22', 'shiftCode' => 'EVEN', 'shiftName' => 'Evening Shift', 'location' => 'Main Office', 'status' => 'valid', 'message' => 'Valid row'],
                ['row' => 4, 'empId' => 'EMP-003', 'name' => 'Anna Reyes', 'date' => '2026-06-22', 'shiftCode' => 'REST', 'shiftName' => 'Rest Day', 'location' => 'OFF', 'status' => 'valid', 'message' => 'Valid row'],
                ['row' => 5, 'empId' => 'EMP-999', 'name' => 'Unknown Employee', 'date' => '2026-06-22', 'shiftCode' => 'MORN', 'shiftName' => 'Morning Shift', 'location' => 'Main Office', 'status' => 'error', 'message' => 'Employee ID EMP-999 does not exist'],
                ['row' => 6, 'empId' => 'EMP-004', 'name' => 'Carlos Mendoza', 'date' => '2026-06-22', 'shiftCode' => 'XYZ', 'shiftName' => 'Unknown Shift', 'location' => 'Main Office', 'status' => 'error', 'message' => 'Invalid Shift Code: XYZ'],
                ['row' => 7, 'empId' => 'EMP-005', 'name' => 'Lisa Park', 'date' => '2026-06-22', 'shiftCode' => 'LEAV', 'shiftName' => 'On Leave', 'location' => 'OFF', 'status' => 'warning', 'message' => 'Overlap: Employee already has approved leave on this date'],
                ['row' => 8, 'empId' => 'EMP-006', 'name' => 'Michael Sy', 'date' => '2026-06-23', 'shiftCode' => 'NIGH', 'shiftName' => 'Night Shift', 'location' => 'Alabang HQ', 'status' => 'valid', 'message' => 'Valid row'],
                ['row' => 9, 'empId' => 'EMP-007', 'name' => 'Sarah Garcia', 'date' => '2026-06-23', 'shiftCode' => 'WFH', 'shiftName' => 'WFH Shift', 'location' => 'Remote', 'status' => 'valid', 'message' => 'Valid row']
            ];
            
            $errorCount = collect($mockParsedSchedules)->where('status', 'error')->count();
            $warningCount = collect($mockParsedSchedules)->where('status', 'warning')->count();
            $successCount = collect($mockParsedSchedules)->where('status', 'valid')->count();

            return response()->json([
                'success' => true,
                'data' => $mockParsedSchedules,
                'summary' => [
                    'totalRows' => count($mockParsedSchedules),
                    'successCount' => $successCount,
                    'errorCount' => $errorCount,
                    'warningCount' => $warningCount
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading file: ' . $e->getMessage()
            ], 500);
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
            $schedules = $request->input('schedules');
            $count = 0;
            
            foreach ($schedules as $item) {
                if (($item['status'] ?? '') !== 'error') {
                    $employee = AccountDetailVW::where('id', $item['empId'])
                        ->orWhere('empid', $item['empId'])
                        ->first();
                    if ($employee) {
                        SaveShiftAssignmentHandler::execute($employee->id, $item['date'], [
                            'shiftCode' => $item['shiftCode'],
                            'shiftName' => $item['shiftName'] ?? '',
                            'location' => $item['location'] ?? 'Main Office',
                            'notes' => 'Bulk Imported',
                            'status' => 'Published'
                        ]);
                        $count++;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'count' => $count,
                'message' => "Successfully imported $count bulk schedules."
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error importing bulk schedules: ' . $e->getMessage()
            ], 500);
        }
    }
}
