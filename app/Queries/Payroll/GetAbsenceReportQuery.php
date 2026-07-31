<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetAbsenceReportQuery extends Query
{
    public static function execute($params = [])
    {
        $search      = $params['search'] ?? null;
        $department  = $params['department'] ?? null;
        $absenceType = $params['absence_type'] ?? null;
        $status      = $params['status'] ?? null;
        $periodId    = $params['pay_period'] ?? ($params['idperiod'] ?? null);
        $dateFrom    = $params['date_from'] ?? ($params['from'] ?? null);
        $dateTo      = $params['date_to'] ?? ($params['to'] ?? null);
        $page        = (int)($params['page'] ?? 1);
        $empPage     = (int)($params['emp_page'] ?? 1);
        $perPage     = (int)($params['per_page'] ?? ($params['perPage'] ?? ($params['entries'] ?? 15)));
        if ($perPage <= 0) {
            $perPage = 15;
        }

        // ── 1. Query app_leave records ─────────────────────────────────────
        $leaveQuery = DB::table('app_leave AS al')
            ->leftJoin('vw_accounts_details AS wad', 'al.idacct', '=', 'wad.id')
            ->leftJoin('leaves AS l', 'al.idleave', '=', 'l.id')
            ->leftJoin('payroll_period AS pp', 'al.idpayperiod', '=', 'pp.id')
            ->leftJoin('shift AS s', 'al.idshift', '=', 's.id')
            ->select(
                DB::raw("CONCAT('L_', al.id) AS unique_id"),
                'al.idacct',
                'wad.empid',
                'wad.fullname',
                'wad.unit AS department',
                'wad.position',
                'al.date',
                DB::raw("COALESCE(l.type, 'Leave') AS absence_type"),
                's.type AS shift_name',
                's.stime AS shift_stime',
                's.ftime AS shift_ftime',
                'al.hrs AS deduction_hrs',
                'al.status AS rec_status',
                'al.idpayperiod',
                'pp.period AS pay_period_label',
                'pp.period_start',
                'pp.period_end',
                DB::raw("COALESCE(pp.pay_process_status, 0) AS pay_process_status"),
                DB::raw("COALESCE(pp.tk_process_status, 0) AS tk_process_status"),
                'al.remarks',
                'al.created_at'
            );

        // ── 2. Query app_adjustment records (AA) ─────────────────────────
        $adjQuery = DB::table('app_adjustment AS aa')
            ->leftJoin('vw_accounts_details AS wad', 'aa.idacct', '=', 'wad.id')
            ->leftJoin('payroll_period AS pp', 'aa.idpayperiod', '=', 'pp.id')
            ->leftJoin('shift AS s', 'aa.idshift', '=', 's.id')
            ->select(
                DB::raw("CONCAT('A_', aa.id) AS unique_id"),
                'aa.idacct',
                'wad.empid',
                'wad.fullname',
                'wad.unit AS department',
                'wad.position',
                'aa.date',
                DB::raw("'Absent with Leave' AS absence_type"),
                's.type AS shift_name',
                's.stime AS shift_stime',
                's.ftime AS shift_ftime',
                'aa.hrs AS deduction_hrs',
                'aa.status AS rec_status',
                'aa.idpayperiod',
                'pp.period AS pay_period_label',
                'pp.period_start',
                'pp.period_end',
                DB::raw("COALESCE(pp.pay_process_status, 0) AS pay_process_status"),
                DB::raw("COALESCE(pp.tk_process_status, 0) AS tk_process_status"),
                'aa.remarks',
                'aa.created_at'
            );

        // ── 3. Apply Filters helper ────────────────────────────────────────
        $applyFilters = function($query) use ($search, $department, $absenceType, $status, $periodId, $dateFrom, $dateTo) {
            if ($search) {
                $query->where(function ($sq) use ($search) {
                    $sq->where('wad.empid', 'like', "%{$search}%")
                       ->orWhere('wad.fullname', 'like', "%{$search}%")
                       ->orWhere('wad.unit', 'like', "%{$search}%")
                       ->orWhere('wad.position', 'like', "%{$search}%");
                });
            }

            if ($department && $department !== 'All Departments') {
                $query->where('wad.unit', $department);
            }

            if ($absenceType && $absenceType !== 'All Absence Types') {
                $query->where(function($sq) use ($absenceType) {
                    $sq->where('l.type', 'like', "%{$absenceType}%");
                });
            }

            if ($status && $status !== 'All Statuses') {
                if ($status === 'Processed' || $status === 'Processed in Payroll') {
                    $query->where('pp.pay_process_status', 1);
                } elseif ($status === 'Pending' || $status === 'Pending Processing') {
                    $query->where(function($sq) {
                        $sq->whereNull('pp.pay_process_status')->orWhere('pp.pay_process_status', 0);
                    });
                }
            }

            if ($periodId) {
                $query->where('al.idpayperiod', $periodId);
            }

            if ($dateFrom) {
                $query->where('al.date', '>=', $dateFrom);
            }

            if ($dateTo) {
                $query->where('al.date', '<=', $dateTo);
            }

            return $query;
        };

        $applyAdjFilters = function($query) use ($search, $department, $absenceType, $status, $periodId, $dateFrom, $dateTo) {
            if ($search) {
                $query->where(function ($sq) use ($search) {
                    $sq->where('wad.empid', 'like', "%{$search}%")
                       ->orWhere('wad.fullname', 'like', "%{$search}%")
                       ->orWhere('wad.unit', 'like', "%{$search}%")
                       ->orWhere('wad.position', 'like', "%{$search}%");
                });
            }

            if ($department && $department !== 'All Departments') {
                $query->where('wad.unit', $department);
            }

            if ($absenceType && $absenceType !== 'All Absence Types') {
                if (stripos('Absent with Leave', $absenceType) === false) {
                    $query->whereRaw('1 = 0'); // Exclude if filtering for specific non-AA leave type
                }
            }

            if ($status && $status !== 'All Statuses') {
                if ($status === 'Processed' || $status === 'Processed in Payroll') {
                    $query->where('pp.pay_process_status', 1);
                } elseif ($status === 'Pending' || $status === 'Pending Processing') {
                    $query->where(function($sq) {
                        $sq->whereNull('pp.pay_process_status')->orWhere('pp.pay_process_status', 0);
                    });
                }
            }

            if ($periodId) {
                $query->where('aa.idpayperiod', $periodId);
            }

            if ($dateFrom) {
                $query->where('aa.date', '>=', $dateFrom);
            }

            if ($dateTo) {
                $query->where('aa.date', '<=', $dateTo);
            }

            return $query;
        };

        $filteredLeaveQuery = $applyFilters($leaveQuery);
        $filteredAdjQuery   = $applyAdjFilters($adjQuery);

        $combinedQuery = $filteredLeaveQuery->unionAll($filteredAdjQuery);

        // ── 4. Paginated Absence Logs (Tab 1) ──────────────────────────────
        $paginated = DB::table(DB::raw("({$combinedQuery->toSql()}) as combined"))
            ->mergeBindings($combinedQuery)
            ->orderBy('date', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        $mappedRecords = collect($paginated->items())->map(function ($row) {
            // Processed status reflects actual payroll processing status (pay_process_status = 1)
            $isProcessedInPayroll = ($row->pay_process_status == 1);
            $payrollStatus = $isProcessedInPayroll ? 'Processed' : 'Pending';

            $shiftLabel = $row->shift_name ?? 'Regular Shift';
            if (!empty($row->shift_stime) && !empty($row->shift_ftime)) {
                $shiftLabel .= ' (' . substr($row->shift_stime, 0, 5) . ' - ' . substr($row->shift_ftime, 0, 5) . ')';
            }

            $payPeriodLabel = '';
            if (!empty($row->period_start) && !empty($row->period_end)) {
                $payPeriodLabel = date('M d, Y', strtotime($row->period_start)) . ' - ' . date('M d, Y', strtotime($row->period_end));
            } elseif (!empty($row->pay_period_label)) {
                $payPeriodLabel = 'Pay Period #' . $row->pay_period_label;
            } else {
                $payPeriodLabel = 'N/A';
            }

            $rawEmpId = !empty($row->empid) ? $row->empid : $row->idacct;
            $empIdStr = is_numeric($rawEmpId) ? str_pad((string)$rawEmpId, 5, '0', STR_PAD_LEFT) : (string)$rawEmpId;

            return [
                'id'             => $row->unique_id,
                'idacct'         => $row->idacct,
                'empid'          => $empIdStr,
                'fullname'       => $row->fullname ?? 'Unknown Employee',
                'department'     => $row->department ?? 'General',
                'position'       => $row->position ?? 'Staff',
                'avatar_url'     => '',
                'date'           => $row->date ? date('Y-m-d', strtotime($row->date)) : '',
                'absence_type'   => $row->absence_type,
                'shift'          => $shiftLabel,
                'deduction_hrs'  => round((float)($row->deduction_hrs ?? 8), 2),
                'payroll_status' => $payrollStatus,
                'idpayperiod'    => $row->idpayperiod,
                'pay_period'     => $payPeriodLabel,
                'remarks'        => $row->remarks ?? '',
                'created_at'     => $row->created_at ? (string)$row->created_at : '',
            ];
        });

        // ── 5. Employee Summaries (Tab 2) ─────────────────────────────────
        $empSummaryQuery = DB::table(DB::raw("({$combinedQuery->toSql()}) as combined"))
            ->mergeBindings($combinedQuery)
            ->select(
                'idacct',
                'empid',
                'fullname',
                'department',
                'position',
                DB::raw('COUNT(*) AS total_absences'),
                DB::raw("SUM(CASE WHEN absence_type LIKE '%Absent%' THEN 1 ELSE 0 END) AS unexcused_days"),
                DB::raw("SUM(CASE WHEN absence_type LIKE '%Leave%' OR absence_type LIKE '%Vacation%' OR absence_type LIKE '%Sick%' THEN 1 ELSE 0 END) AS unpaid_leave_days"),
                DB::raw('SUM(CAST(deduction_hrs AS DECIMAL(10,2))) AS total_deduction_hrs')
            )
            ->groupBy('idacct', 'empid', 'fullname', 'department', 'position');

        $paginatedEmps = DB::table(DB::raw("({$empSummaryQuery->toSql()}) as emp_sum"))
            ->mergeBindings($empSummaryQuery)
            ->orderBy('total_deduction_hrs', 'desc')
            ->paginate($perPage, ['*'], 'emp_page', $empPage);

        $mappedEmployeeSummaries = collect($paginatedEmps->items())->map(function ($emp) {
            $rawEmpId = !empty($emp->empid) ? $emp->empid : $emp->idacct;
            $empIdStr = is_numeric($rawEmpId) ? str_pad((string)$rawEmpId, 5, '0', STR_PAD_LEFT) : (string)$rawEmpId;

            return [
                'idacct'              => $emp->idacct,
                'empid'               => $empIdStr,
                'fullname'            => $emp->fullname ?? 'Unknown Employee',
                'department'          => $emp->department ?? 'General',
                'position'            => $emp->position ?? 'Staff',
                'total_absences'      => (int)$emp->total_absences,
                'unexcused_days'      => (int)$emp->unexcused_days,
                'unpaid_leave_days'   => (int)$emp->unpaid_leave_days,
                'total_deduction_hrs' => round((float)($emp->total_deduction_hrs ?? 0), 2),
            ];
        })->values()->toArray();

        // ── 6. Department Stats (Tab 3) ───────────────────────────────────
        $departmentStats = DB::table(DB::raw("({$combinedQuery->toSql()}) as combined"))
            ->mergeBindings($combinedQuery)
            ->select(
                'department',
                DB::raw('COUNT(DISTINCT idacct) AS total_employees'),
                DB::raw('COUNT(*) AS total_absences'),
                DB::raw('SUM(CAST(deduction_hrs AS DECIMAL(10,2))) AS total_deduction_hrs')
            )
            ->whereNotNull('department')
            ->groupBy('department')
            ->get()
            ->map(fn($d) => [
                'department'          => $d->department,
                'total_employees'     => (int)$d->total_employees,
                'total_absences'      => (int)$d->total_absences,
                'total_deduction_hrs' => round((float)($d->total_deduction_hrs ?? 0), 2),
            ])
            ->values()
            ->toArray();

        // ── 7. Headline Stats ─────────────────────────────────────────────
        $allCombined = DB::table(DB::raw("({$combinedQuery->toSql()}) as combined"))
            ->mergeBindings($combinedQuery)
            ->get();

        $totalAbsencesCount    = $allCombined->count();
        $totalEmployeesAbsent  = $allCombined->pluck('idacct')->unique()->count();
        $unexcusedCount        = $allCombined->filter(fn($r) => stripos($r->absence_type, 'Absent') !== false)->count();
        $processedCount        = $allCombined->filter(fn($r) => $r->pay_process_status == 1)->count();
        $totalDeductedHours    = round((float)$allCombined->sum(fn($r) => (float)($r->deduction_hrs ?? 0)), 2);

        // ── 8. Filter Options ─────────────────────────────────────────────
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
                'data'         => $mappedRecords->values()->toArray(),
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'from'         => $paginated->firstItem() ?? 0,
                'to'           => $paginated->lastItem() ?? 0,
                'total'        => $paginated->total(),
            ],
            'employee_summaries' => [
                'data'         => $mappedEmployeeSummaries,
                'current_page' => $paginatedEmps->currentPage(),
                'last_page'    => $paginatedEmps->lastPage(),
                'from'         => $paginatedEmps->firstItem() ?? 0,
                'to'           => $paginatedEmps->lastItem() ?? 0,
                'total'        => $paginatedEmps->total(),
            ],
            'department_stats' => $departmentStats,
            'stats' => [
                'total_absences_count'     => $totalAbsencesCount,
                'total_employees_absent'   => $totalEmployeesAbsent,
                'unexcused_absences_count' => $unexcusedCount,
                'total_deducted_hours'     => $totalDeductedHours,
                'processed_absences_count' => $processedCount,
            ],
            'departments'   => $departments,
            'absence_types' => ['All Absence Types', 'Absent with Leave', 'Vacation Leave', 'Sick Leave', 'Leave Without Pay', 'Emergency Leave'],
            'statuses'      => ['All Statuses', 'Pending', 'Processed'],
            'pay_periods'   => $payPeriods,
        ];
    }
}
