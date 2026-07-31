<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetLeaveAdjustmentReportQuery extends Query
{
    public static function execute($params = [])
    {
        $search        = $params['search'] ?? null;
        $department    = $params['department'] ?? null;
        $leaveType     = $params['leave_type'] ?? null;
        $status        = $params['status'] ?? null;
        $payrollStatus = $params['payroll_status'] ?? null;
        $periodId      = $params['pay_period'] ?? ($params['idperiod'] ?? null);
        $dateFrom      = $params['date_from'] ?? ($params['from'] ?? null);
        $dateTo        = $params['date_to'] ?? ($params['to'] ?? null);
        $page          = (int)($params['page'] ?? 1);
        $empPage       = (int)($params['emp_page'] ?? 1);
        $perPage       = (int)($params['per_page'] ?? ($params['perPage'] ?? ($params['entries'] ?? 15)));
        if ($perPage <= 0) {
            $perPage = 15;
        }

        // ── Base Query Builder Helper for Leave Applications (app_leave) ────────
        $buildFilteredQuery = function () use ($search, $department, $leaveType, $status, $payrollStatus, $periodId, $dateFrom, $dateTo) {
            $q = DB::table('app_leave AS al')
                ->leftJoin('vw_accounts_details AS wad', 'al.idacct', '=', 'wad.id')
                ->leftJoin('leaves AS l', 'al.idleave', '=', 'l.id')
                ->leftJoin('shift AS s', 'al.idshift', '=', 's.id')
                ->leftJoin('payroll_period AS pp', 'al.idpayperiod', '=', 'pp.id')
                ->leftJoin('vw_accounts_details AS approver_wad', 'al.cancelby', '=', 'approver_wad.id');

            if ($search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('wad.empid', 'like', "%{$search}%")
                       ->orWhere('wad.fullname', 'like', "%{$search}%")
                       ->orWhere('wad.unit', 'like', "%{$search}%")
                       ->orWhere('wad.position', 'like', "%{$search}%")
                       ->orWhere('al.docnumber', 'like', "%{$search}%")
                       ->orWhere('l.type', 'like', "%{$search}%")
                       ->orWhere('l.alias', 'like', "%{$search}%")
                       ->orWhere('al.remarks', 'like', "%{$search}%");
                });
            }

            if ($department && $department !== 'All Departments') {
                $q->where('wad.unit', $department);
            }

            if ($leaveType && $leaveType !== 'All Leave Types') {
                $q->where(function ($lq) use ($leaveType) {
                    $lq->where('l.type', $leaveType)
                       ->orWhere('l.alias', $leaveType);
                });
            }

            if ($status && $status !== 'All Statuses') {
                if ($status === 'Approved' || $status === '1') {
                    $q->where('al.status', 1);
                } elseif ($status === 'Pending' || $status === '0') {
                    $q->where('al.status', 0);
                } elseif ($status === 'Disapproved' || $status === 'Rejected' || $status === '2') {
                    $q->where('al.status', 2);
                }
            }

            if ($payrollStatus && $payrollStatus !== 'All Payroll Statuses') {
                if ($payrollStatus === 'Processed') {
                    $q->where('pp.pay_process_status', 1);
                } elseif ($payrollStatus === 'Pending' || $payrollStatus === 'Pending Cut-off') {
                    $q->where(function ($sq) {
                        $sq->whereNull('pp.pay_process_status')->orWhere('pp.pay_process_status', 0);
                    });
                }
            }

            if ($periodId) {
                $q->where('al.idpayperiod', $periodId);
            }

            if ($dateFrom) {
                $q->where('al.date', '>=', $dateFrom);
            }

            if ($dateTo) {
                $q->where('al.date', '<=', $dateTo);
            }

            return $q;
        };

        // ── Map Status Label Helper ──────────────────────────────────────────
        $mapStatusLabel = function ($statusCode) {
            switch ((int)$statusCode) {
                case 1:
                    return 'Approved';
                case 2:
                    return 'Disapproved';
                case 0:
                default:
                    return 'Pending';
            }
        };

        // ── Map Duration Label Helper ────────────────────────────────────────
        $mapDurationLabel = function ($idTimeLeaveType, $hrs, $days) {
            $h = $hrs ? (float)$hrs : 8.0;
            $d = $days ? (float)$days : 1.0;
            switch ((int)$idTimeLeaveType) {
                case 2:
                    return "Half Day AM ({$h} hrs)";
                case 3:
                    return "Half Day PM ({$h} hrs)";
                case 4:
                    return "Undertime Leave ({$h} hrs)";
                case 1:
                default:
                    return "Whole Day ({$h} hrs)";
            }
        };

        // ── Fetch Filtered Records ───────────
        $rawRows = $buildFilteredQuery()
            ->select(
                'al.id',
                'al.docnumber',
                'al.idacct',
                'wad.empid',
                'wad.fullname',
                'wad.unit AS department',
                'wad.position',
                'al.date',
                'al.idleave',
                'l.type AS leave_type_name',
                'l.alias AS leave_alias',
                'al.idtimeleavetype',
                'al.hrs',
                'al.days',
                'al.remarks',
                'al.status',
                'al.idpayperiod',
                'pp.period_start',
                'pp.period_end',
                'pp.pay_process_status',
                'approver_wad.fullname AS approver_name',
                'al.date_approve',
                'al.created_at'
            )
            ->orderBy('al.date', 'desc')
            ->orderBy('al.id', 'desc')
            ->get();

        // Map Database Rows to Response Records
        $mappedRecords = $rawRows->map(function ($r) use ($mapStatusLabel, $mapDurationLabel) {
            $payPeriodLabel = 'Flexible / Unassigned';
            if ($r->period_start && $r->period_end) {
                $pStart = date('M j, Y', strtotime($r->period_start));
                $pEnd   = date('M j, Y', strtotime($r->period_end));
                $payPeriodLabel = "{$pStart} - {$pEnd}";
            }

            $leaveName = $r->leave_type_name ?: ($r->leave_alias ?: 'Vacation Leave');
            $hrs  = $r->hrs ? (float)$r->hrs : 8.0;
            $days = $r->days ? (float)$r->days : 1.0;
            $durationLabel = $mapDurationLabel($r->idtimeleavetype, $hrs, $days);
            $withPay = !str_contains(strtolower($leaveName), 'without pay') && !str_contains(strtolower($leaveName), 'lwop');

            return [
                'id'              => $r->id,
                'docnumber'       => $r->docnumber ?: 'LV-' . str_pad($r->id, 5, '0', STR_PAD_LEFT),
                'idacct'          => (int)$r->idacct,
                'empid'           => $r->empid ?: ('EMP-' . $r->idacct),
                'fullname'        => $r->fullname ?: 'Unknown Employee',
                'department'      => $r->department ?: 'General',
                'position'        => $r->position ?: 'Employee',
                'date'            => $r->date ?: date('Y-m-d'),
                'idleave'         => (int)$r->idleave,
                'leave_name'      => $leaveName,
                'idtimeleavetype' => (int)($r->idtimeleavetype ?? 1),
                'duration_label'  => $durationLabel,
                'hrs'             => $hrs,
                'days'            => $days,
                'with_pay'        => $withPay,
                'remarks'         => $r->remarks ?: 'No leave reason provided',
                'status'          => (int)$r->status,
                'status_label'    => $mapStatusLabel($r->status),
                'payroll_status'  => (int)$r->pay_process_status === 1 ? 'Processed' : 'Pending',
                'idpayperiod'     => (int)$r->idpayperiod,
                'pay_period'      => $payPeriodLabel,
                'approved_by'     => $r->approver_name ?: null,
                'date_approve'    => $r->date_approve ? date('Y-m-d H:i', strtotime($r->date_approve)) : null,
                'created_at'      => $r->created_at ? date('Y-m-d H:i', strtotime($r->created_at)) : date('Y-m-d H:i')
            ];
        });

        // ── Logs Pagination ──────────────────────────────────────────────────
        $totalRecords = $mappedRecords->count();
        $lastPage     = (int)ceil($totalRecords / $perPage);
        if ($lastPage < 1) $lastPage = 1;
        if ($page > $lastPage) $page = $lastPage;

        $pagedData = $mappedRecords->slice(($page - 1) * $perPage, $perPage)->values()->all();

        // ── Employee Summary Aggregation ─────────────────────────────────────
        $employeeGroups = $mappedRecords->groupBy('idacct');
        $employeeSummaries = [];

        foreach ($employeeGroups as $idacct => $empRecs) {
            $first = $empRecs->first();
            $approvedCount = $empRecs->where('status', 1)->count();
            $pendingCount  = $empRecs->where('status', 0)->count();
            $totalApprDays = $empRecs->where('status', 1)->sum('days');
            $latestDate    = $empRecs->max('date');

            $employeeSummaries[] = [
                'idacct'                 => (int)$idacct,
                'empid'                  => $first['empid'],
                'fullname'               => $first['fullname'],
                'department'             => $first['department'],
                'position'               => $first['position'],
                'total_leave_requests'   => $empRecs->count(),
                'approved_leave_requests'=> $approvedCount,
                'pending_leave_requests' => $pendingCount,
                'total_leave_days'       => round($totalApprDays, 2),
                'latest_leave_date'      => $latestDate ?: 'N/A'
            ];
        }

        $totalEmpSummaries = count($employeeSummaries);
        $empLastPage       = (int)ceil($totalEmpSummaries / $perPage);
        if ($empLastPage < 1) $empLastPage = 1;
        if ($empPage > $empLastPage) $empPage = $empLastPage;

        $pagedEmpSummaries = array_slice($employeeSummaries, ($empPage - 1) * $perPage, $perPage);

        // ── Department Breakdown Aggregation ─────────────────────────────────
        $allDeptHeadcounts = DB::table('vw_accounts_details')
            ->select('unit', DB::raw('COUNT(id) as total_headcount'))
            ->whereNotNull('unit')
            ->groupBy('unit')
            ->pluck('total_headcount', 'unit')
            ->toArray();

        $deptGroups = $mappedRecords->groupBy('department');
        $departmentStats = [];

        foreach ($deptGroups as $deptName => $dRecs) {
            $totalHeadcount = $allDeptHeadcounts[$deptName] ?? $dRecs->unique('idacct')->count();
            $deptApprDays   = $dRecs->where('status', 1)->sum('days');

            $departmentStats[] = [
                'department'        => $deptName,
                'total_employees'   => (int)$totalHeadcount,
                'total_requests'    => $dRecs->count(),
                'approved_requests' => $dRecs->where('status', 1)->count(),
                'pending_requests'  => $dRecs->where('status', 0)->count(),
                'total_leave_days'  => round($deptApprDays, 2)
            ];
        }

        // ── Overall Stats Summary ────────────────────────────────────────────
        $stats = [
            'total_requests'         => $mappedRecords->count(),
            'total_approved'         => $mappedRecords->where('status', 1)->count(),
            'total_pending'          => $mappedRecords->where('status', 0)->count(),
            'total_disapproved'      => $mappedRecords->where('status', 2)->count(),
            'total_approved_days'    => round($mappedRecords->where('status', 1)->sum('days'), 2),
            'unique_employees_count' => $mappedRecords->pluck('idacct')->unique()->count(),
            'processed_payroll_count' => $mappedRecords->where('payroll_status', 'Processed')->count()
        ];

        // ── Available Departments List ──────────────────────────────────────
        $departments = DB::table('vw_accounts_details')
            ->whereNotNull('unit')
            ->where('unit', '!=', '')
            ->distinct()
            ->orderBy('unit')
            ->pluck('unit')
            ->toArray();

        // ── Available Leave Types List ──────────────────────────────────────
        $leaveTypes = DB::table('leaves')
            ->whereNotNull('type')
            ->where('type', '!=', '')
            ->distinct()
            ->orderBy('type')
            ->pluck('type')
            ->toArray();

        // ── Available Pay Periods List ──────────────────────────────────────
        $payPeriods = PayPeriod::orderBy('period_start', 'desc')
            ->take(12)
            ->get()
            ->map(function ($pp) {
                $pStart = date('M j, Y', strtotime($pp->period_start));
                $pEnd   = date('M j, Y', strtotime($pp->period_end));
                return [
                    'id'           => $pp->id,
                    'period_label' => "{$pStart} - {$pEnd}"
                ];
            })
            ->toArray();

        return [
            'records' => [
                'data'         => $pagedData,
                'current_page' => $page,
                'last_page'    => $lastPage,
                'from'         => $totalRecords > 0 ? (($page - 1) * $perPage) + 1 : 0,
                'to'           => min($page * $perPage, $totalRecords),
                'total'        => $totalRecords
            ],
            'employee_summaries' => [
                'data'         => $pagedEmpSummaries,
                'current_page' => $empPage,
                'last_page'    => $empLastPage,
                'from'         => $totalEmpSummaries > 0 ? (($empPage - 1) * $perPage) + 1 : 0,
                'to'           => min($empPage * $perPage, $totalEmpSummaries),
                'total'        => $totalEmpSummaries
            ],
            'department_stats' => $departmentStats,
            'stats'            => $stats,
            'departments'     => $departments,
            'leave_types'     => $leaveTypes,
            'statuses'        => ['Approved', 'Pending', 'Disapproved'],
            'pay_periods'     => $payPeriods
        ];
    }
}
