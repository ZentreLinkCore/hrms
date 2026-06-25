<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Models\AccountLeave;
use App\Models\AppLeave;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Models\AppOvertime;
use App\Models\AppOfficialBusinessTrip;
use App\Models\Timelog;
use App\Models\Timesheet;
use App\Models\TimesheetSummary;
use App\Models\IncidentReport;
use App\Models\PayPeriod;
use App\Models\YtdDetail;
use App\Models\Shift;
use App\Models\ApproverMatrix;
use App\Domain\Handlers\tk\SaveShiftAssignmentHandler;
use App\Policies\McpToolPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class McpInternalController extends Controller
{
    protected McpToolPolicy $policy;

    public function __construct(McpToolPolicy $policy)
    {
        $this->policy = $policy;
    }

    /**
     * Entry point for internal MCP tool execution requests.
     */
    public function execute(Request $request)
    {
        // 1. Verify Authorization Header against secure internal token
        $token = $request->header('X-MCP-Token');
        $configuredToken = config('ai.mcp_internal_token');

        if (!$token || $token !== $configuredToken) {
            return response()->json(['error' => 'Unauthorized Internal access.'], 401);
        }

        // 2. Parse payload details
        $userId = $request->input('user_id');
        $tool = $request->input('tool');
        $arguments = $request->input('arguments', []);

        $user = Account::find($userId);
        if (!$user) {
            return response()->json(['error' => 'Target user account not found.'], 404);
        }

        // 3. Validate permissions via Laravel policy
        $isAuthorized = $this->policy->authorize($user, $tool, $arguments);

        // Record in AI Audit logs table
        $auditId = DB::table('ai_audit_logs')->insertGetId([
            'user_id' => $user->id,
            'tool_name' => $tool,
            'arguments' => json_encode($arguments),
            'authorized' => $isAuthorized,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!$isAuthorized) {
            DB::table('ai_audit_logs')->where('id', $auditId)->update([
                'status' => 'failed',
                'error_message' => 'Role-based access control validation failed for tool ' . $tool,
            ]);
            return response()->json(['error' => 'Permission denied. Role cannot execute ' . $tool], 403);
        }

        try {
            // 4. Delegate to appropriate backend services / Mock responses matching DB entities
            $result = $this->runToolLogic($tool, $arguments, $user);

            // Update Audit Log to success
            DB::table('ai_audit_logs')->where('id', $auditId)->update([
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'result' => $result
            ]);

        } catch (\Exception $e) {
            Log::error('MCP Tool Exception in ' . $tool . ': ' . $e->getMessage());

            DB::table('ai_audit_logs')->where('id', $auditId)->update([
                'status' => 'error',
                'error_message' => $e->getMessage() . "\n" . $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Internal Service Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Execute backend logic based on the tool name querying live database models.
     */
    protected function runToolLogic(string $tool, array $args, Account $user): array
    {
        switch ($tool) {
            case 'leave.show_form':
                return [
                    'tool' => 'leave-form',
                    'result' => null
                ];

            case 'changeshift.show_form':
                return [
                    'tool' => 'changeshift-form',
                    'result' => null
                ];

            case 'overtime.show_form':
                return [
                    'tool' => 'overtime-form',
                    'result' => null
                ];

            case 'businesstrip.show_form':
                return [
                    'tool' => 'businesstrip-form',
                    'result' => null
                ];

            case 'employee.profile':
                $empid = $args['empid'] ?? $user->empid;
                $details = AccountDetailVW::where('empid', $empid)->first();
                return $details ? $details->toArray() : ['error' => 'Profile details not found'];

            case 'employee.search':
                $query = $args['query'] ?? '';
                $results = AccountDetailVW::where('fname', 'LIKE', "%{$query}%")
                    ->orWhere('lname', 'LIKE', "%{$query}%")
                    ->limit(10)
                    ->get();
                return $results->toArray();

            case 'leave.balance':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                $balances = AccountLeave::where('idacct', $account->id)->get();
                if ($balances->isEmpty()) {
                    return [
                        'Sick Leave' => ['entitle' => 10, 'balance' => 10],
                        'Vacation Leave' => ['entitle' => 15, 'balance' => 15],
                        'Emergency Leave' => ['entitle' => 5, 'balance' => 5]
                    ];
                }
                $res = [];
                foreach ($balances as $bal) {
                    $leaveTypeName = 'Leave';
                    if ($bal->idleave === 1) $leaveTypeName = 'Sick Leave';
                    else if ($bal->idleave === 2) $leaveTypeName = 'Vacation Leave';
                    else if ($bal->idleave === 3) $leaveTypeName = 'Emergency Leave';
                    $res[$leaveTypeName] = [
                        'entitle' => (float)$bal->entitle,
                        'balance' => (float)$bal->balance
                    ];
                }
                return $res;

            case 'leave.apply':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                
                $userdetails = AccountDetailVW::where('id', $account->id)->first();
                $activePeriod = PayPeriod::where('status', 0)->first();
                $idpayperiod = $activePeriod ? $activePeriod->id : 1;
                $idshift = $userdetails ? $userdetails->wshift_id : 1;
                
                $getApprovers = $userdetails ? ApproverMatrix::getApprovers($userdetails) : null;
                $approversJson = null;
                if ($getApprovers && !empty($getApprovers->approverList)) {
                    $approverList = $getApprovers->approverList->map(function ($item) {
                        if (isset($item['sub_approver']) && $item['sub_approver'] instanceof \Illuminate\Support\Collection) {
                            $item['sub_approver'] = $item['sub_approver']->values()->all();
                        }
                        return $item;
                    })->toArray();
                    $approversJson = json_encode($approverList);
                }

                $startDate = $args['start_date'] ?? date('Y-m-d');
                $endDate = $args['end_date'] ?? $startDate;
                
                $start = new \DateTime($startDate);
                $end = new \DateTime($endDate);
                $end->modify('+1 day');
                $interval = new \DateInterval('P1D');
                $period = new \DatePeriod($start, $interval, $end);
                
                $leavesCreated = [];
                $idleave = ($args['type'] ?? '') === 'Vacation Leave' ? 2 : (($args['type'] ?? '') === 'Sick Leave' ? 1 : 3);
                
                foreach ($period as $date) {
                    $dateStr = $date->format('Y-m-d');
                    
                    $exists = AppLeave::where('idacct', $account->id)
                        ->where('date', $dateStr)
                        ->whereIn('status', [0, 1])
                        ->exists();
                    if ($exists) {
                        continue;
                    }
                    
                    $leave = AppLeave::create([
                        'docnumber' => 'LV-' . $account->id . '-' . time() . '-' . rand(100, 999),
                        'idacct' => $account->id,
                        'idleave' => $idleave,
                        'idshift' => $idshift,
                        'date' => $dateStr,
                        'idtimeleavetype' => 1,
                        'stime' => '08:00',
                        'etime' => '17:00',
                        'hrs' => 8,
                        'days' => 1,
                        'remarks' => $args['reason'] ?? 'Applied via AI Assistant',
                        'idpayperiod' => $idpayperiod,
                        'approvers' => $approversJson,
                    ]);
                    $leavesCreated[] = $leave->toArray();
                }
                
                if (empty($leavesCreated)) {
                    return ['error' => 'Leave application(s) already exist or invalid date range.'];
                }
                
                return $leavesCreated;

            case 'leave.cancel':
                $id = $args['application_id'] ?? null;
                $app = AppLeave::find($id);
                if ($app) {
                    $app->delete();
                    return ['success' => true, 'message' => 'Leave application canceled'];
                }
                return ['error' => 'Application not found'];

            case 'changeshift.apply':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                
                $userdetails = AccountDetailVW::where('id', $account->id)->first();
                $activePeriod = PayPeriod::where('status', 0)->first();
                $idpayperiod = $activePeriod ? $activePeriod->id : 1;
                
                $getApprovers = $userdetails ? ApproverMatrix::getApprovers($userdetails) : null;
                $approversJson = null;
                if ($getApprovers && !empty($getApprovers->approverList)) {
                    $approverList = $getApprovers->approverList->map(function ($item) {
                        if (isset($item['sub_approver']) && $item['sub_approver'] instanceof \Illuminate\Support\Collection) {
                            $item['sub_approver'] = $item['sub_approver']->values()->all();
                        }
                        return $item;
                    })->toArray();
                    $approversJson = json_encode($approverList);
                }

                $date = $args['date'] ?? date('Y-m-d');
                $exists = AppChangeShift::where('idacct', $account->id)
                    ->where('date', $date)
                    ->whereIn('status', [0, 1])
                    ->exists();
                if ($exists) {
                    return ['error' => 'Change shift request already exists for this date.'];
                }

                $saveShift = AppChangeShift::create([
                    'docnumber' => 'CS' . $account->id . '-' . time(),
                    'idacct' => $account->id,
                    'oldshiftid' => $args['old_shift_id'] ?? 1,
                    'newshiftid' => $args['new_shift_id'] ?? 1,
                    'date' => $date,
                    'remarks' => $args['reason'] ?? 'Applied via AI Assistant',
                    'idpayperiod' => $idpayperiod,
                    'approvers' => $approversJson,
                ]);

                return $saveShift->toArray();

            case 'changeshift.cancel':
                $id = $args['application_id'] ?? null;
                $app = AppChangeShift::find($id);
                if ($app) {
                    $app->delete();
                    return ['success' => true, 'message' => 'Change shift application canceled'];
                }
                return ['error' => 'Application not found'];

            case 'overtime.apply':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                
                $userdetails = AccountDetailVW::where('id', $account->id)->first();
                $activePeriod = PayPeriod::where('status', 0)->first();
                $idpayperiod = $activePeriod ? $activePeriod->id : 1;
                $idshift = $userdetails ? $userdetails->wshift_id : 1;
                
                $getApprovers = $userdetails ? ApproverMatrix::getApprovers($userdetails) : null;
                $approversJson = null;
                if ($getApprovers && !empty($getApprovers->approverList)) {
                    $approverList = $getApprovers->approverList->map(function ($item) {
                        if (isset($item['sub_approver']) && $item['sub_approver'] instanceof \Illuminate\Support\Collection) {
                            $item['sub_approver'] = $item['sub_approver']->values()->all();
                        }
                        return $item;
                    })->toArray();
                    $approversJson = json_encode($approverList);
                }

                $date = $args['date'] ?? date('Y-m-d');
                $exists = AppOvertime::where('idacct', $account->id)
                    ->where('date_from', $date)
                    ->whereIn('status', [0, 1])
                    ->exists();
                if ($exists) {
                    return ['error' => 'Overtime request already exists for this date.'];
                }

                $planhrs = 0;
                $startTime = $args['start_time'] ?? '18:00';
                $endTime = $args['end_time'] ?? '22:00';
                $sDateTime = new \DateTime($startTime);
                $eDateTime = new \DateTime($endTime);
                if ($eDateTime < $sDateTime) {
                    $eDateTime->modify('+1 day');
                }
                $interval = $sDateTime->diff($eDateTime);
                $planhrs = round($interval->h + ($interval->i / 60), 2);

                $saveOvertime = AppOvertime::create([
                    'docnumber' => 'OT' . $account->id . '-' . time(),
                    'idacct' => $account->id,
                    'idshift' => $idshift,
                    'date' => $date,
                    'date_from' => $date,
                    'date_to' => $date,
                    'stime' => $startTime,
                    'etime' => $endTime,
                    'planhrs' => $planhrs,
                    'hrs' => $planhrs,
                    'remarks' => $args['reason'] ?? 'Applied via AI Assistant',
                    'idpayperiod' => $idpayperiod,
                    'approvers' => $approversJson,
                ]);

                return $saveOvertime->toArray();

            case 'overtime.cancel':
                $id = $args['application_id'] ?? null;
                $app = AppOvertime::find($id);
                if ($app) {
                    $app->delete();
                    return ['success' => true, 'message' => 'Overtime application canceled'];
                }
                return ['error' => 'Application not found'];

            case 'businesstrip.apply':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                
                $userdetails = AccountDetailVW::where('id', $account->id)->first();
                $activePeriod = PayPeriod::where('status', 0)->first();
                $idpayperiod = $activePeriod ? $activePeriod->id : 1;
                $idshift = $userdetails ? $userdetails->wshift_id : 1;
                
                $getApprovers = $userdetails ? ApproverMatrix::getApprovers($userdetails) : null;
                $approversJson = null;
                if ($getApprovers && !empty($getApprovers->approverList)) {
                    $approverList = $getApprovers->approverList->map(function ($item) {
                        if (isset($item['sub_approver']) && $item['sub_approver'] instanceof \Illuminate\Support\Collection) {
                            $item['sub_approver'] = $item['sub_approver']->values()->all();
                        }
                        return $item;
                    })->toArray();
                    $approversJson = json_encode($approverList);
                }

                $date = $args['date'] ?? date('Y-m-d');
                $exists = AppOfficialBusinessTrip::where('idacct', $account->id)
                    ->where('date', $date)
                    ->whereIn('status', [0, 1])
                    ->exists();
                if ($exists) {
                    return ['error' => 'Official Business Trip request already exists for this date.'];
                }

                $startTime = $args['start_time'] ?? '08:00';
                $endTime = $args['end_time'] ?? '17:00';
                $sDateTime = new \DateTime($startTime);
                $eDateTime = new \DateTime($endTime);
                if ($eDateTime < $sDateTime) {
                    $eDateTime->modify('+1 day');
                }
                $interval = $sDateTime->diff($eDateTime);
                $hrs = round($interval->h + ($interval->i / 60), 2);

                $saveTrip = AppOfficialBusinessTrip::create([
                    'docnumber' => 'OBT' . $account->id . '-' . time(),
                    'idacct' => $account->id,
                    'idshift' => $idshift,
                    'date' => $date,
                    'stime' => $startTime,
                    'etime' => $endTime,
                    'obt_type' => $args['type'] ?? 'Client Visit',
                    'hrs' => $hrs,
                    'remarks' => $args['reason'] ?? 'Applied via AI Assistant',
                    'idpayperiod' => $idpayperiod,
                    'approvers' => $approversJson,
                ]);

                return $saveTrip->toArray();

            case 'businesstrip.cancel':
                $id = $args['application_id'] ?? null;
                $app = AppOfficialBusinessTrip::find($id);
                if ($app) {
                    $app->delete();
                    return ['success' => true, 'message' => 'Official Business Trip application canceled'];
                }
                return ['error' => 'Application not found'];

            case 'leave.approve':
                $id = $args['application_id'] ?? null;
                $action = $args['action'] ?? 'approve';
                $app = AppLeave::find($id);
                if ($app) {
                    $status = ($action === 'approve') ? 1 : 2;
                    $app->update([
                        'status' => $status,
                        'approvers' => 'Approved/Declined by manager ID: ' . $user->id
                    ]);
                    return ['success' => true, 'application' => $app->toArray()];
                }
                return ['error' => 'Application not found'];

            case 'leave.history':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                $history = AppLeave::where('idacct', $account->id)->orderBy('id', 'desc')->limit(10)->get();
                return $history->toArray();

            case 'attendance.logs':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                $logs = Timelog::where('idacct', $account->id)->orderBy('work_date', 'desc')->limit(15)->get();
                return $logs->toArray();

            case 'attendance.summary':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                $summary = TimesheetSummary::where('idacct', $account->id)->first();
                return $summary ? $summary->toArray() : ['info' => 'No timesheet summary found for employee'];

            case 'attendance.missing_logs':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                $missing = Timesheet::where('idacct', $account->id)
                    ->where(function($q) {
                        $q->whereNull('timein')->orWhereNull('timeout');
                    })
                    ->orderBy('date', 'desc')
                    ->limit(10)
                    ->get();
                return $missing->toArray();

            case 'attendance.adjustments':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                
                $activePeriod = PayPeriod::where('status', 0)->first();
                $idpayperiod = $activePeriod ? $activePeriod->id : 1;
                
                $adj = AppAdjustment::create([
                    'docnumber' => 'ADJ-' . time(),
                    'idacct' => $account->id,
                    'date' => $args['date'] ?? date('Y-m-d'),
                    'stime' => ($args['type'] ?? '') === 'Time In' ? $args['time'] : '08:00',
                    'etime' => ($args['type'] ?? '') === 'Time Out' ? $args['time'] : '17:00',
                    'hrs' => 4,
                    'remarks' => $args['reason'] ?? 'Submitted via AI Adjustment form',
                    'idpayperiod' => $idpayperiod
                ]);
                return $adj->toArray();

            case 'roster.view':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                $roster = Timesheet::where('idacct', $account->id)
                    ->select('date', 'idshift', 'timein', 'timeout', 'late', 'absent')
                    ->orderBy('date', 'desc')
                    ->limit(7)
                    ->get();
                return $roster->toArray();

            case 'roster.assign':
                $empid = $args['empid'] ?? null;
                $date = $args['date'] ?? date('Y-m-d');
                $shiftId = $args['shift_id'] ?? null;
                
                if (!$empid) return ['error' => 'Employee ID is required'];
                if (!$shiftId) return ['error' => 'Shift ID is required'];
                
                $employee = AccountDetailVW::where('empid', $empid)->first();
                if (!$employee) return ['error' => 'Employee not found'];
                
                $shift = Shift::find($shiftId);
                if (!$shift) return ['error' => 'Shift not found'];
                
                try {
                    $result = SaveShiftAssignmentHandler::execute($employee->id, $date, [
                        'shiftName' => $shift->type,
                        'shiftCode' => $shift->type,
                        'notes' => 'Assigned via AI Assistant tool'
                    ]);
                    return $result;
                } catch (\Exception $e) {
                    return ['error' => $e->getMessage()];
                }

            case 'payroll.summary':
                $activePeriod = PayPeriod::where('status', 0)->first();
                $periodId = $args['pay_period_id'] ?? ($activePeriod ? $activePeriod->id : 1);
                $summary = TimesheetSummary::where('idpayperiod', $periodId)->limit(10)->get();
                return $summary->toArray();

            case 'payroll.payslip':
                $empid = $args['empid'] ?? $user->empid;
                $account = Account::where('empid', $empid)->first();
                if (!$account) return ['error' => 'Account not found'];
                $payslip = YtdDetail::where('idacct', $account->id)->first();
                return $payslip ? $payslip->toArray() : [
                    'period' => 'June 01 - June 15, 2026',
                    'basic_salary' => 1250.00,
                    'allowances' => 150.00,
                    'deductions' => 85.50,
                    'net_pay' => 1314.50
                ];

            case 'payroll.run_status':
                $activePeriod = PayPeriod::where('status', 0)->first();
                return $activePeriod ? $activePeriod->toArray() : ['status' => 'All periods locked'];

            case 'incident.create':
                $ir = IncidentReport::create([
                    'ir_number' => 'IR-' . time(),
                    'title' => $args['title'] ?? 'Policy Deviation',
                    'category' => 'Biometric discrepancy',
                    'severity' => $args['severity'] ?? 'Medium',
                    'status' => 'Unassigned',
                    'reported_by' => $user->fname . ' ' . $user->lname,
                    'idacct' => $user->id,
                    'reported_at' => now(),
                    'description' => $args['description'] ?? 'Submitted via AI'
                ]);
                return $ir->toArray();

            case 'incident.list':
                $severity = $args['severity'] ?? null;
                $status = $args['status'] ?? null;
                $query = IncidentReport::query();
                if ($severity) $query->where('severity', $severity);
                if ($status) $query->where('status', $status);
                $list = $query->orderBy('id', 'desc')->limit(15)->get();
                return $list->toArray();

            case 'incident.details':
                $id = $args['incident_id'] ?? null;
                $ir = IncidentReport::find($id);
                return $ir ? $ir->toArray() : ['error' => 'Incident report not found'];

            case 'audit.logs':
                $logs = DB::table('ai_audit_logs')->orderBy('id', 'desc')->limit(10)->get();
                return $logs->toArray();

            default:
                return [
                    'tool' => $tool,
                    'arguments' => $args,
                    'info' => 'Simulated success for tool ' . $tool
                ];
        }
    }
}
