<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\AccountLeave;
use App\Models\AppLeave;
use App\Models\AppOvertime;
use App\Models\AppChangeShift;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AttendanceException;
use App\Models\TimesheetSummary;
use App\Models\LeaveLedgerEntry;
use App\Models\TkFinalPayAudit;
use App\Models\TkFinalPayAuditTrail;
use Illuminate\Support\Facades\DB;

class GetSeparatedEmployeesQuery extends Query
{
    public static function execute($params = [])
    {
        $search = $params['search'] ?? null;
        $status = $params['status'] ?? null;
        $reason = $params['reason'] ?? null;

        // Build query for separated employees
        $query = AccountDetailVW::query()
            ->leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->leftJoin('positions', 'vw_accounts_details.pos_id', '=', 'positions.id')
            ->leftJoin('tk_final_pay_audits', 'vw_accounts_details.id', '=', 'tk_final_pay_audits.account_id')
            ->whereNotNull('vw_accounts_details.separation_date')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.lname',
                'vw_accounts_details.fname',
                'vw_accounts_details.mname',
                'vw_accounts_details.unit as department',
                'positions.name as position',
                'vw_accounts_details.separation_date',
                'vw_accounts_details.hire_date',
                'vw_accounts_details.salary',
                'vw_accounts_details.daysmonth',
                'tk_final_pay_audits.status as audit_status',
                'tk_final_pay_audits.separation_type',
                'tk_final_pay_audits.daily_rate',
                'tk_final_pay_audits.attendance_verified',
                'tk_final_pay_audits.leave_balances_verified',
                'tk_final_pay_audits.missing_logs_resolved',
                'tk_final_pay_audits.payroll_adjustments_reviewed',
                'tk_final_pay_audits.employee_cleared',
                'tk_final_pay_audits.ready_for_endorsement'
            );

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%");
            });
        }

        if ($status && $status !== 'All') {
            $query->where(function ($q) use ($status) {
                if ($status === 'Draft') {
                    $q->whereNull('tk_final_pay_audits.status')
                      ->orWhere('tk_final_pay_audits.status', 'Draft');
                } else {
                    $q->where('tk_final_pay_audits.status', $status);
                }
            });
        }

        if ($reason && $reason !== 'All') {
            $query->where('tk_final_pay_audits.separation_type', $reason);
        }

        $employees = $query->orderBy('vw_accounts_details.lname', 'asc')->get();

        return $employees->map(function ($emp) {
            $accountId = $emp->id;

            // Load daily rate
            $daysMonth = (float)($emp->daysmonth ?? 26.0833);
            $dailyRate = $daysMonth > 0 ? (float)($emp->salary / $daysMonth) : 0.00;
            if ($emp->daily_rate !== null) {
                $dailyRate = (float)$emp->daily_rate;
            }

            // Checklist mapping
            $checklist = [
                'attendanceVerified' => (bool)($emp->attendance_verified ?? false),
                'leaveBalancesVerified' => (bool)($emp->leave_balances_verified ?? false),
                'missingLogsResolved' => (bool)($emp->missing_logs_resolved ?? false),
                'payrollAdjustmentsReviewed' => (bool)($emp->payroll_adjustments_reviewed ?? false),
                'employeeCleared' => (bool)($emp->employee_cleared ?? false),
                'readyForEndorsement' => (bool)($emp->ready_for_endorsement ?? false),
            ];

            // 1. Fetch leave balances and code/names
            $leaveCounts = AppLeave::select('idleave', 'idacct')
                ->selectRaw('SUM(CASE WHEN `status` = 1 THEN 1 ELSE 0 END) AS used')
                ->selectRaw('SUM(CASE WHEN `status` = 0 THEN 1 ELSE 0 END) AS pending')
                ->where('idacct', $accountId)
                ->groupBy('idleave', 'idacct');

            $leaveBalances = AccountLeave::from('account_leaves AS a')
                ->leftJoinSub($leaveCounts, 'lc', function ($join) {
                    $join->on('a.idleave', '=', 'lc.idleave')
                         ->on('a.idacct', '=', 'lc.idacct');
                })
                ->leftJoin('leaves AS c', 'a.idleave', '=', 'c.id')
                ->select(
                    'c.alias as code',
                    'c.type as name',
                    'c.is_final_pay_convertible as eligible',
                    'a.entitle',
                    DB::raw('a.entitle - IFNULL(lc.used, 0) AS balance')
                )
                ->where('a.idacct', $accountId)
                ->get()
                ->map(function ($b) {
                    return [
                        'code' => $b->code ?? 'Other',
                        'name' => $b->name ?? 'Other Leave',
                        'eligible' => (bool)($b->eligible ?? false),
                        'balance' => (float)$b->balance,
                    ];
                })
                ->toArray();

            // 2. Fetch leave ledger history
            $leaveLedger = LeaveLedgerEntry::leftJoin('leaves', 'leave_ledger_entries.idleave', '=', 'leaves.id')
                ->select(
                    'leave_ledger_entries.date',
                    'leaves.alias as type',
                    'leave_ledger_entries.type as action_type',
                    'leave_ledger_entries.change',
                    'leave_ledger_entries.remarks'
                )
                ->where('leave_ledger_entries.idacct', $accountId)
                ->orderBy('leave_ledger_entries.date', 'desc')
                ->get()
                ->map(function ($l) {
                    return [
                        'date' => $l->date,
                        'type' => $l->type ?? 'Other',
                        'change' => (float)$l->change,
                        'description' => $l->remarks ?? ($l->action_type . ' Adjustment'),
                    ];
                })
                ->toArray();

            // 3. Fetch attendance summaries
            $summarySums = TimesheetSummary::where('idacct', $accountId)
                ->selectRaw('SUM(late_hrs) as late_hrs')
                ->selectRaw('SUM(ut_hrs) as ut_hrs')
                ->selectRaw('SUM(absents) as absents')
                ->selectRaw('SUM(ot_hrs) as ot_hrs')
                ->selectRaw('SUM(np_npreg + np_rd + np_sh + np_shrd + np_lh + np_lhrd + np_lsh + np_lshrd) as np_hrs')
                ->selectRaw('SUM(h_sh + h_shrd + h_lh + h_lhrd + h_lsh + h_lshrd) as h_hrs')
                ->first();

            // Exceptions / Missing logs count
            $missingLogsCount = AttendanceException::where('idacct', $accountId)
                ->whereNull('resolved_at')
                ->count();

            // Pending applications count
            $pendingLeaves = AppLeave::where('idacct', $accountId)->where('status', 0)->count();
            $pendingOvertimes = AppOvertime::where('idacct', $accountId)->where('status', 0)->count();
            $pendingShifts = AppChangeShift::where('idacct', $accountId)->where('status', 0)->count();
            $pendingObt = AppOfficialBusinessTrip::where('idacct', $accountId)->where('status', 0)->count();

            $pendingApplicationsCount = $pendingLeaves + $pendingOvertimes + $pendingShifts + $pendingObt;
            $unapprovedLeaves = AppLeave::where('idacct', $accountId)->where('status', 2)->count(); // disapproved/unapproved

            $attendance = [
                'missingLogsCount' => $missingLogsCount,
                'pendingApplicationsCount' => $pendingApplicationsCount,
                'unapprovedLeaves' => $unapprovedLeaves,
                'tardinessHours' => (float)($summarySums->late_hrs ?? 0.0),
                'undertimeHours' => (float)($summarySums->ut_hrs ?? 0.0),
                'absencesDays' => (float)($summarySums->absents ?? 0.0),
                'overtimeHours' => (float)($summarySums->ot_hrs ?? 0.0),
                'nightDifferentialHours' => (float)($summarySums->np_hrs ?? 0.0),
                'holidayDays' => (float)(($summarySums->h_hrs ?? 0.0) / 8.0),
            ];

            // 4. Fetch audit trail timeline logs
            $auditLogs = TkFinalPayAuditTrail::where('account_id', $accountId)
                ->orderBy('timestamp', 'desc')
                ->get()
                ->map(function ($log) {
                    return [
                        'id' => $log->id,
                        'user' => $log->user,
                        'action' => $log->action,
                        'timestamp' => $log->timestamp->toIso8601String(),
                        'remarks' => $log->remarks,
                    ];
                })
                ->toArray();

            $payroll = [
                'lwopDays' => (int)($summarySums->absents ?? 0),
                'deductions' => (float)(($summarySums->absents ?? 0) * $dailyRate),
                'outstandingAdjustments' => [],
                'pendingCorrections' => $pendingApplicationsCount,
                'cutoffCoverage' => 'Current Cutoff',
            ];

            return [
                'id' => $emp->empid,
                'empid' => $emp->empid,
                'db_id' => $accountId,
                'fullname' => $emp->fullname,
                'lname' => $emp->lname,
                'fname' => $emp->fname,
                'mname' => $emp->mname,
                'department' => $emp->department ?? 'General',
                'unit' => $emp->department ?? 'General',
                'position' => $emp->position ?? 'Staff',
                'separationType' => $emp->separation_type ?? 'Resignation',
                'effectiveDate' => $emp->separation_date ? $emp->separation_date : null,
                'lastWorkingDate' => $emp->separation_date ? $emp->separation_date : null,
                'status' => $emp->audit_status ?? 'Draft',
                'dailyRate' => $dailyRate,
                'checklist' => $checklist,
                'attendance' => $attendance,
                'leaves' => [
                    'balances' => $leaveBalances,
                    'usageHistory' => $leaveLedger,
                    'pendingRequests' => $pendingLeaves,
                    'approvedRequests' => AppLeave::where('idacct', $accountId)->where('status', 1)->count(),
                ],
                'payroll' => $payroll,
                'auditTrail' => $auditLogs,
                'auditLogs' => $auditLogs,
            ];
        });
    }
}
