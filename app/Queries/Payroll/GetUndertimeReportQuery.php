<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetUndertimeReportQuery extends Query
{
    public static function execute($params = [])
    {
        $search     = $params['search'] ?? null;
        $department = $params['department'] ?? null;
        $status     = $params['status'] ?? null;
        $periodId   = $params['pay_period'] ?? ($params['idperiod'] ?? null);
        $dateFrom   = $params['date_from'] ?? ($params['from'] ?? null);
        $dateTo     = $params['date_to'] ?? ($params['to'] ?? null);
        $page       = (int)($params['page'] ?? 1);
        $empPage    = (int)($params['emp_page'] ?? 1);
        $perPage    = (int)($params['per_page'] ?? ($params['perPage'] ?? ($params['entries'] ?? 15)));
        if ($perPage <= 0) {
            $perPage = 15;
        }

        // ── Base Query Builder Helper for Undertime ────────────────────────
        $buildFilteredQuery = function () use ($search, $department, $status, $periodId, $dateFrom, $dateTo) {
            $q = DB::table('timesheet AS ts')
                ->leftJoin('vw_accounts_details AS wad', 'ts.idacct', '=', 'wad.id')
                ->leftJoin('shift AS s', 'ts.idshift', '=', 's.id')
                ->leftJoin('payroll_period AS pp', 'ts.idpayperiod', '=', 'pp.id')
                ->where(function ($sq) {
                    $sq->whereRaw('CAST(ts.ut AS DECIMAL(10,2)) > 0')
                       ->orWhere(function ($lq) {
                           $lq->whereNotNull('ts.timeout')
                              ->whereNotNull('s.ftime')
                              ->whereRaw('TIME(ts.timeout) < TIME(s.ftime)');
                       });
                });

            if ($search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('wad.empid', 'like', "%{$search}%")
                       ->orWhere('wad.fullname', 'like', "%{$search}%")
                       ->orWhere('wad.unit', 'like', "%{$search}%")
                       ->orWhere('wad.position', 'like', "%{$search}%");
                });
            }

            if ($department && $department !== 'All Departments') {
                $q->where('wad.unit', $department);
            }

            if ($status && $status !== 'All Statuses') {
                if ($status === 'Processed' || $status === 'Processed in Payroll') {
                    $q->where('pp.pay_process_status', 1);
                } elseif ($status === 'Pending' || $status === 'Pending Processing') {
                    $q->where(function ($sq) {
                        $sq->whereNull('pp.pay_process_status')->orWhere('pp.pay_process_status', 0);
                    });
                }
            }

            if ($periodId) {
                $q->where('ts.idpayperiod', $periodId);
            }

            if ($dateFrom) {
                $q->where('ts.date', '>=', $dateFrom);
            }

            if ($dateTo) {
                $q->where('ts.date', '<=', $dateTo);
            }

            return $q;
        };

        // ── Helper to Calculate Dynamic Undertime Hours / Minutes for a Row
        $calculateUndertimeMetrics = function ($row) {
            $clockOutTs = !empty($row->timeout) ? strtotime($row->timeout) : null;
            $shiftEndTs = !empty($row->shift_ftime) ? strtotime($row->shift_ftime) : null;

            if ($clockOutTs && $shiftEndTs && $clockOutTs < $shiftEndTs) {
                $undertimeMins = (int)round(($shiftEndTs - $clockOutTs) / 60);
                $undertimeHrs  = round($undertimeMins / 60, 2);
            } else {
                $undertimeHrs  = (float)($row->ut ?? 0);
                $undertimeMins = (int)round($undertimeHrs * 60);
            }

            return [$undertimeMins, $undertimeHrs];
        };

        // ── Fetch All Matched Rows for Data Processing & Aggregation ───────
        $rawRows = $buildFilteredQuery()
            ->select(
                'ts.id',
                'ts.idacct',
                'ts.date',
                'ts.timein',
                'ts.timeout',
                'ts.ut',
                'ts.idpayperiod',
                'ts.created_at',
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
                DB::raw("COALESCE(pp.pay_process_status, 0) AS pay_process_status")
            )
            ->orderBy('ts.date', 'desc')
            ->get();

        // Map all processed rows with exact dynamic undertime calculation
        $allMappedRows = $rawRows->map(function ($row) use ($calculateUndertimeMetrics) {
            [$undertimeMins, $undertimeHrs] = $calculateUndertimeMetrics($row);

            $isProcessedInPayroll = ($row->pay_process_status == 1);
            $payrollStatus = $isProcessedInPayroll ? 'Processed' : 'Pending';

            $clockOutStr = !empty($row->timeout) ? date('h:i A', strtotime($row->timeout)) : 'N/A';
            $shiftEndStr = !empty($row->shift_ftime) ? date('h:i A', strtotime($row->shift_ftime)) : '05:00 PM';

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

            return [
                'id'                      => 'UT_' . $row->id,
                'idacct'                  => $row->idacct,
                'empid'                   => $empIdStr,
                'fullname'                => $row->fullname ?? 'Unknown Employee',
                'department'              => $row->department ?? 'General',
                'position'                => $row->position ?? 'Staff',
                'avatar_url'              => '',
                'date'                    => $row->date ? date('Y-m-d', strtotime($row->date)) : '',
                'clock_out'               => $clockOutStr,
                'shift_end'               => $shiftEndStr,
                'undertime_minutes'       => $undertimeMins,
                'undertime_deduction_hrs' => $undertimeHrs,
                'shift'                   => $shiftLabel,
                'payroll_status'          => $payrollStatus,
                'idpayperiod'             => $row->idpayperiod,
                'pay_period'              => $payPeriodText,
                'remarks'                 => "Early departure of {$undertimeMins} minutes",
                'created_at'              => $row->created_at ? (string)$row->created_at : '',
                'pay_process_status'      => $row->pay_process_status,
            ];
        });

        // ── 1. Paginated Undertime Logs (Tab 1) ─────────────────────────────
        $totalLogRecords = $allMappedRows->count();
        $totalLogPages   = max(1, (int)ceil($totalLogRecords / $perPage));
        $logOffset       = ($page - 1) * $perPage;
        $paginatedLogs   = $allMappedRows->slice($logOffset, $perPage)->values()->toArray();

        // ── 2. Employee Summaries (Tab 2) ──────────────────────────────────
        $groupedByEmployee = $allMappedRows->groupBy('idacct')->map(function ($rows) {
            $first = $rows->first();
            $totalCount = $rows->count();
            $totalMins  = $rows->sum('undertime_minutes');
            $totalHrs   = round($rows->sum('undertime_deduction_hrs'), 2);

            return [
                'idacct'                 => $first['idacct'],
                'empid'                  => $first['empid'],
                'fullname'               => $first['fullname'],
                'department'             => $first['department'],
                'position'               => $first['position'],
                'total_undertime_count'  => $totalCount,
                'total_undertime_minutes'=> $totalMins,
                'total_deduction_hrs'    => $totalHrs,
            ];
        })->sortByDesc('total_undertime_minutes')->values();

        $totalEmpRecords = $groupedByEmployee->count();
        $totalEmpPages   = max(1, (int)ceil($totalEmpRecords / $perPage));
        $empOffset       = ($empPage - 1) * $perPage;
        $paginatedEmps   = $groupedByEmployee->slice($empOffset, $perPage)->values()->toArray();

        // ── 3. Department Stats (Tab 3) ────────────────────────────────────
        $departmentStats = $allMappedRows->groupBy('department')->map(function ($rows, $dept) {
            $uniqueEmps = $rows->pluck('idacct')->unique()->count();
            $totalCount = $rows->count();
            $totalMins  = $rows->sum('undertime_minutes');
            $totalHrs   = round($rows->sum('undertime_deduction_hrs'), 2);

            return [
                'department'              => $dept,
                'total_employees'         => $uniqueEmps,
                'total_undertime_count'   => $totalCount,
                'total_undertime_minutes' => $totalMins,
                'total_deduction_hrs'     => $totalHrs,
            ];
        })->values()->toArray();

        // ── 4. Headline Stats ──────────────────────────────────────────────
        $totalUndertimeCount   = $allMappedRows->count();
        $totalEmployeesUndertime = $allMappedRows->pluck('idacct')->unique()->count();
        $totalUndertimeMinutes = $allMappedRows->sum('undertime_minutes');
        $totalDeductionHours   = round($allMappedRows->sum('undertime_deduction_hrs'), 2);
        $avgUndertimeMinutes   = $totalEmployeesUndertime > 0 ? round($totalUndertimeMinutes / $totalEmployeesUndertime, 1) : 0;
        $processedCount        = $allMappedRows->filter(fn($r) => $r['pay_process_status'] == 1)->count();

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
                'total_undertime_count'               => $totalUndertimeCount,
                'total_employees_undertime'           => $totalEmployeesUndertime,
                'total_undertime_minutes'             => $totalUndertimeMinutes,
                'total_deduction_hours'               => $totalDeductionHours,
                'avg_undertime_minutes_per_employee' => $avgUndertimeMinutes,
                'processed_undertime_count'           => $processedCount,
            ],
            'departments' => $departments,
            'statuses'    => ['All Statuses', 'Pending', 'Processed'],
            'pay_periods' => $payPeriods,
        ];
    }
}
