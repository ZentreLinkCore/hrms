<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetChangeShiftReportQuery extends Query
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
        $idacct        = $params['idacct'] ?? null;
        $page          = (int)($params['page'] ?? 1);
        $empPage       = (int)($params['emp_page'] ?? 1);
        $perPage       = (int)($params['per_page'] ?? ($params['perPage'] ?? ($params['entries'] ?? 15)));
        if ($perPage <= 0) {
            $perPage = 15;
        }

        // ── Base Query Builder Helper for Change Shift (app_shift) ───────────
        $buildFilteredQuery = function () use ($search, $department, $status, $payrollStatus, $periodId, $dateFrom, $dateTo, $idacct) {
            $q = DB::table('app_shift AS aps')
                ->leftJoin('vw_accounts_details AS wad', 'aps.idacct', '=', 'wad.id')
                ->leftJoin('shift AS old_s', 'aps.oldshiftid', '=', 'old_s.id')
                ->leftJoin('shift AS new_s', 'aps.newshiftid', '=', 'new_s.id')
                ->leftJoin('payroll_period AS pp', 'aps.idpayperiod', '=', 'pp.id')
                ->leftJoin('vw_accounts_details AS approver_wad', 'aps.cancelby', '=', 'approver_wad.id');

            if ($idacct) {
                $q->where('aps.idacct', $idacct);
            }

            if ($search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('wad.empid', 'like', "%{$search}%")
                       ->orWhere('wad.fullname', 'like', "%{$search}%")
                       ->orWhere('wad.unit', 'like', "%{$search}%")
                       ->orWhere('wad.position', 'like', "%{$search}%")
                       ->orWhere('aps.docnumber', 'like', "%{$search}%")
                       ->orWhere('aps.remarks', 'like', "%{$search}%")
                       ->orWhere('old_s.type', 'like', "%{$search}%")
                       ->orWhere('new_s.type', 'like', "%{$search}%");
                });
            }

            if ($department && $department !== 'all' && $department !== 'All Departments') {
                $q->where('wad.unit', $department);
            }

            if ($status !== null && $status !== '' && $status !== 'all' && $status !== 'All Statuses') {
                if ($status === 'Approved' || $status === '1' || $status === 1) {
                    $q->where('aps.status', 1)->whereNull('aps.cancel_at');
                } elseif ($status === 'Pending' || $status === '0' || $status === 0) {
                    $q->where('aps.status', 0)->whereNull('aps.cancel_at');
                } elseif ($status === 'Disapproved' || $status === 'Rejected' || $status === '2' || $status === 2) {
                    $q->where('aps.status', 2)->whereNull('aps.cancel_at');
                } elseif ($status === 'Cancelled' || $status === 'canceled') {
                    $q->whereNotNull('aps.cancel_at');
                }
            }

            if ($payrollStatus && $payrollStatus !== 'all' && $payrollStatus !== 'All Payroll Statuses') {
                if ($payrollStatus === 'Processed') {
                    $q->where('pp.pay_process_status', 1);
                } elseif ($payrollStatus === 'Pending' || $payrollStatus === 'Pending Cut-off') {
                    $q->where(function ($sq) {
                        $sq->whereNull('pp.pay_process_status')->orWhere('pp.pay_process_status', 0);
                    });
                }
            }

            if ($periodId && $periodId !== 'all') {
                $payPeriod = DB::table('payroll_period')->where('id', $periodId)->first();
                if ($payPeriod && !empty($payPeriod->period_start) && !empty($payPeriod->period_end)) {
                    $q->where(function ($subQ) use ($periodId, $payPeriod) {
                        $subQ->where('aps.idpayperiod', $periodId)
                             ->orWhereBetween('aps.date', [$payPeriod->period_start, $payPeriod->period_end]);
                    });
                } else {
                    $q->where('aps.idpayperiod', $periodId);
                }
            }

            if ($dateFrom) {
                $q->where('aps.date', '>=', $dateFrom);
            }

            if ($dateTo) {
                $q->where('aps.date', '<=', $dateTo);
            }

            return $q;
        };

        // ── Format Shift Time String Helper ──────────────────────────────────
        $formatShiftTime = function ($stime, $ftime) {
            if (!$stime || !$ftime) {
                return 'Flexi / Standard';
            }
            $startStr = date('h:i A', strtotime($stime));
            $endStr   = date('h:i A', strtotime($ftime));
            return "{$startStr} - {$endStr}";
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
                'aps.id',
                'aps.docnumber',
                'aps.idacct',
                'wad.empid',
                'wad.fullname',
                'wad.unit AS department',
                'wad.position',
                'aps.date',
                'aps.oldshiftid',
                'old_s.type AS old_shift_type',
                'old_s.code AS old_shift_code',
                'old_s.stime AS old_shift_stime',
                'old_s.ftime AS old_shift_ftime',
                'aps.newshiftid',
                'new_s.type AS new_shift_type',
                'new_s.code AS new_shift_code',
                'new_s.stime AS new_shift_stime',
                'new_s.ftime AS new_shift_ftime',
                'aps.remarks',
                'aps.status',
                'aps.idpayperiod',
                'pp.period_start',
                'pp.period_end',
                'pp.pay_process_status',
                'approver_wad.fullname AS approver_name',
                'aps.date_approve',
                'aps.created_at'
            )
            ->orderBy('aps.date', 'desc')
            ->orderBy('aps.id', 'desc')
            ->get();

        // Map Database Rows to Response Records
        $mappedRecords = $rawRows->map(function ($r) use ($formatShiftTime, $mapStatusLabel) {
            $payPeriodLabel = 'Flexible / Unassigned';
            if ($r->period_start && $r->period_end) {
                $pStart = date('M j, Y', strtotime($r->period_start));
                $pEnd   = date('M j, Y', strtotime($r->period_end));
                $payPeriodLabel = "{$pStart} - {$pEnd}";
            }

            $oldShiftCode = $r->old_shift_code ?: ($r->old_shift_type ?: 'OLD');
            $newShiftCode = $r->new_shift_code ?: ($r->new_shift_type ?: 'NEW');

            return [
                'id'              => $r->id,
                'docnumber'       => $r->docnumber ?: 'CS-' . str_pad($r->id, 5, '0', STR_PAD_LEFT),
                'idacct'          => (int)$r->idacct,
                'empid'           => $r->empid ?: ('EMP-' . $r->idacct),
                'fullname'        => $r->fullname ?: 'Unknown Employee',
                'department'      => $r->department ?: 'General',
                'position'        => $r->position ?: 'Employee',
                'date'            => $r->date ?: date('Y-m-d'),
                'oldshiftid'      => (int)$r->oldshiftid,
                'old_shift_code'  => $oldShiftCode,
                'old_shift_name'  => $r->old_shift_type ?: 'Standard Shift',
                'old_shift_time'  => $formatShiftTime($r->old_shift_stime, $r->old_shift_ftime),
                'newshiftid'      => (int)$r->newshiftid,
                'new_shift_code'  => $newShiftCode,
                'new_shift_name'  => $r->new_shift_type ?: 'Requested Shift',
                'new_shift_time'  => $formatShiftTime($r->new_shift_stime, $r->new_shift_ftime),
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
            $latestDate    = $empRecs->max('date');

            $employeeSummaries[] = [
                'idacct'                   => (int)$idacct,
                'empid'                    => $first['empid'],
                'fullname'                 => $first['fullname'],
                'department'               => $first['department'],
                'position'                 => $first['position'],
                'total_change_shift_count' => $empRecs->count(),
                'approved_count'           => $approvedCount,
                'pending_count'            => $pendingCount,
                'latest_change_date'       => $latestDate ?: 'N/A'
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
            $departmentStats[] = [
                'department'        => $deptName,
                'total_employees'   => (int)$totalHeadcount,
                'total_requests'    => $dRecs->count(),
                'approved_requests' => $dRecs->where('status', 1)->count(),
                'pending_requests'  => $dRecs->where('status', 0)->count()
            ];
        }

        // ── Overall Stats Summary ────────────────────────────────────────────
        $stats = [
            'total_requests'         => $mappedRecords->count(),
            'total_approved'         => $mappedRecords->where('status', 1)->count(),
            'total_pending'          => $mappedRecords->where('status', 0)->count(),
            'total_disapproved'      => $mappedRecords->where('status', 2)->count(),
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
