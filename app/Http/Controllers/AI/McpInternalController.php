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
use App\Models\PayrollRunDetail;
use App\Models\YtdDetail;
use App\Models\Shift;
use App\Models\ApproverMatrix;
use App\Handlers\Shift\SaveShiftAssignmentHandler;
use App\Queries\Payroll\GetEmployeePayslipListQuery;
use App\Queries\Payroll\GetEmployeePayslipQuery;
use App\Policies\McpToolPolicy;
use App\Queries\Ai\GetAiHealthQuery;
use App\Queries\Team\GetManagedEmployeesQuery;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Queries\ChangeShift\HandleChangeShiftQuery;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Queries\Overtime\HandleOvertimeQuery;
use App\Queries\OfficialBusinessTrip\HandleOfficialBusinessTripQuery;
use App\Queries\Leave\HandleLeavesQuery;
use App\Queries\Timesheet\GetDailyMonitoringDashboardQuery;
use App\Queries\Timesheet\GetTimesheetProcessingRosterQuery;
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
     * Execute a legacy (not-yet-migrated) MCP tool for an already-resolved user.
     *
     * This is an IN-PROCESS entry point only — it is called by
     * {@see \App\Services\AIService::executeMcpTool()} and is deliberately not
     * routed. The former `POST /api/mcp/execute` route sat outside
     * `auth:sanctum`, took `user_id` straight from the request body, and was
     * guarded only by a shared token with a working hardcoded default — i.e. it
     * could execute any tool as any employee. External MCP clients use the
     * authenticated `POST /mcp/hrms` endpoint instead.
     *
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>  Always shaped {success: bool, result?: mixed, error?: string}
     */
    public function executeFor(Account $user, string $tool, array $arguments = []): array
    {
        // 1. Validate permissions via Laravel policy
        $isAuthorized = $this->policy->authorize($user, $tool, $arguments);

        // Record in AI Audit logs table
        $startedAt = microtime(true);
        $auditId = DB::table('ai_audit_logs')->insertGetId([
            'user_id' => $user->id,
            'tool_name' => $tool,
            'arguments' => json_encode($arguments),
            'authorized' => $isAuthorized,
            'status' => 'pending',
            'engine' => 'gemini-loop',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!$isAuthorized) {
            DB::table('ai_audit_logs')->where('id', $auditId)->update([
                'status' => 'failed',
                'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
                'error_message' => 'Role-based access control validation failed for tool ' . $tool,
            ]);

            return ['success' => false, 'error' => 'Permission denied. Role cannot execute ' . $tool];
        }

        try {
            // 2. Delegate to appropriate backend services / Mock responses matching DB entities
            $result = $this->runToolLogic($tool, $arguments, $user);

            // Update Audit Log to success
            DB::table('ai_audit_logs')->where('id', $auditId)->update([
                'status' => 'success',
                'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
            ]);

            return ['success' => true, 'result' => $result];

        } catch (\Exception $e) {
            Log::error('MCP Tool Exception in ' . $tool . ': ' . $e->getMessage());

            DB::table('ai_audit_logs')->where('id', $auditId)->update([
                'status' => 'error',
                'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
                'error_message' => $e->getMessage() . "\n" . $e->getTraceAsString(),
            ]);

            return ['success' => false, 'error' => 'Internal Service Error: ' . $e->getMessage()];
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

            case 'adjustment.show_form':
                return [
                    'tool' => 'adjustment-form',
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

            case 'overtime.history':
                $empid = $args['empid'] ?? null;
                $statusFilter = isset($args['status']) ? strtolower($args['status']) : null;
                $statusMap = ['pending' => 0, 'approved' => 1, 'rejected' => 2, 'canceled' => 3];

                $query = AppOvertime::query()
                    ->leftJoin('vw_accounts_details', 'app_overtime.idacct', '=', 'vw_accounts_details.id')
                    ->select([
                        'app_overtime.id',
                        'app_overtime.docnumber',
                        'app_overtime.idacct',
                        'app_overtime.date',
                        'app_overtime.date_from',
                        'app_overtime.date_to',
                        'app_overtime.stime',
                        'app_overtime.etime',
                        'app_overtime.hrs',
                        'app_overtime.planhrs',
                        'app_overtime.remarks',
                        'app_overtime.status',
                        'vw_accounts_details.empid',
                        'vw_accounts_details.fullname',
                        'vw_accounts_details.unit',
                    ]);

                $role = (int) $user->role;
                if ($empid) {
                    $targetAcc = Account::where('empid', $empid)->first();
                    if (!$targetAcc) {
                        return ['error' => 'Employee not found'];
                    }
                    $query->where('app_overtime.idacct', $targetAcc->id);
                } elseif ($role === 2) {
                    // Manager: team + own records
                    $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('id')->toArray();
                    $targetIds = array_unique(array_merge([$user->id], $managedIds));
                    $query->whereIn('app_overtime.idacct', $targetIds ?: [$user->id]);
                } elseif ($role === 3) {
                    // Employee: only own records
                    $query->where('app_overtime.idacct', $user->id);
                }

                if ($statusFilter && isset($statusMap[$statusFilter])) {
                    $query->where('app_overtime.status', $statusMap[$statusFilter]);
                }

                $records = $query->orderBy('app_overtime.id', 'desc')->limit(15)->get();

                return $records->map(function ($row) {
                    $statusLabel = match ((int) $row->status) {
                        0 => 'Pending',
                        1 => 'Approved',
                        2 => 'Rejected',
                        3 => 'Canceled',
                        default => 'Unknown',
                    };

                    return [
                        'id' => $row->id,
                        'docnumber' => $row->docnumber,
                        'employee' => $row->fullname ?? 'N/A',
                        'empid' => $row->empid ?? 'N/A',
                        'unit' => $row->unit ?? 'N/A',
                        'date' => $row->date ?: ($row->date_from ?: 'N/A'),
                        'time' => "{$row->stime} - {$row->etime}",
                        'hours' => (float) ($row->hrs ?: $row->planhrs),
                        'status' => $statusLabel,
                        'reason' => $row->remarks ?? '',
                    ];
                })->toArray();

            case 'overtime.approve':
                $id = $args['application_id'] ?? null;
                $action = strtolower($args['action'] ?? 'approve');
                $app = AppOvertime::find($id);
                if ($app) {
                    $status = ($action === 'approve') ? 1 : 2;
                    $app->update([
                        'status' => $status,
                        'approvers' => 'Approved/Declined by manager ID: ' . $user->id
                    ]);
                    return [
                        'success' => true,
                        'message' => "Overtime application {$app->docnumber} has been {$action}d successfully."
                    ];
                }
                return ['error' => 'Overtime application not found'];

            case 'changeshift.history':
                $empid = $args['empid'] ?? null;
                $query = AppChangeShift::query()
                    ->leftJoin('vw_accounts_details', 'app_shift.idacct', '=', 'vw_accounts_details.id')
                    ->select([
                        'app_shift.id',
                        'app_shift.docnumber',
                        'app_shift.date',
                        'app_shift.oldshiftid',
                        'app_shift.newshiftid',
                        'app_shift.remarks',
                        'app_shift.status',
                        'vw_accounts_details.empid',
                        'vw_accounts_details.fullname',
                    ]);

                $role = (int) $user->role;
                if ($empid) {
                    $targetAcc = Account::where('empid', $empid)->first();
                    if ($targetAcc) $query->where('app_shift.idacct', $targetAcc->id);
                } elseif ($role === 2) {
                    $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('id')->toArray();
                    $targetIds = array_unique(array_merge([$user->id], $managedIds));
                    $query->whereIn('app_shift.idacct', $targetIds ?: [$user->id]);
                } elseif ($role === 3) {
                    $query->where('app_shift.idacct', $user->id);
                }

                $records = $query->orderBy('app_shift.id', 'desc')->limit(15)->get();
                return $records->map(function ($row) {
                    $statusLabel = match ((int) $row->status) {
                        0 => 'Pending',
                        1 => 'Approved',
                        2 => 'Rejected',
                        default => 'Unknown',
                    };
                    return [
                        'id' => $row->id,
                        'docnumber' => $row->docnumber,
                        'employee' => $row->fullname ?? 'N/A',
                        'empid' => $row->empid ?? 'N/A',
                        'date' => $row->date,
                        'status' => $statusLabel,
                        'reason' => $row->remarks ?? '',
                    ];
                })->toArray();

            case 'businesstrip.history':
                $empid = $args['empid'] ?? null;
                $query = AppOfficialBusinessTrip::query()
                    ->leftJoin('vw_accounts_details', 'app_obt.idacct', '=', 'vw_accounts_details.id')
                    ->select([
                        'app_obt.id',
                        'app_obt.docnumber',
                        'app_obt.date',
                        'app_obt.stime',
                        'app_obt.etime',
                        'app_obt.obt_type',
                        'app_obt.remarks',
                        'app_obt.status',
                        'vw_accounts_details.empid',
                        'vw_accounts_details.fullname',
                    ]);

                $role = (int) $user->role;
                if ($empid) {
                    $targetAcc = Account::where('empid', $empid)->first();
                    if ($targetAcc) $query->where('app_obt.idacct', $targetAcc->id);
                } elseif ($role === 2) {
                    $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('id')->toArray();
                    $targetIds = array_unique(array_merge([$user->id], $managedIds));
                    $query->whereIn('app_obt.idacct', $targetIds ?: [$user->id]);
                } elseif ($role === 3) {
                    $query->where('app_obt.idacct', $user->id);
                }

                $records = $query->orderBy('app_obt.id', 'desc')->limit(15)->get();
                return $records->map(function ($row) {
                    $statusLabel = match ((int) $row->status) {
                        0 => 'Pending',
                        1 => 'Approved',
                        2 => 'Rejected',
                        default => 'Unknown',
                    };
                    return [
                        'id' => $row->id,
                        'docnumber' => $row->docnumber,
                        'employee' => $row->fullname ?? 'N/A',
                        'empid' => $row->empid ?? 'N/A',
                        'type' => $row->obt_type ?? 'Official Business Trip',
                        'date' => $row->date,
                        'time' => "{$row->stime} - {$row->etime}",
                        'status' => $statusLabel,
                        'reason' => $row->remarks ?? '',
                    ];
                })->toArray();

            case 'approvals.pending':
            case 'approvals.show_form':
                $type = strtolower($args['type'] ?? 'all');
                $idperiod = $args['idperiod'] ?? $args['cutoff_period_id'] ?? null;
                $page = max(1, (int)($args['page'] ?? 1));
                $perPage = max(1, min(50, (int)($args['per_page'] ?? $args['limit'] ?? 10)));
                $req = [];
                if ($idperiod) {
                    $req['idperiod'] = $idperiod;
                }

                $cutoff_period = HandlePayPeriodQuery::current_payperiod($req);
                $availablePeriods = HandlePayPeriodQuery::timesheet_periods();

                if (!$cutoff_period) {
                    return [
                        'current_page' => 1,
                        'per_page' => $perPage,
                        'total_records' => 0,
                        'total_pages' => 0,
                        'has_next_page' => false,
                        'has_prev_page' => false,
                        'period' => null,
                        'periods' => $availablePeriods,
                        'data' => [],
                    ];
                }

                $periodParam = [
                    'id' => $cutoff_period->id,
                    'period_start' => $cutoff_period->period_start,
                    'period_end' => $cutoff_period->period_end,
                ];

                if (!empty($args['period_start']) && !empty($args['period_end'])) {
                    $periodParam['period_start'] = $args['period_start'];
                    $periodParam['period_end'] = $args['period_end'];
                }

                $pStart = date('M j, Y', strtotime($periodParam['period_start']));
                $pEnd = date('M j, Y', strtotime($periodParam['period_end']));
                $periodData = [
                    'id' => $periodParam['id'],
                    'period_start' => $periodParam['period_start'],
                    'period_end' => $periodParam['period_end'],
                    'label' => "{$pStart} - {$pEnd}",
                ];

                // Run domain approval queries filtered by cutoff period
                $shifts = HandleChangeShiftQuery::pendingApproval($periodParam, false);
                $adjustments = HandleAttendanceAdjustmentQuery::pendingApproval($periodParam);
                $overtime = HandleOvertimeQuery::pendingApproval($periodParam);
                $obt = HandleOfficialBusinessTripQuery::pendingApproval($periodParam);
                $leaves = HandleLeavesQuery::pendingApproval($periodParam);

                $merged = collect([$shifts, $adjustments, $overtime, $obt, $leaves])
                    ->flatten(1)
                    ->filter(fn($item) => is_object($item) || is_array($item));

                if ($type !== 'all') {
                    $aliasMap = [
                        'leave' => 'leave', 'leaves' => 'leave',
                        'overtime' => 'ot', 'ot' => 'ot',
                        'changeshift' => 'cs', 'shift' => 'cs', 'cs' => 'cs',
                        'businesstrip' => 'obt', 'obt' => 'obt',
                        'adjustment' => 'aa', 'adjustments' => 'aa', 'aa' => 'aa'
                    ];
                    $targetAlias = $aliasMap[$type] ?? $type;
                    $merged = $merged->filter(function ($item) use ($targetAlias) {
                        $a = is_object($item) ? ($item->alias ?? '') : ($item['alias'] ?? '');
                        return strtolower($a) === strtolower($targetAlias);
                    });
                }

                $formattedItems = $merged->map(function ($item) {
                    $raw = is_object($item) ? (array) $item : $item;
                    $alias = $raw['alias'] ?? 'leave';

                    $rawName = $raw['name'] ?? 'N/A';
                    $empid = 'N/A';
                    $employee = $rawName;
                    if (preg_match('/^([A-Z0-9\-]+)\s+(.+)$/i', $rawName, $m)) {
                        $empid = $m[1];
                        $employee = $m[2];
                    }

                    $timeStr = '';
                    if (!empty($raw['stime']) && !empty($raw['etime'])) {
                        $timeStr = date('g:i A', strtotime($raw['stime'])) . ' - ' . date('g:i A', strtotime($raw['etime']));
                    }

                    $details = '';
                    if (!empty($raw['days'])) {
                        $details = "{$raw['days']} day(s)";
                    } elseif (!empty($raw['hrs']) || !empty($raw['planhrs'])) {
                        $hrs = $raw['hrs'] ?: $raw['planhrs'];
                        $details = "{$hrs} hrs";
                    } elseif (!empty($raw['shift'])) {
                        $details = "Shift: {$raw['shift']}";
                    }

                    $typeLabel = $raw['type'] ?? (
                        $alias === 'ot' ? 'Overtime' :
                        ($alias === 'cs' ? 'Change Shift' :
                        ($alias === 'obt' ? 'Business Trip' :
                        ($alias === 'aa' ? 'Attendance Adjustment' : 'Leave')))
                    );

                    return [
                        'id' => $raw['id'],
                        'alias' => $alias,
                        'type' => $typeLabel,
                        'docnumber' => $raw['docnumber'] ?? 'N/A',
                        'employee' => $employee,
                        'empid' => $empid,
                        'unit' => $raw['unit'] ?? '',
                        'date' => $raw['date'] ?? 'N/A',
                        'time' => $timeStr,
                        'details' => $details,
                        'reason' => $raw['remarks'] ?? '',
                        'pending' => $raw['pending'] ?? 1,
                    ];
                })->values()->toArray();

                $totalCount = count($formattedItems);
                $totalPages = (int) ceil($totalCount / $perPage);
                $paginatedItems = array_slice($formattedItems, ($page - 1) * $perPage, $perPage);

                return [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total_records' => $totalCount,
                    'total_pages' => $totalPages,
                    'has_next_page' => $page < $totalPages,
                    'has_prev_page' => $page > 1,
                    'period' => $periodData,
                    'periods' => $availablePeriods,
                    'data' => $formattedItems,
                    'paginated_data' => $paginatedItems,
                ];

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
                $empid = $args['empid'] ?? null;
                $role = (int) $user->role;
                $idperiod = $args['idperiod'] ?? $args['cutoff_period_id'] ?? null;
                $startDate = $args['start_date'] ?? $args['startDate'] ?? null;
                $endDate = $args['end_date'] ?? $args['endDate'] ?? null;
                $targetDate = $args['date'] ?? null;
                $page = max(1, (int)($args['page'] ?? 1));
                $perPage = max(1, min(50, (int)($args['per_page'] ?? $args['limit'] ?? 10)));

                $req = [];
                if ($idperiod) {
                    $req['idperiod'] = $idperiod;
                }
                $currentPeriod = HandlePayPeriodQuery::current_payperiod($req);

                $query = Timesheet::leftJoin('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
                    ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id');

                if ($empid) {
                    $account = Account::where('empid', $empid)->first();
                    if ($account) {
                        $query->where('timesheet.idacct', $account->id);
                    }
                } elseif ($role === 2) {
                    $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('id')->toArray();
                    $query->whereIn('timesheet.idacct', array_unique(array_merge([$user->id], $managedIds ?: [$user->id])));
                } elseif ($role === 3) {
                    $query->where('timesheet.idacct', $user->id);
                }

                if ($targetDate) {
                    $query->where('timesheet.date', $targetDate);
                } elseif ($startDate && $endDate) {
                    $query->whereBetween('timesheet.date', [$startDate, $endDate]);
                } elseif ($startDate) {
                    $query->where('timesheet.date', '>=', $startDate);
                } elseif ($currentPeriod) {
                    if (!empty($currentPeriod->id)) {
                        $query->where(function($q) use ($currentPeriod) {
                            $q->where('timesheet.idpayperiod', $currentPeriod->id)
                              ->orWhereBetween('timesheet.date', [$currentPeriod->period_start, $currentPeriod->period_end]);
                        });
                    } else {
                        $query->whereBetween('timesheet.date', [$currentPeriod->period_start, $currentPeriod->period_end]);
                    }
                }

                // If filter yielded 0 logs, fallback to most recent active logs
                if ((clone $query)->count() === 0) {
                    $query = Timesheet::leftJoin('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
                        ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id');
                    if ($empid) {
                        $account = Account::where('empid', $empid)->first();
                        if ($account) $query->where('timesheet.idacct', $account->id);
                    } elseif ($role === 2) {
                        $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('id')->toArray();
                        $query->whereIn('timesheet.idacct', array_unique(array_merge([$user->id], $managedIds ?: [$user->id])));
                    } elseif ($role === 3) {
                        $query->where('timesheet.idacct', $user->id);
                    }
                }

                $query->where(function($q) {
                    $q->whereNotNull('timesheet.timein')
                      ->orWhereNotNull('timesheet.timeout')
                      ->orWhere('timesheet.absent', '>', 0)
                      ->orWhere('timesheet.late', '>', 0);
                });

                $totalCount = (clone $query)->count();
                $totalPages = (int) ceil($totalCount / $perPage);

                $sampleLogs = $query->select([
                    'timesheet.id',
                    'timesheet.date',
                    'timesheet.timein',
                    'timesheet.timeout',
                    'timesheet.late',
                    'timesheet.ut',
                    'timesheet.absent',
                    'timesheet.reghrs',
                    'shift.type as shift',
                    'vw_accounts_details.fullname as employee',
                    'vw_accounts_details.empid',
                    'vw_accounts_details.unit',
                ])
                ->orderBy('timesheet.date', 'desc')
                ->orderBy('timesheet.id', 'desc')
                ->limit(5)
                ->get();

                $mappedSample = $sampleLogs->map(function ($row) {
                    $hasIn = !empty($row->timein) && $row->timein !== '--:--';
                    $hasOut = !empty($row->timeout) && $row->timeout !== '--:--';
                    $isLate = (float)$row->late > 0;
                    
                    $status = 'Absent';
                    if ($hasIn && $hasOut) {
                        $status = $isLate ? 'Late' : 'Present';
                    } elseif ($hasIn && !$hasOut) {
                        $status = 'Under Review (Missing Out)';
                    } elseif ((float)$row->absent > 0) {
                        $status = 'Absent';
                    }

                    return [
                        'id' => $row->id,
                        'date' => $row->date ? (is_string($row->date) ? $row->date : $row->date->format('Y-m-d')) : 'N/A',
                        'time_in' => $hasIn ? $row->timein : '--:--',
                        'time_out' => $hasOut ? $row->timeout : '--:--',
                        'late_minutes' => (int)round((float)$row->late * 60),
                        'status' => $status,
                        'shift' => $row->shift ?? 'Standard Shift',
                        'employee' => $row->employee ?? 'N/A',
                        'empid' => $row->empid ?? 'N/A',
                        'unit' => $row->unit ?? '',
                    ];
                })->toArray();

                $periodLabel = $currentPeriod ? ($currentPeriod->period_start . ' to ' . $currentPeriod->period_end) : 'Current Period';

                return [
                    'cutoff_period' => $periodLabel,
                    'period_id' => $currentPeriod->id ?? null,
                    'period_start' => $currentPeriod->period_start ?? null,
                    'period_end' => $currentPeriod->period_end ?? null,
                    'total_records' => $totalCount,
                    'message' => "Found {$totalCount} workforce attendance records for {$periodLabel}. The interactive card displays all records with search and pagination.",
                ];

            case 'attendance.summary':
                $empid = $args['empid'] ?? null;
                $role = (int) $user->role;
                $rosterParams = [];
                if (!empty($args['idperiod'])) $rosterParams['idperiod'] = $args['idperiod'];
                if (!empty($args['cutoff_period_id'])) $rosterParams['idperiod'] = $args['cutoff_period_id'];
                if (!empty($args['from'])) $rosterParams['from'] = $args['from'];
                if (!empty($args['to'])) $rosterParams['to'] = $args['to'];

                $rosterResult = GetTimesheetProcessingRosterQuery::execute($rosterParams);
                $employees = $rosterResult['employees'] ?? [];
                $cutoff_period = $rosterResult['period'] ?? null;
                $periodLabel = ($cutoff_period && !empty($cutoff_period['period_start']) && !empty($cutoff_period['period_end']))
                    ? ($cutoff_period['period_start'] . ' to ' . $cutoff_period['period_end'])
                    : 'Current Period';

                $managedIds = null;
                if ($role === 2) {
                    $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('empid')->toArray();
                    $managedIds[] = $user->empid;
                }

                $filtered = array_values(array_filter($employees, function ($emp) use ($role, $user, $managedIds, $empid) {
                    if ($empid && strval($emp['empid']) !== strval($empid)) {
                        return false;
                    }
                    if ($role === 3) {
                        if (strval($emp['empid']) !== strval($user->empid)) return false;
                    } elseif ($role === 2 && $managedIds) {
                        if (!in_array($emp['empid'], $managedIds, true)) return false;
                    }
                    return true;
                }));

                $totalCount = count($filtered);

                return [
                    'cutoff_period' => $periodLabel,
                    'period_id' => $cutoff_period['id'] ?? null,
                    'period_start' => $cutoff_period['period_start'] ?? null,
                    'period_end' => $cutoff_period['period_end'] ?? null,
                    'from' => $cutoff_period['period_start'] ?? null,
                    'to' => $cutoff_period['period_end'] ?? null,
                    'total_records' => $totalCount,
                    'message' => "Found {$totalCount} workforce timesheet summary records for {$periodLabel}. The interactive card displays all records with search and pagination.",
                ];

            case 'attendance.missing_logs':
                $empid = $args['empid'] ?? null;
                $role = (int) $user->role;
                $idperiod = $args['idperiod'] ?? $args['cutoff_period_id'] ?? null;
                $page = max(1, (int)($args['page'] ?? 1));
                $perPage = max(1, min(50, (int)($args['per_page'] ?? $args['limit'] ?? 10)));

                $req = [];
                if ($idperiod) {
                    $req['idperiod'] = $idperiod;
                }
                $currentPeriod = HandlePayPeriodQuery::current_payperiod($req);

                if ($empid) {
                    $account = Account::where('empid', $empid)->first();
                    if (!$account) return ['error' => 'Account not found'];
                    $q = Timesheet::where('idacct', $account->id)
                        ->where(function($sq) {
                            $sq->whereNull('timein')->orWhereNull('timeout');
                        });
                    if ($currentPeriod) {
                        $q->whereBetween('date', [$currentPeriod->period_start, $currentPeriod->period_end]);
                    }
                    $totalCount = (clone $q)->count();
                    $totalPages = (int) ceil($totalCount / $perPage);
                    $missing = $q->orderBy('date', 'desc')->offset(($page - 1) * $perPage)->limit($perPage)->get();
                    return [
                        'current_page' => $page,
                        'per_page' => $perPage,
                        'total_records' => $totalCount,
                        'total_pages' => $totalPages,
                        'has_next_page' => $page < $totalPages,
                        'has_prev_page' => $page > 1,
                        'missing' => $missing->toArray(),
                    ];
                }
                if (in_array($role, [1, 2, 4, 5, 7], true)) {
                    $q = Timesheet::leftJoin('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id');
                    if ($role === 2) {
                        $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('id')->toArray();
                        $q->whereIn('timesheet.idacct', array_unique(array_merge([$user->id], $managedIds ?: [$user->id])));
                    }
                    if ($currentPeriod) {
                        $q->whereBetween('timesheet.date', [$currentPeriod->period_start, $currentPeriod->period_end]);
                    }
                    $q->where(function($sq) {
                        $sq->whereNull('timesheet.timein')->orWhereNull('timesheet.timeout');
                    });
                    $totalCount = (clone $q)->count();
                    $totalPages = (int) ceil($totalCount / $perPage);
                    $missing = $q->select([
                            'timesheet.id',
                            'timesheet.date',
                            'timesheet.timein',
                            'timesheet.timeout',
                            'vw_accounts_details.fullname as employee',
                            'vw_accounts_details.empid',
                            'vw_accounts_details.unit',
                        ])
                        ->orderBy('timesheet.date', 'desc')
                        ->offset(($page - 1) * $perPage)
                        ->limit($perPage)
                        ->get();
                    return [
                        'current_page' => $page,
                        'per_page' => $perPage,
                        'total_records' => $totalCount,
                        'total_pages' => $totalPages,
                        'has_next_page' => $page < $totalPages,
                        'has_prev_page' => $page > 1,
                        'missing' => $missing->toArray(),
                    ];
                }
                $q = Timesheet::where('idacct', $user->id)
                    ->where(function($sq) {
                        $sq->whereNull('timein')->orWhereNull('timeout');
                    });
                if ($currentPeriod) {
                    $q->whereBetween('date', [$currentPeriod->period_start, $currentPeriod->period_end]);
                }
                $totalCount = (clone $q)->count();
                $totalPages = (int) ceil($totalCount / $perPage);
                $missing = $q->orderBy('date', 'desc')->offset(($page - 1) * $perPage)->limit($perPage)->get();
                return [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total_records' => $totalCount,
                    'total_pages' => $totalPages,
                    'has_next_page' => $page < $totalPages,
                    'has_prev_page' => $page > 1,
                    'missing' => $missing->toArray(),
                ];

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
                $empid = $args['empid'] ?? null;
                $role = (int) $user->role;
                if ($empid) {
                    $account = Account::where('empid', $empid)->first();
                    if (!$account) return ['error' => 'Account not found'];
                    $roster = Timesheet::leftJoin('shift', 'timesheet.idshift', '=', 'shift.id')
                        ->where('timesheet.idacct', $account->id)
                        ->select('timesheet.date', 'timesheet.idshift', 'shift.type as shift_name', 'timesheet.timein', 'timesheet.timeout', 'timesheet.late', 'timesheet.absent')
                        ->orderBy('timesheet.date', 'desc')
                        ->limit(7)
                        ->get();
                    return $roster->toArray();
                }
                if (in_array($role, [1, 2, 4, 5, 7], true)) {
                    $q = Timesheet::leftJoin('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
                        ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id');
                    if ($role === 2) {
                        $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('id')->toArray();
                        $q->whereIn('timesheet.idacct', array_unique(array_merge([$user->id], $managedIds ?: [$user->id])));
                    }
                    $roster = $q->select([
                        'timesheet.date',
                        'vw_accounts_details.fullname as employee',
                        'vw_accounts_details.empid',
                        'shift.type as shift',
                        'timesheet.timein',
                        'timesheet.timeout',
                        'timesheet.late',
                        'timesheet.absent',
                    ])
                    ->orderBy('timesheet.date', 'desc')
                    ->limit(15)
                    ->get();
                    return $roster->toArray();
                }
                $roster = Timesheet::where('idacct', $user->id)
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

                // Reuses the queries behind /api/employee/payslips — the same
                // source the Payslip page renders. This used to read
                // `ytd_details`, which is the year-end BIR annualisation table,
                // not a payslip: it returned nothing for everyone, and the
                // hardcoded fallback that has since been removed hid that.
                $wanted = $args['payslip_id'] ?? $args['pay_period_id'] ?? null;

                if ($wanted !== null && $wanted !== '') {
                    // Resolve the reference against THIS account's own released
                    // payslips. GetEmployeePayslipQuery's id lookup is not
                    // account-scoped, and a request carrying only an id has no
                    // empid for the policy's self-only gate to check — so without
                    // this filter the model could fetch another employee's
                    // payslip by passing its id.
                    $detail = PayrollRunDetail::where('idacct', $account->id)
                        ->whereNotNull('released_at')
                        ->where(function ($q) use ($wanted) {
                            // The list exposes payroll_run_detail.id; accept a
                            // pay-period id too, since the model may use either.
                            $q->where('id', $wanted)->orWhere('idpayperiod', $wanted);
                        })
                        ->first();

                    if (!$detail) {
                        return ['error' => 'No released payslip matching that period is on record for this employee.'];
                    }

                    try {
                        $full = GetEmployeePayslipQuery::execute(['id' => $detail->id]);
                    } catch (\Exception $e) {
                        Log::error('Payslip detail lookup failed: ' . $e->getMessage());
                        return ['error' => 'That payslip could not be retrieved.'];
                    }

                    // Hand the model only what a spoken answer needs. The full
                    // query also returns company details, signatories, and the
                    // employee record, which are for the printed payslip — here
                    // they are just tokens the model may repeat back oddly.
                    $period = $full['period'] ?? [];

                    return [
                        'coverage' => $period['coverage'] ?? null,
                        'date_issued' => $period['date_issued'] ?? null,
                        'gross_pay' => $period['gross'] ?? null,
                        'total_deductions' => $period['deductions'] ?? null,
                        'net_pay' => $period['net'] ?? null,
                        'earnings' => $period['earnings'] ?? [],
                        'deductions' => $period['deduction_items'] ?? [],
                        'year_to_date' => $full['ytd'] ?? null,
                    ];
                }

                // No reference given: the released payslips for the current year,
                // falling back a year so a January question still finds December.
                $periods = GetEmployeePayslipListQuery::execute(['idacct' => $account->id]);

                if (empty($periods)) {
                    $periods = GetEmployeePayslipListQuery::execute([
                        'idacct' => $account->id,
                        'year' => (int) date('Y') - 1,
                    ]);
                }

                if (empty($periods)) {
                    return ['error' => 'No released payslip is on record for this employee yet.'];
                }

                return ['payslips' => $periods];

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
                // Same aggregate the admin health panel reads, so an admin
                // asking the assistant gets the real record rather than the
                // last ten raw rows.
                return GetAiHealthQuery::execute([
                    'start' => $args['start'] ?? now()->subDays(7)->toDateString(),
                    'end' => $args['end'] ?? now()->toDateString(),
                ]);

            default:
                // Not reachable while every declared tool has a case above, but a
                // tool added to the catalog without one must not be reported to
                // the model as a success it can then describe to the user.
                return ['error' => 'Tool ' . $tool . ' is not implemented.'];
        }
    }
}
