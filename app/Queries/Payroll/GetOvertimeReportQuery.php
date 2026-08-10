<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetOvertimeReportQuery extends Query
{
    public static function execute($params = [])
    {
        $search     = $params['search'] ?? null;
        $department = $params['department'] ?? null;
        $status     = $params['status'] ?? null;
        $periodId   = $params['pay_period'] ?? ($params['idperiod'] ?? null);
        $dateFrom   = $params['date_from'] ?? ($params['from'] ?? null);
        $dateTo     = $params['date_to'] ?? ($params['to'] ?? null);
        $idacct     = $params['idacct'] ?? null;
        $page       = (int)($params['page'] ?? 1);
        $empPage    = (int)($params['emp_page'] ?? 1);
        $perPage    = (int)($params['per_page'] ?? ($params['perPage'] ?? ($params['entries'] ?? 15)));
        if ($perPage <= 0) {
            $perPage = 15;
        }

        // ── Base Query Builder Helper for Overtime (app_overtime) ──────────
        $buildFilteredQuery = function () use ($search, $department, $status, $periodId, $dateFrom, $dateTo, $idacct) {
            $q = DB::table('app_overtime AS aot')
                ->leftJoin('vw_accounts_details AS wad', 'aot.idacct', '=', 'wad.id')
                ->leftJoin('shift AS s', 'aot.idshift', '=', 's.id')
                ->leftJoin('payroll_period AS pp', 'aot.idpayperiod', '=', 'pp.id')
                ->leftJoin('vw_accounts_details AS approver_wad', 'aot.cancelby', '=', 'approver_wad.id');

            if ($idacct) {
                $q->where('aot.idacct', $idacct);
            }

            if ($search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('wad.empid', 'like', "%{$search}%")
                       ->orWhere('wad.fullname', 'like', "%{$search}%")
                       ->orWhere('wad.unit', 'like', "%{$search}%")
                       ->orWhere('wad.position', 'like', "%{$search}%")
                       ->orWhere('aot.docnumber', 'like', "%{$search}%")
                       ->orWhere('aot.remarks', 'like', "%{$search}%");
                });
            }

            if ($department && $department !== 'all' && $department !== 'All Departments') {
                $q->where('wad.unit', $department);
            }

            if ($status !== null && $status !== '' && $status !== 'all' && $status !== 'All Statuses') {
                if ($status === 'Approved' || $status === '1' || $status === 1) {
                    $q->where('aot.status', 1)->whereNull('aot.cancel_at');
                } elseif ($status === 'Pending' || $status === '0' || $status === 0) {
                    $q->where('aot.status', 0)->whereNull('aot.cancel_at');
                } elseif ($status === 'Disapproved' || $status === 'Rejected' || $status === '2' || $status === 2) {
                    $q->where('aot.status', 2)->whereNull('aot.cancel_at');
                } elseif ($status === 'Cancelled' || $status === 'canceled') {
                    $q->whereNotNull('aot.cancel_at');
                }
            }

            if ($periodId && $periodId !== 'all') {
                $payPeriod = DB::table('payroll_period')->where('id', $periodId)->first();
                if ($payPeriod && !empty($payPeriod->period_start) && !empty($payPeriod->period_end)) {
                    $q->where(function ($subQ) use ($periodId, $payPeriod) {
                        $subQ->where('aot.idpayperiod', $periodId)
                             ->orWhereBetween('aot.date', [$payPeriod->period_start, $payPeriod->period_end]);
                    });
                } else {
                    $q->where('aot.idpayperiod', $periodId);
                }
            }

            if ($dateFrom) {
                $q->where('aot.date', '>=', $dateFrom);
            }

            if ($dateTo) {
                $q->where('aot.date', '<=', $dateTo);
            }

            return $q;
        };

        // ── Fetch All Matched Rows for Data Processing & Aggregation ───────
        $rawRows = $buildFilteredQuery()
            ->select(
                'aot.id',
                'aot.docnumber',
                'aot.idacct',
                'aot.date',
                'aot.stime',
                'aot.etime',
                'aot.planhrs',
                'aot.hrs',
                'aot.remarks',
                'aot.status',
                'aot.eto_stat',
                'aot.idpayperiod',
                'aot.created_at',
                'wad.empid',
                'wad.fullname',
                'wad.unit AS department',
                'wad.position AS position',
                's.type AS shift_name',
                's.stime AS shift_stime',
                's.ftime AS shift_ftime',
                'pp.period AS pay_period_label',
                'pp.period_start',
                'pp.period_end',
                'approver_wad.fullname AS approver_name',
                'aot.date_approve',
                DB::raw("COALESCE(pp.pay_process_status, 0) AS pay_process_status")
            )
            ->orderBy('aot.date', 'desc')
            ->orderBy('aot.id', 'desc')
            ->get();

        // Map all processed rows to DTOs
        $allMappedRows = $rawRows->map(function ($row) {
            $otHrs = (float)($row->hrs ?? ($row->planhrs ?? 0));
            $planHrs = (float)($row->planhrs ?? $otHrs);
            $isProcessedInPayroll = ($row->pay_process_status == 1);
            $payrollStatus = $isProcessedInPayroll ? 'Processed' : 'Pending';

            $statusLabel = 'Pending';
            if ((int)$row->status === 1) {
                $statusLabel = 'Approved';
            } elseif ((int)$row->status === 2) {
                $statusLabel = 'Disapproved';
            }

            $clockInStr  = !empty($row->stime) ? date('h:i A', strtotime($row->stime)) : '';
            $clockOutStr = !empty($row->etime) ? date('h:i A', strtotime($row->etime)) : '';
            $timeRange   = (!empty($clockInStr) && !empty($clockOutStr)) ? "{$clockInStr} - {$clockOutStr}" : "{$otHrs} hrs rendered";

            $shiftLabel = $row->shift_name ?? 'Regular Shift';
            if (!empty($row->shift_stime) && !empty($row->shift_ftime)) {
                $shiftLabel .= ' (' . substr($row->shift_stime, 0, 5) . ' - ' . substr($row->shift_ftime, 0, 5) . ')';
            }

            $payPeriodText = '';
            if (!empty($row->period_start) && !empty($row->period_end)) {
                $payPeriodText = date('M d, Y', strtotime($row->period_start)) . ' - ' . date('M d, Y', strtotime($row->period_end));
            } elseif (!empty($row->pay_period_label)) {
                $payPeriodText = 'Pay Period #' . $row->pay_period_label;
            } else {
                $payPeriodText = 'N/A';
            }

            $rawEmpId = !empty($row->empid) ? $row->empid : $row->idacct;
            $empIdStr = is_numeric($rawEmpId) ? str_pad((string)$rawEmpId, 5, '0', STR_PAD_LEFT) : (string)$rawEmpId;
            $etoStatStr = ((int)$row->eto_stat === 1) ? 'ETO' : 'Paid OT';

            return [
                'id'                 => $row->id,
                'docnumber'          => $row->docnumber ?: 'OT-' . str_pad($row->id, 5, '0', STR_PAD_LEFT),
                'idacct'             => (int)$row->idacct,
                'empid'              => $empIdStr,
                'fullname'           => $row->fullname ?? 'Unknown Employee',
                'department'         => $row->department ?? 'General',
                'position'           => $row->position ?? 'Staff',
                'avatar_url'         => '',
                'date'               => $row->date ? date('Y-m-d', strtotime($row->date)) : '',
                'time_range'         => $timeRange,
                'planhrs'            => $planHrs,
                'hrs'                => $otHrs,
                'ot_hours'           => $otHrs,
                'shift'              => $shiftLabel,
                'eto_stat'           => $etoStatStr,
                'status'             => (int)$row->status,
                'status_label'       => $statusLabel,
                'payroll_status'     => $payrollStatus,
                'idpayperiod'        => $row->idpayperiod ? (int)$row->idpayperiod : null,
                'pay_period'         => $payPeriodText,
                'approved_by'        => $row->approver_name ?: null,
                'date_approve'       => $row->date_approve ? date('Y-m-d H:i', strtotime($row->date_approve)) : null,
                'remarks'            => $row->remarks ?: "Rendered {$otHrs} hours of overtime",
                'created_at'         => $row->created_at ? date('Y-m-d H:i', strtotime($row->created_at)) : '',
                'pay_process_status' => (int)$row->pay_process_status,
            ];
        });

        // ── 1. Paginated Overtime Logs (Tab 1) ──────────────────────────────
        $totalLogRecords = $allMappedRows->count();
        $totalLogPages   = max(1, (int)ceil($totalLogRecords / $perPage));
        $logOffset       = ($page - 1) * $perPage;
        $paginatedLogs   = $allMappedRows->slice($logOffset, $perPage)->values()->toArray();

        // ── 2. Employee Summaries (Tab 2) ──────────────────────────────────
        $groupedByEmployee = $allMappedRows->groupBy('idacct')->map(function ($rows) {
            $first = $rows->first();
            $totalCount = $rows->count();
            $totalHrs   = round($rows->sum('ot_hours'), 2);

            return [
                'idacct'          => $first['idacct'],
                'empid'           => $first['empid'],
                'fullname'        => $first['fullname'],
                'department'      => $first['department'],
                'position'        => $first['position'],
                'total_ot_count'  => $totalCount,
                'total_ot_hours'  => $totalHrs,
            ];
        })->sortByDesc('total_ot_hours')->values();

        $totalEmpRecords = $groupedByEmployee->count();
        $totalEmpPages   = max(1, (int)ceil($totalEmpRecords / $perPage));
        $empOffset       = ($empPage - 1) * $perPage;
        $paginatedEmps   = $groupedByEmployee->slice($empOffset, $perPage)->values()->toArray();

        // ── 3. Department Stats (Tab 3) ────────────────────────────────────
        $departmentStats = $allMappedRows->groupBy('department')->map(function ($rows, $dept) {
            $uniqueEmps = $rows->pluck('idacct')->unique()->count();
            $totalCount = $rows->count();
            $totalHrs   = round($rows->sum('ot_hours'), 2);

            return [
                'department'      => $dept,
                'total_employees' => $uniqueEmps,
                'total_ot_count'  => $totalCount,
                'total_ot_hours'  => $totalHrs,
            ];
        })->values()->toArray();

        // ── 4. Headline Stats ──────────────────────────────────────────────
        $totalOtCount        = $allMappedRows->count();
        $totalEmployeesOt    = $allMappedRows->pluck('idacct')->unique()->count();
        $totalOtHours        = round($allMappedRows->sum('ot_hours'), 2);
        $avgOtHoursPerEmp    = $totalEmployeesOt > 0 ? round($totalOtHours / $totalEmployeesOt, 1) : 0;
        $processedCount      = $allMappedRows->filter(fn($r) => $r['pay_process_status'] == 1)->count();

        // ── 5. Filter Options ──────────────────────────────────────────────
        $departments = AccountDetailVW::whereNotNull('unit')
            ->distinct()
            ->pluck('unit')
            ->prepend('All Departments')
            ->toArray();

        $targetYear = date('Y');
        $payPeriods = PayPeriod::query()
            ->where(function($q) use ($targetYear) {
                $q->whereYear('period_start', $targetYear)->orWhereYear('period_end', $targetYear);
            })
            ->orderBy('id', 'asc')
            ->get()
            ->map(function($p) {
                $label = (!empty($p->period_start) && !empty($p->period_end))
                    ? date('M d, Y', strtotime($p->period_start)) . ' - ' . date('M d, Y', strtotime($p->period_end))
                    : (!empty($p->period) ? 'Pay Period ' . $p->period : 'Period #' . $p->id);
                return ['id' => $p->id, 'period_label' => $label];
            })
            ->toArray();

        return [
            'records' => [
                'data'         => $paginatedLogs,
                'current_page' => $page,
                'last_page'    => $totalLogPages,
                'from'         => $totalLogRecords > 0 ? $logOffset + 1 : 0,
                'to'           => min($logOffset + $perPage, $totalLogRecords),
                'total'        => $totalLogRecords,
            ],
            'employee_summaries' => [
                'data'         => $paginatedEmps,
                'current_page' => $empPage,
                'last_page'    => $totalEmpPages,
                'from'         => $totalEmpRecords > 0 ? $empOffset + 1 : 0,
                'to'           => min($empOffset + $perPage, $totalEmpRecords),
                'total'        => $totalEmpRecords,
            ],
            'department_stats' => $departmentStats,
            'stats' => [
                'total_ot_count'            => $totalOtCount,
                'total_employees_ot'        => $totalEmployeesOt,
                'total_ot_hours'            => $totalOtHours,
                'avg_ot_hours_per_employee' => $avgOtHoursPerEmp,
                'processed_ot_count'        => $processedCount,
            ],
            'departments' => $departments,
            'statuses'    => ['All Statuses', 'Pending', 'Approved', 'Disapproved'],
            'pay_periods' => $payPeriods,
        ];
    }
}
