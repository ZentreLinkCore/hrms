<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetOvertimeAdjustmentReportQuery extends Query
{
    public static function execute($params = [])
    {
        $search        = $params['search'] ?? null;
        $department    = $params['department'] ?? null;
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

        // ── Base Query Builder Helper for Overtime Applications (app_overtime) ────
        $buildFilteredQuery = function () use ($search, $department, $status, $payrollStatus, $periodId, $dateFrom, $dateTo) {
            $q = DB::table('app_overtime AS apo')
                ->leftJoin('vw_accounts_details AS wad', 'apo.idacct', '=', 'wad.id')
                ->leftJoin('shift AS s', 'apo.idshift', '=', 's.id')
                ->leftJoin('payroll_period AS pp', 'apo.idpayperiod', '=', 'pp.id')
                ->leftJoin('vw_accounts_details AS approver_wad', 'apo.cancelby', '=', 'approver_wad.id');

            if ($search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('wad.empid', 'like', "%{$search}%")
                       ->orWhere('wad.fullname', 'like', "%{$search}%")
                       ->orWhere('wad.unit', 'like', "%{$search}%")
                       ->orWhere('wad.position', 'like', "%{$search}%")
                       ->orWhere('apo.docnumber', 'like', "%{$search}%")
                       ->orWhere('apo.remarks', 'like', "%{$search}%");
                });
            }

            if ($department && $department !== 'All Departments') {
                $q->where('wad.unit', $department);
            }

            if ($status && $status !== 'All Statuses') {
                if ($status === 'Approved' || $status === '1') {
                    $q->where('apo.status', 1);
                } elseif ($status === 'Pending' || $status === '0') {
                    $q->where('apo.status', 0);
                } elseif ($status === 'Disapproved' || $status === 'Rejected' || $status === '2') {
                    $q->where('apo.status', 2);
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
                $q->where('apo.idpayperiod', $periodId);
            }

            if ($dateFrom) {
                $q->where('apo.date', '>=', $dateFrom);
            }

            if ($dateTo) {
                $q->where('apo.date', '<=', $dateTo);
            }

            return $q;
        };

        // ── Format Time String Helper ────────────────────────────────────────
        $formatTime = function ($timeStr, $fallback = 'N/A') {
            if (!$timeStr) {
                return $fallback;
            }
            return date('h:i A', strtotime($timeStr));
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

        // ── Fetch Filtered Records ───────────
        $rawRows = $buildFilteredQuery()
            ->select(
                'apo.id',
                'apo.docnumber',
                'apo.idacct',
                'wad.empid',
                'wad.fullname',
                'wad.unit AS department',
                'wad.position',
                'apo.date',
                'apo.idshift',
                's.type AS shift_type',
                's.stime AS shift_stime',
                's.ftime AS shift_ftime',
                'apo.stime',
                'apo.etime',
                'apo.planhrs',
                'apo.hrs',
                'apo.eto_stat',
                'apo.remarks',
                'apo.status',
                'apo.idpayperiod',
                'pp.period_start',
                'pp.period_end',
                'pp.pay_process_status',
                'approver_wad.fullname AS approver_name',
                'apo.date_approve',
                'apo.created_at'
            )
            ->orderBy('apo.date', 'desc')
            ->orderBy('apo.id', 'desc')
            ->get();

        // Map Database Rows to Response Records
        $mappedRecords = $rawRows->map(function ($r) use ($formatTime, $mapStatusLabel) {
            $payPeriodLabel = 'Flexible / Unassigned';
            if ($r->period_start && $r->period_end) {
                $pStart = date('M j, Y', strtotime($r->period_start));
                $pEnd   = date('M j, Y', strtotime($r->period_end));
                $payPeriodLabel = "{$pStart} - {$pEnd}";
            }

            $shiftName = $r->shift_type ?: 'Regular Day Shift';
            if ($r->shift_stime && $r->shift_ftime) {
                $sStart = date('h:i A', strtotime($r->shift_stime));
                $sEnd   = date('h:i A', strtotime($r->shift_ftime));
                $shiftName .= " ({$sStart} - {$sEnd})";
            }

            $otStime = $formatTime($r->stime, '05:00 PM');
            $otEtime = $formatTime($r->etime, '09:00 PM');

            $planHrs = $r->planhrs ? (float)$r->planhrs : 0.0;
            $apprHrs = $r->hrs ? (float)$r->hrs : ($r->status == 1 ? $planHrs : 0.0);

            return [
                'id'              => $r->id,
                'docnumber'       => $r->docnumber ?: 'OT-' . str_pad($r->id, 5, '0', STR_PAD_LEFT),
                'idacct'          => (int)$r->idacct,
                'empid'           => $r->empid ?: ('EMP-' . $r->idacct),
                'fullname'        => $r->fullname ?: 'Unknown Employee',
                'department'      => $r->department ?: 'General',
                'position'        => $r->position ?: 'Employee',
                'date'            => $r->date ?: date('Y-m-d'),
                'idshift'         => (int)$r->idshift,
                'shift_name'      => $shiftName,
                'stime'           => $otStime,
                'etime'           => $otEtime,
                'planhrs'         => $planHrs,
                'hrs'             => $apprHrs,
                'eto_stat'        => (int)($r->eto_stat ?? 0),
                'remarks'         => $r->remarks ?: 'No remarks provided',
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
            $totalApprHrs  = $empRecs->where('status', 1)->sum('hrs');
            $latestDate    = $empRecs->max('date');

            $employeeSummaries[] = [
                'idacct'                => (int)$idacct,
                'empid'                 => $first['empid'],
                'fullname'              => $first['fullname'],
                'department'            => $first['department'],
                'position'              => $first['position'],
                'total_ot_requests'     => $empRecs->count(),
                'approved_ot_requests' => $approvedCount,
                'pending_ot_requests'  => $pendingCount,
                'total_approved_ot_hrs' => round($totalApprHrs, 2),
                'latest_ot_date'        => $latestDate ?: 'N/A'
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
            $deptApprHrs    = $dRecs->where('status', 1)->sum('hrs');

            $departmentStats[] = [
                'department'            => $deptName,
                'total_employees'       => (int)$totalHeadcount,
                'total_requests'        => $dRecs->count(),
                'approved_requests'     => $dRecs->where('status', 1)->count(),
                'pending_requests'      => $dRecs->where('status', 0)->count(),
                'total_approved_ot_hrs' => round($deptApprHrs, 2)
            ];
        }

        // ── Overall Stats Summary ────────────────────────────────────────────
        $stats = [
            'total_requests'         => $mappedRecords->count(),
            'total_approved'         => $mappedRecords->where('status', 1)->count(),
            'total_pending'          => $mappedRecords->where('status', 0)->count(),
            'total_disapproved'      => $mappedRecords->where('status', 2)->count(),
            'total_approved_hrs'     => round($mappedRecords->where('status', 1)->sum('hrs'), 2),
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
            'statuses'        => ['Approved', 'Pending', 'Disapproved'],
            'pay_periods'     => $payPeriods
        ];
    }
}
