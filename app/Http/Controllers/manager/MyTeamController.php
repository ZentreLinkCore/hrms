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
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MyTeamController extends Controller
{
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

            // Get managed units
            $managedUnitIds = DB::table('units')
                ->where('idhead', $userId)
                ->where('status', 1)
                ->pluck('id')
                ->toArray();

            // Query active employees in these units
            $employeesQuery = AccountDetailVW::where('vw_accounts_details.status', 1);
            if (!empty($managedUnitIds)) {
                $employeesQuery->whereIn('vw_accounts_details.unit_id', $managedUnitIds);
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
            $managedUnitIds = DB::table('units')
                ->where('idhead', $userId)
                ->where('status', 1)
                ->pluck('id')
                ->toArray();

            $employeesQuery = AccountDetailVW::where('vw_accounts_details.status', 1);
            if (!empty($managedUnitIds)) {
                $employeesQuery->whereIn('vw_accounts_details.unit_id', $managedUnitIds);
            }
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
            
            $cutoff_period = \App\Domain\Queries\PayPeriod\HandlePayPeriodQuery::handlePeriod($request->all());
            if (!$cutoff_period) {
                return response()->json(['message' => 'Pay period not found.'], 404);
            }

            $employee = AccountDetailVW::where('empid', $empid)
                ->orWhere('id', $empid)
                ->first();

            if (!$employee) {
                return response()->json(['message' => 'Employee not found.'], 404);
            }

            $timesheets = \App\Domain\Handlers\Timesheet\HandleTimesheet::timesheet_details($cutoff_period, $employee->empid);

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
            $managedUnitIds = DB::table('units')
                ->where('idhead', $userId)
                ->where('status', 1)
                ->pluck('id')
                ->toArray();

            $employeeQuery = AccountDetailVW::where('vw_accounts_details.status', 1);
            if (!empty($managedUnitIds)) {
                $employeeQuery->whereIn('vw_accounts_details.unit_id', $managedUnitIds);
            }
            $employeeIds = $employeeQuery->pluck('id')
                ->toArray();

            // Fetch latest entries from all request models
            $leaves = AppLeave::whereIn('idacct', $employeeIds)->orderBy('id', 'desc')->limit(5)->get();
            $shifts = AppChangeShift::whereIn('idacct', $employeeIds)->orderBy('id', 'desc')->limit(5)->get();
            $adjustments = AppAdjustment::whereIn('idacct', $employeeIds)->orderBy('id', 'desc')->limit(5)->get();
            $overtime = AppOvertime::whereIn('idacct', $employeeIds)->orderBy('id', 'desc')->limit(5)->get();
            $obt = AppOfficialBusinessTrip::whereIn('idacct', $employeeIds)->orderBy('id', 'desc')->limit(5)->get();

            // Combine and format
            $combined = collect();

            foreach ($leaves as $item) {
                $combined->push([
                    'id' => $item->id,
                    'idacct' => $item->idacct,
                    'request_type' => 'leave',
                    'details' => "Leave filed for {$item->date} ({$item->days} days)",
                    'status' => $item->status,
                    'status_str' => $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Declined' : 'Pending'),
                    'created_at' => $item->created_at ? $item->created_at->toDateTimeString() : null
                ]);
            }

            foreach ($shifts as $item) {
                $combined->push([
                    'id' => $item->id,
                    'idacct' => $item->idacct,
                    'request_type' => 'cs',
                    'details' => "Shift change requested for {$item->date}",
                    'status' => $item->status,
                    'status_str' => $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Declined' : 'Pending'),
                    'created_at' => $item->created_at ? $item->created_at->toDateTimeString() : null
                ]);
            }

            foreach ($adjustments as $item) {
                $combined->push([
                    'id' => $item->id,
                    'idacct' => $item->idacct,
                    'request_type' => 'aa',
                    'details' => "Attendance adjustment for {$item->date}",
                    'status' => $item->status,
                    'status_str' => $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Declined' : 'Pending'),
                    'created_at' => $item->created_at ? $item->created_at->toDateTimeString() : null
                ]);
            }

            foreach ($overtime as $item) {
                $combined->push([
                    'id' => $item->id,
                    'idacct' => $item->idacct,
                    'request_type' => 'ot',
                    'details' => "Overtime ({$item->planhrs} hrs) on {$item->date}",
                    'status' => $item->status,
                    'status_str' => $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Declined' : 'Pending'),
                    'created_at' => $item->created_at ? $item->created_at->toDateTimeString() : null
                ]);
            }

            foreach ($obt as $item) {
                $combined->push([
                    'id' => $item->id,
                    'idacct' => $item->idacct,
                    'request_type' => 'obt',
                    'details' => "OBT trip filed for {$item->date}",
                    'status' => $item->status,
                    'status_str' => $item->status == 1 ? 'Approved' : ($item->status == 2 ? 'Declined' : 'Pending'),
                    'created_at' => $item->created_at ? $item->created_at->toDateTimeString() : null
                ]);
            }

            // Sort by created_at desc
            $sorted = $combined->sortByDesc('created_at')->values()->take(10);

            // Overlay employee details
            $employees = AccountDetailVW::whereIn('id', $sorted->pluck('idacct')->unique()->toArray())->get()->keyBy('id');

            $formatted = $sorted->map(function($item) use ($employees) {
                $emp = $employees->get($item['idacct']);
                if ($emp) {
                    $item['name'] = $emp->fullname;
                    $item['emp_id'] = $emp->empid;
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
            $employee = AccountDetailVW::where('empid', $request->input('empid'))
                ->orWhere('id', $request->input('empid'))
                ->first();

            if (!$employee) {
                return response()->json(['message' => 'Employee not found.'], 404);
            }

            $idacct = $employee->id;

            $leavesCredit = DB::table('account_leaves')
                ->join('leaves', 'account_leaves.idleave', '=', 'leaves.id')
                ->where('account_leaves.idacct', $idacct)
                ->select(
                    'account_leaves.idleave',
                    'leaves.type as leavetype',
                    'account_leaves.entitle',
                    'account_leaves.balance',
                    'leaves.color'
                )
                ->get()
                ->map(function($lc) use ($idacct) {
                    $pending = AppLeave::where('idacct', $idacct)
                        ->where('idleave', $lc->idleave)
                        ->where('status', 0)
                        ->count();

                    $used = (float)$lc->entitle - (float)$lc->balance;

                    return [
                        'idleave' => $lc->idleave,
                        'leavetype' => $lc->leavetype,
                        'pending' => $pending,
                        'used' => $used,
                        'balance' => (float)$lc->balance,
                        'color' => $lc->color ?? '#ea6f4e',
                        'entitle' => (float)$lc->entitle,
                    ];
                });

            return response()->json([
                'data' => $leavesCredit
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error retrieving leaves credit: ' . $e->getMessage()], 500);
        }
    }

    /**
     * File a request on behalf of a subordinate employee
     */
    public function submitFilingOnBehalf(Request $request)
    {
        $request->validate([
            'emp_id' => 'required',
            'request_type' => 'required|in:cs,aa,ot,obt,leave',
            'startDate' => 'required|date_format:Y-m-d',
            'endDate' => 'required|date_format:Y-m-d',
            'remarks' => 'required',
        ]);

        try {
            $employee = AccountDetailVW::where('empid', $request->input('emp_id'))
                ->orWhere('id', $request->input('emp_id'))
                ->first();

            if (!$employee) {
                return response()->json(['message' => 'Employee not found.'], 404);
            }

            $idacct = $employee->id;
            $type = $request->input('request_type');
            $startDate = $request->input('startDate');
            $endDate = $request->input('endDate');
            $remarks = $request->input('remarks');

            // Generate Pay Period ID
            $payPeriod = PayPeriod::where('period_start', '<=', $startDate)
                ->where('period_end', '>=', $endDate)
                ->first();
            $payPeriodId = $payPeriod ? $payPeriod->id : 0;

            // Generate Approvers List
            $getApprovers = ApproverMatrix::getApprovers($employee);
            $approverList = $getApprovers && $getApprovers->approverList ? $getApprovers->approverList->toArray() : [];

            $dates = [];
            $cur = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);
            while ($cur->lte($end)) {
                $dates[] = $cur->toDateString();
                $cur->addDay();
            }

            DB::transaction(function() use ($idacct, $type, $dates, $remarks, $payPeriodId, $approverList, $request) {
                foreach ($dates as $date) {
                    if ($type === 'leave') {
                        AppLeave::create([
                            'docnumber' => 'LV' . $idacct . time() . rand(1,9),
                            'idacct' => $idacct,
                            'idleave' => $request->input('idleave', 1),
                            'idshift' => $request->input('idshift', 1),
                            'date' => $date,
                            'idtimeleavetype' => 1,
                            'stime' => '08:00:00',
                            'etime' => '17:00:00',
                            'hrs' => 8,
                            'days' => 1,
                            'remarks' => $remarks,
                            'idpayperiod' => $payPeriodId,
                            'approvers' => json_encode($approverList),
                            'status' => 0, // Pending
                        ]);
                    } else if ($type === 'cs') {
                        AppChangeShift::create([
                            'docnumber' => 'CS' . $idacct . time() . rand(1,9),
                            'idacct' => $idacct,
                            'oldshiftid' => $request->input('oldshiftid', 1),
                            'newshiftid' => $request->input('newshiftid', 2),
                            'date' => $date,
                            'remarks' => $remarks,
                            'idpayperiod' => $payPeriodId,
                            'approvers' => json_encode($approverList),
                            'status' => 0, // Pending
                        ]);
                    } else if ($type === 'aa') {
                        AppAdjustment::create([
                            'docnumber' => 'AA' . $idacct . time() . rand(1,9),
                            'idacct' => $idacct,
                            'idshift' => $request->input('idshift', 1),
                            'date' => $date,
                            'stime' => $request->input('stime', '08:00:00'),
                            'etime' => $request->input('etime', '17:00:00'),
                            'hrs' => 8,
                            'remarks' => $remarks,
                            'idpayperiod' => $payPeriodId,
                            'approvers' => json_encode($approverList),
                            'status' => 0, // Pending
                        ]);
                    } else if ($type === 'ot') {
                        AppOvertime::create([
                            'docnumber' => 'OT' . $idacct . time() . rand(1,9),
                            'idacct' => $idacct,
                            'idshift' => $request->input('idshift', 1),
                            'date' => $date,
                            'stime' => $request->input('stime', '17:00:00'),
                            'etime' => $request->input('etime', '20:00:00'),
                            'planhrs' => 3,
                            'hrs' => 3,
                            'remarks' => $remarks,
                            'idpayperiod' => $payPeriodId,
                            'approvers' => json_encode($approverList),
                            'status' => 0, // Pending
                        ]);
                    } else if ($type === 'obt') {
                        AppOfficialBusinessTrip::create([
                            'docnumber' => 'OBT' . $idacct . time() . rand(1,9),
                            'idacct' => $idacct,
                            'idshift' => $request->input('idshift', 1),
                            'date' => $date,
                            'stime' => '08:00:00',
                            'etime' => '17:00:00',
                            'obt_type' => 'Client Visit',
                            'hrs' => 8,
                            'remarks' => $remarks,
                            'idpayperiod' => $payPeriodId,
                            'approvers' => json_encode($approverList),
                            'status' => 0, // Pending
                        ]);
                    }
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Filing request submitted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error submitting filing request: ' . $e->getMessage()], 500);
        }
    }
}
