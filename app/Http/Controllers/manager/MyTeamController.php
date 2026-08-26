<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AccountDetailVW;
use App\Models\Timesheet;
use App\Models\AppLeave;
use App\Models\AppChangeShift;
use App\Models\AppAdjustment;
use App\Models\AppOvertime;
use App\Models\AppOfficialBusinessTrip;
use App\Models\PayPeriod;
use App\Models\ApproverMatrix;
use App\Actions\Approver\ResolveApproverListAction;
use App\Queries\TKApplication\BuildScheduleQuery;
use App\Handlers\ChangeShift\SubmitChangeShiftApplicationHandler;
use App\Handlers\AttendanceAdjustment\SubmitAttendanceAdjustmentApplicationHandler;
use App\Handlers\Overtime\SubmitOvertimeApplicationHandler;
use App\Handlers\OfficialBusinessTrip\SubmitOfficialBusinessTripApplicationHandler;
use App\Handlers\Leave\SubmitLeaveApplicationHandler;
use App\Handlers\AccountLeave\HandleAccountLeave;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MyTeamController extends Controller
{
    /**
     * Recursively collect all unit IDs managed by the given user,
     * including all descendant sub-units (children, grandchildren, etc.).
     */
    private function getManagedUnitIds(int $userId): array
    {
        $allUnits = DB::table('units')
            ->where('status', 1)
            ->select('id', 'idunder', 'idhead')
            ->get()
            ->keyBy('id');

        $directUnitIds = $allUnits
            ->where('idhead', $userId)
            ->pluck('id')
            ->toArray();

        $allManagedUnitIds = [];
        $queue = $directUnitIds;

        while (!empty($queue)) {
            foreach ($queue as $uid) {
                $allManagedUnitIds[] = $uid;
            }
            $children = $allUnits
                ->whereIn('idunder', $queue)
                ->pluck('id')
                ->toArray();
            $queue = array_diff($children, $allManagedUnitIds);
        }

        return $allManagedUnitIds;
    }

    /**
     * Collect the given unit ID plus all its recursive descendants.
     */
    private function getSubUnitIds(int $unitId): array
    {
        $allUnits = DB::table('units')
            ->where('status', 1)
            ->select('id', 'idunder')
            ->get()
            ->keyBy('id');

        $result = [];
        $queue  = [$unitId];

        while (!empty($queue)) {
            foreach ($queue as $uid) {
                $result[] = $uid;
            }
            $children = $allUnits
                ->whereIn('idunder', $queue)
                ->pluck('id')
                ->toArray();
            $queue = array_diff($children, $result);
        }

        return $result;
    }

    /**
     * Return the flat list of all units managed by the logged-in user
     * (including descendants) for the department filter dropdown.
     */
    public function getDepartments()
    {
        try {
            $userId = Auth::id();

            $allUnits = DB::table('units')
                ->where('status', 1)
                ->select('id', 'idunder', 'idhead', 'name')
                ->get()
                ->keyBy('id');

            $directUnitIds = $allUnits
                ->where('idhead', $userId)
                ->pluck('id')
                ->toArray();

            // Collect all managed unit IDs with their names
            $allManagedUnitIds = [];
            $queue = $directUnitIds;

            while (!empty($queue)) {
                foreach ($queue as $uid) {
                    $allManagedUnitIds[] = $uid;
                }
                $children = $allUnits
                    ->whereIn('idunder', $queue)
                    ->pluck('id')
                    ->toArray();
                $queue = array_diff($children, $allManagedUnitIds);
            }

            $departments = $allUnits
                ->whereIn('id', $allManagedUnitIds)
                ->map(fn($u) => ['id' => $u->id, 'name' => $u->name])
                ->values()
                ->sortBy('name')
                ->values();

            return response()->json(['departments' => $departments], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
     * Get subordinate employees attendance for today
     */
    public function getAttendanceToday(Request $request)
    {
        try {
            $userId = Auth::id();
            $search = $request->input('search', '');
            $status = $request->input('status', 'all');
            $page = (int) $request->input('page', 1);
            $limit = $request->input('limit', 10);
            $targetDate = $request->input('date', Carbon::today()->toDateString());
            $unitId = $request->input('unit_id', 'all');

            // Get managed units (including all sub-units recursively)
            $managedUnitIds = $this->getManagedUnitIds($userId);

            // Query active employees in these units
            $employeesQuery = AccountDetailVW::where('vw_accounts_details.status', 1);
            $employeesQuery->whereIn('vw_accounts_details.unit_id', $managedUnitIds);

            // Department filter: restrict to the selected unit and all its sub-units
            if ($unitId !== 'all' && $unitId !== null && $unitId !== '') {
                $filteredUnitIds = $this->getSubUnitIds((int) $unitId);
                // Intersect with managed units so manager can't see outside their scope
                $filteredUnitIds = array_intersect($filteredUnitIds, $managedUnitIds);
                $employeesQuery->whereIn('vw_accounts_details.unit_id', $filteredUnitIds);
            }

            if (!empty($search)) {
                $employeesQuery->where(function($q) use ($search) {
                    $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                      ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                      ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
                });
            }

            $employees = $employeesQuery->orderBy('vw_accounts_details.fullname', 'asc')->get();
            $employeeIds = $employees->pluck('id')->toArray();

            // Load timesheets and leaves for this target date
            $timesheets = Timesheet::whereIn('idacct', $employeeIds)->where('date', $targetDate)->get()->keyBy('idacct');
            $leaves = AppLeave::whereIn('idacct', $employeeIds)->where('date', $targetDate)->where('status', 1)->get()->keyBy('idacct');

            $allRecords = [];
            foreach ($employees as $emp) {
                $idacct = $emp->id;
                $empStatus = 'absent';
                $resolution = 'No Logs';
                $timein = null;
                $timeout = null;

                if ($timesheets->has($idacct)) {
                    $ts = $timesheets->get($idacct);
                    $timein = $ts->timein ? Carbon::parse($ts->timein)->format('h:i A') : null;
                    $timeout = $ts->timeout ? Carbon::parse($ts->timeout)->format('h:i A') : null;

                    if ($ts->timein) {
                        if ($ts->late > 0) {
                            $empStatus = 'late';
                        } else {
                            $empStatus = 'present';
                        }
                        $resolution = $ts->timeout ? 'Complete Logs' : 'Active Session';
                    } else if ($ts->absent > 0) {
                        $empStatus = 'absent';
                        $resolution = 'No Logs';
                    }
                } else if ($leaves->has($idacct)) {
                    $empStatus = 'leave';
                    $resolution = 'On Official Leave';
                }

                // Apply status filter
                if ($status !== 'all' && $empStatus !== $status) {
                    continue;
                }

                $initials = collect(explode(' ', $emp->fullname))->map(fn($n) => $n[0] ?? '')->join('');
                $initials = strtoupper(substr($initials, 0, 2));

                $colors = ['bg-teal-500', 'bg-purple-500', 'bg-blue-500', 'bg-rose-500', 'bg-amber-500', 'bg-indigo-500', 'bg-emerald-500', 'bg-orange-500', 'bg-cyan-500', 'bg-slate-500'];
                $color = $colors[$emp->id % count($colors)];

                $allRecords[] = [
                    'id' => $emp->id,
                    'emp_id' => $emp->empid,
                    'name' => $emp->fullname,
                    'initials' => $initials,
                    'avatar_bg' => $color,
                    'level' => $emp->idlvl == 2 ? 'Supervisor' : ($emp->idlvl == 3 ? 'Manager' : 'Rank and File'),
                    'position' => $emp->position ?? 'Staff',
                    'shift' => $emp->wshift ?? '08:00 AM - 05:00 PM',
                    'time_in' => $timein,
                    'time_out' => $timeout,
                    'status' => $empStatus,
                    'resolution' => $resolution,
                ];
            }

            // Summary stats for the whole team (unfiltered by search/status)
            $unfilteredEmployees = AccountDetailVW::whereIn('vw_accounts_details.unit_id', $managedUnitIds)
                ->where('vw_accounts_details.status', 1)
                ->get();
            $unfilteredIds = $unfilteredEmployees->pluck('id')->toArray();
            
            $unfilteredTimesheets = Timesheet::whereIn('idacct', $unfilteredIds)->where('date', $targetDate)->get()->keyBy('idacct');
            $unfilteredLeaves = AppLeave::whereIn('idacct', $unfilteredIds)->where('date', $targetDate)->where('status', 1)->get()->keyBy('idacct');

            $statPresent = 0;
            $statLate = 0;
            $statAbsent = 0;
            $statLeave = 0;

            foreach ($unfilteredEmployees as $emp) {
                $idacct = $emp->id;
                if ($unfilteredTimesheets->has($idacct)) {
                    $ts = $unfilteredTimesheets->get($idacct);
                    if ($ts->timein) {
                        if ($ts->late > 0) {
                            $statLate++;
                        } else {
                            $statPresent++;
                        }
                    } else {
                        $statAbsent++;
                    }
                } else if ($unfilteredLeaves->has($idacct)) {
                    $statLeave++;
                } else {
                    $statAbsent++;
                }
            }

            $statistics = [
                'total' => count($unfilteredEmployees),
                'present' => $statPresent,
                'late' => $statLate,
                'absent' => $statAbsent,
                'leave' => $statLeave,
            ];

            // Pagination
            $total = count($allRecords);
            if ($limit === 'all') {
                $paginatedData = $allRecords;
            } else {
                $limitVal = (int) $limit;
                $startIndex = ($page - 1) * $limitVal;
                $paginatedData = array_slice($allRecords, $startIndex, $limitVal);
            }

            return response()->json([
                'data' => $paginatedData,
                'total' => $total,
                'statistics' => $statistics
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error fetching team attendance: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get subordinate employees list
     */
    public function getEmployeesList()
    {
        try {
            $userId = Auth::id();
            $managedUnitIds = $this->getManagedUnitIds($userId);

            $employeesQuery = AccountDetailVW::where('vw_accounts_details.status', 1);
            $employeesQuery->whereIn('vw_accounts_details.unit_id', $managedUnitIds);
            $employees = $employeesQuery->orderBy('fullname', 'asc')
                ->get()
                ->map(function($emp) {
                    return [
                        'empid' => $emp->empid,
                        'db_id' => $emp->id,
                        'fullname' => $emp->fullname,
                        'position' => $emp->position ?? '',
                        'unit' => $emp->unit ?? '',
                        'profile' => $emp->profile ?? null,
                        'status' => $emp->status,
                        'employee_type' => $emp->idlvl == 2 ? 'Supervisor' : ($emp->idlvl == 3 ? 'Manager' : 'Rank and File'),
                    ];
                });

            return response()->json([
                'employees' => $employees,
                'count' => count($employees)
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error retrieving employees: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get detailed timesheet records for employee in period range
     */
    public function getTimesheetDetails(Request $request)
    {
        $request->validate([
            'empid' => 'required',
        ]);

        try {
            $empid = $request->input('empid');
            
            $cutoff_period = \App\Queries\PayPeriod\HandlePayPeriodQuery::handlePeriod($request->all());
            if (!$cutoff_period) {
                return response()->json(['message' => 'Pay period not found.'], 404);
            }

            $employee = AccountDetailVW::where('empid', $empid)
                ->orWhere('id', $empid)
                ->first();

            if (!$employee) {
                return response()->json(['message' => 'Employee not found.'], 404);
            }

            $timesheets = \App\Handlers\Timesheet\HandleTimesheet::timesheet_details($cutoff_period, $employee->empid);

            return response()->json([
                'period' => $cutoff_period,
                'timesheets' => $timesheets ?? [],
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error retrieving timesheet details: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get recent request filings from managed team members
     */
    public function getRecentFilings(Request $request)
    {
        try {
            $userId = Auth::id();
            $managedUnitIds = $this->getManagedUnitIds($userId);

            $employeeQuery = AccountDetailVW::where('vw_accounts_details.status', 1);
            $employeeQuery->whereIn('vw_accounts_details.unit_id', $managedUnitIds);

            // Unit / Department filter
            $unitId = $request->input('unit_id');
            if ($unitId !== null && $unitId !== '' && $unitId !== 'all') {
                $filteredUnitIds = $this->getSubUnitIds((int) $unitId);
                $filteredUnitIds = array_intersect($filteredUnitIds, $managedUnitIds);
                $employeeQuery->whereIn('vw_accounts_details.unit_id', $filteredUnitIds);
            }

            $employeeIds = $employeeQuery->pluck('id')->toArray();

            // Fetch entries from all request models (up to 50 each for complete history)
            $fetchLimit = 50;
            $leaves = AppLeave::whereIn('idacct', $employeeIds)->orderBy('id', 'desc')->limit($fetchLimit)->get();
            $shifts = AppChangeShift::whereIn('idacct', $employeeIds)->orderBy('id', 'desc')->limit($fetchLimit)->get();
            $adjustments = AppAdjustment::whereIn('idacct', $employeeIds)->orderBy('id', 'desc')->limit($fetchLimit)->get();
            $overtime = AppOvertime::whereIn('idacct', $employeeIds)->orderBy('id', 'desc')->limit($fetchLimit)->get();
            $obt = AppOfficialBusinessTrip::whereIn('idacct', $employeeIds)->orderBy('id', 'desc')->limit($fetchLimit)->get();

            // Combine and format
            $combined = collect();

            foreach ($leaves as $item) {
                $combined->push([
                    'id' => $item->id,
                    'idacct' => $item->idacct,
                    'request_type' => 'leave',
                    'details' => "Leave filed for {$item->date} ({$item->days} days)",
                    'date' => $item->date,
                    'status' => $item->status,
                    'status_str' => $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Declined' : ($item->status == 3 ? 'Cancelled' : 'Pending')),
                    'created_at' => $item->created_at ? $item->created_at->toDateTimeString() : null
                ]);
            }

            foreach ($shifts as $item) {
                $combined->push([
                    'id' => $item->id,
                    'idacct' => $item->idacct,
                    'request_type' => 'cs',
                    'details' => "Shift change requested for {$item->date}",
                    'date' => $item->date,
                    'status' => $item->status,
                    'status_str' => $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Declined' : ($item->status == 3 ? 'Cancelled' : 'Pending')),
                    'created_at' => $item->created_at ? $item->created_at->toDateTimeString() : null
                ]);
            }

            foreach ($adjustments as $item) {
                $combined->push([
                    'id' => $item->id,
                    'idacct' => $item->idacct,
                    'request_type' => 'aa',
                    'details' => "Attendance adjustment for {$item->date}",
                    'date' => $item->date,
                    'status' => $item->status,
                    'status_str' => $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Declined' : ($item->status == 3 ? 'Cancelled' : 'Pending')),
                    'created_at' => $item->created_at ? $item->created_at->toDateTimeString() : null
                ]);
            }

            foreach ($overtime as $item) {
                $combined->push([
                    'id' => $item->id,
                    'idacct' => $item->idacct,
                    'request_type' => 'ot',
                    'details' => "Overtime ({$item->planhrs} hrs) on {$item->date}",
                    'date' => $item->date,
                    'status' => $item->status,
                    'status_str' => $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Declined' : ($item->status == 3 ? 'Cancelled' : 'Pending')),
                    'created_at' => $item->created_at ? $item->created_at->toDateTimeString() : null
                ]);
            }

            foreach ($obt as $item) {
                $combined->push([
                    'id' => $item->id,
                    'idacct' => $item->idacct,
                    'request_type' => 'obt',
                    'details' => "OBT trip filed for {$item->date}",
                    'date' => $item->date,
                    'status' => $item->status,
                    'status_str' => $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Declined' : ($item->status == 3 ? 'Cancelled' : 'Pending')),
                    'created_at' => $item->created_at ? $item->created_at->toDateTimeString() : null
                ]);
            }

            // Sort by created_at desc
            $sorted = $combined->sortByDesc('created_at')->values();

            // Overlay employee details
            $employees = AccountDetailVW::whereIn('id', $sorted->pluck('idacct')->unique()->toArray())->get()->keyBy('id');

            $formatted = $sorted->map(function($item) use ($employees) {
                $emp = $employees->get($item['idacct']);
                if ($emp) {
                    $item['name'] = $emp->fullname;
                    $item['employee_name'] = $emp->fullname;
                    $item['emp_id'] = $emp->empid;
                    $item['unit'] = $emp->unit ?? '';
                    $item['unit_id'] = $emp->unit_id ?? null;
                    $item['position'] = $emp->position ?? '';
                    $initials = collect(explode(' ', $emp->fullname))->map(fn($n) => $n[0] ?? '')->join('');
                    $item['initials'] = strtoupper(substr($initials, 0, 2));
                    $colors = ['bg-teal-500', 'bg-purple-500', 'bg-blue-500', 'bg-rose-500', 'bg-amber-500', 'bg-indigo-500', 'bg-emerald-500', 'bg-orange-500', 'bg-cyan-500', 'bg-slate-500'];
                    $item['avatar_bg'] = $colors[$emp->id % count($colors)];
                }
                unset($item['idacct']);
                return $item;
            });

            return response()->json([
                'data' => $formatted
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error retrieving filings: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get leave type credits/balances for employee
     */
    public function getLeavesCredit(Request $request)
    {
        $request->validate([
            'empid' => 'required',
        ]);

        try {
            $empIdentifier = $request->input('empid') ?: $request->input('idacct');
            $employee = AccountDetailVW::where('empid', $empIdentifier)
                ->orWhere('id', $empIdentifier)
                ->first();

            if (!$employee) {
                return response()->json(['message' => 'Employee not found.'], 404);
            }

            $leavesCredit = HandleAccountLeave::getLeaves($employee->id);

            return response()->json($leavesCredit, 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error retrieving leaves credit: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Generate dynamic schedule preview for a team member
     */
    public function generateSchedule(Request $request)
    {
        try {
            $empIdentifier = $request->input('empid') ?: $request->input('idacct');
            $employee = AccountDetailVW::where('empid', $empIdentifier)
                ->orWhere('id', $empIdentifier)
                ->first();

            $params = $request->all();
            if ($employee) {
                $params['idacct'] = $employee->id;
            }

            $response = BuildScheduleQuery::generate($params);
            return response()->json($response, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Cancel a pending on-behalf filing application
     */
    public function cancelFiling(Request $request)
    {
        try {
            $id = $request->input('id');
            $type = $request->input('type');

            if (empty($id)) {
                throw new \Exception('Application ID is required.');
            }

            $labels = [
                'cs' => 'Change shift request',
                'aa' => 'Attendance adjustment',
                'ot' => 'Overtime request',
                'obt' => 'Official business trip',
                'leave' => 'Leave application',
            ];

            $modelClass = match ($type) {
                'cs' => AppChangeShift::class,
                'aa' => AppAdjustment::class,
                'ot' => AppOvertime::class,
                'obt' => AppOfficialBusinessTrip::class,
                'leave' => AppLeave::class,
                default => throw new \Exception('Invalid application type or request.'),
            };

            $record = $modelClass::where('id', $id)->first();
            if (!$record) {
                return response()->json(['message' => 'Application not found.'], 404);
            }

            if ($record->status != 0) {
                return response()->json(['message' => 'Only pending applications can be cancelled.'], 400);
            }

            $record->delete();

            return response()->json([
                'success' => true,
                'message' => ($labels[$type] ?? 'Application') . ' cancelled successfully.',
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * File a request on behalf of a subordinate employee
     */
    public function submitFilingOnBehalf(Request $request)
    {
        try {
            $empIdentifier = $request->input('emp_id') ?: $request->input('empid');
            $employee = AccountDetailVW::where('empid', $empIdentifier)
                ->orWhere('id', $empIdentifier)
                ->first();

            if (!$employee) {
                return response()->json(['message' => 'Employee not found.'], 404);
            }

            $items = is_string($request->data) ? json_decode($request->data, true) : ($request->data ?: $request->items);
            $additional = is_string($request->additional) ? json_decode($request->additional, true) : ($request->additional ?: []);

            $type = $additional['type'] ?? $request->input('request_type');
            if (empty($additional['type'])) {
                $additional['type'] = $type;
            }
            if (empty($additional['remarks']) && $request->has('remarks')) {
                $additional['remarks'] = $request->input('remarks');
            }

            if (empty($items)) {
                $startDate = $request->input('startDate');
                $endDate = $request->input('endDate');
                $generated = BuildScheduleQuery::generate([
                    'type' => $type,
                    'date' => ['startDate' => $startDate, 'endDate' => $endDate],
                    'idacct' => $employee->id,
                ]);
                $items = $generated['generated_events'] ?? [];
            }

            $approverList = ResolveApproverListAction::execute($employee);

            $params = [
                'idacct' => $employee->id,
                'items' => $items,
                'additional' => $additional,
                'approverList' => $approverList,
                'file' => $request->hasFile('file') ? $request->file('file') : null,
            ];

            $response = match ($type) {
                'cs' => SubmitChangeShiftApplicationHandler::execute($params),
                'aa' => SubmitAttendanceAdjustmentApplicationHandler::execute($params),
                'ot' => SubmitOvertimeApplicationHandler::execute($params),
                'obt' => SubmitOfficialBusinessTripApplicationHandler::execute($params),
                'leave' => SubmitLeaveApplicationHandler::execute($params),
                default => throw new \Exception('Unknown application type.'),
            };

            return response()->json([
                'success' => true,
                'message' => $response['message'] ?? 'Filing request submitted successfully.',
                'details' => $response['details'] ?? [],
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error submitting filing request: ' . $e->getMessage()], 400);
        }
    }
}
