<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\Timesheet;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetNightDifferentialReportQuery extends Query
{
    public static function execute($params = [])
    {
        $search     = $params['search'] ?? null;
        $department = $params['department'] ?? null;
        $status     = $params['status'] ?? null;
        $ndType     = $params['nd_type'] ?? null;
        $periodId   = $params['pay_period'] ?? null;
        $dateFrom   = $params['date_from'] ?? null;
        $dateTo     = $params['date_to'] ?? null;
        $page       = (int)($params['page'] ?? 1);
        $empPage    = (int)($params['emp_page'] ?? 1);
        $perPage    = (int)($params['per_page'] ?? ($params['perPage'] ?? ($params['entries'] ?? 15)));
        if ($perPage <= 0) {
            $perPage = 15;
        }

        // Helper closure for building scoped queries on timesheet logs with night differential (np > 0)
        $buildFilteredQuery = function() use ($search, $department, $status, $ndType, $periodId, $dateFrom, $dateTo) {
            $q = Timesheet::from('timesheet AS ts')
                ->leftJoin('vw_accounts_details AS wad', 'ts.idacct', '=', 'wad.id')
                ->leftJoin('payroll_period AS pp', 'ts.idpayperiod', '=', 'pp.id')
                ->leftJoin('shift AS s', 'ts.idshift', '=', 's.id')
                ->where(function($sq) {
                    $sq->where('ts.np', '>', 0)
                       ->orWhereNotNull('ts.np_start');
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
                    $q->where('ts.is_locked', 1);
                } elseif ($status === 'Pending' || $status === 'Pending Processing') {
                    $q->where(function($sq) {
                        $sq->where('ts.is_locked', 0)->orWhereNull('ts.is_locked');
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

        // 1. Paginated Timesheet ND Logs (Tab 1)
        $query = $buildFilteredQuery()
            ->select(
                'ts.id',
                'ts.idacct',
                'ts.date',
                'ts.timein',
                'ts.timeout',
                'ts.date_in',
                'ts.date_out',
                'ts.np',
                'ts.idshift',
                'ts.holidayid',
                'ts.is_locked',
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
                'pp.period_end'
            );

        $paginated = $query->orderBy('ts.date', 'desc')->paginate($perPage, ['*'], 'page', $page);

        // Map Records
        $mappedRecords = collect($paginated->items())->map(function ($row) {
            $payrollStatus = ($row->is_locked == 1) ? 'Processed' : 'Pending';

            // Determine Night Diff Type & Multiplier
            $ndTypeLabel = 'Regular ND';
            $rateFactor = 1.10;
            if ($row->holidayid && $row->holidayid > 0) {
                $ndTypeLabel = 'Holiday ND';
                $rateFactor = 1.50;
            }

            $shiftLabel = $row->shift_name ?? 'Night Shift';
            if ($row->shift_stime && $row->shift_ftime) {
                $shiftLabel .= ' (' . substr($row->shift_stime, 0, 5) . ' - ' . substr($row->shift_ftime, 0, 5) . ')';
            }

            $clockInStr  = $row->timein  ? ($row->date_in  ? $row->date_in . ' ' . $row->timein  : $row->date . ' ' . $row->timein)  : '—';
            $clockOutStr = $row->timeout ? ($row->date_out ? $row->date_out . ' ' . $row->timeout : $row->date . ' ' . $row->timeout) : '—';

            $payPeriodLabel = '';
            if (!empty($row->period_start) && !empty($row->period_end)) {
                $payPeriodLabel = date('M d, Y', strtotime($row->period_start)) . ' - ' . date('M d, Y', strtotime($row->period_end));
            } elseif (!empty($row->pay_period_label)) {
                $payPeriodLabel = 'Pay Period #' . $row->pay_period_label;
            } else {
                $payPeriodLabel = 'N/A';
            }

            $rawEmpId = !empty($row->empid) ? $row->empid : $row->idacct;
            $empIdStr = str_pad((string)$rawEmpId, 5, '0', STR_PAD_LEFT);

            return [
                'id'             => $row->id,
                'idacct'         => $row->idacct,
                'empid'          => $empIdStr,
                'fullname'       => $row->fullname ?? 'Unknown Employee',
                'department'     => $row->department ?? 'General',
                'position'       => $row->position ?? 'Staff',
                'avatar_url'     => '',
                'date'           => $row->date ? date('Y-m-d', strtotime($row->date)) : '',
                'clock_in'       => $clockInStr,
                'clock_out'      => $clockOutStr,
                'nd_hours'       => round((float)($row->np ?? 0), 2),
                'nd_rate_factor' => $rateFactor,
                'nd_type'        => $ndTypeLabel,
                'shift'          => $shiftLabel,
                'payroll_status' => $payrollStatus,
                'idpayperiod'    => $row->idpayperiod,
                'pay_period'     => $payPeriodLabel,
                'created_at'     => $row->created_at ? (string)$row->created_at : ''
            ];
        });

        // Filter by ND Type if requested
        if ($ndType && $ndType !== 'All ND Types') {
            $mappedRecords = $mappedRecords->filter(function($r) use ($ndType) {
                return $r['nd_type'] === $ndType;
            })->values();
        }

        // 2. Employee Summaries (Tab 2)
        $empSummaryQuery = $buildFilteredQuery()
            ->select(
                'ts.idacct',
                'wad.empid',
                'wad.fullname',
                'wad.unit AS department',
                'wad.position AS position',
                DB::raw('COUNT(DISTINCT ts.date) AS total_days_worked'),
                DB::raw('SUM(CASE WHEN ts.holidayid IS NULL OR ts.holidayid = 0 THEN ts.np ELSE 0 END) AS regular_nd_hrs'),
                DB::raw('SUM(CASE WHEN ts.holidayid IS NOT NULL AND ts.holidayid > 0 THEN ts.np ELSE 0 END) AS holiday_nd_hrs'),
                DB::raw('SUM(ts.np) AS total_nd_hrs')
            )
            ->groupBy('ts.idacct', 'wad.empid', 'wad.fullname', 'wad.unit', 'wad.position');

        $empPaginated = $empSummaryQuery->orderBy('total_nd_hrs', 'desc')->paginate($perPage, ['*'], 'emp_page', $empPage);

        $mappedEmpSummaries = collect($empPaginated->items())->map(function ($row) {
            $rawEmpId = !empty($row->empid) ? $row->empid : $row->idacct;
            $empIdStr = str_pad((string)$rawEmpId, 5, '0', STR_PAD_LEFT);

            return [
                'idacct'            => $row->idacct,
                'empid'             => $empIdStr,
                'fullname'          => $row->fullname ?? 'Unknown Employee',
                'department'        => $row->department ?? 'General',
                'position'          => $row->position ?? 'Staff',
                'total_days_worked' => (int)$row->total_days_worked,
                'regular_nd_hrs'    => round((float)($row->regular_nd_hrs ?? 0), 2),
                'rest_day_nd_hrs'   => 0,
                'holiday_nd_hrs'    => round((float)($row->holiday_nd_hrs ?? 0), 2),
                'total_nd_hrs'      => round((float)($row->total_nd_hrs ?? 0), 2)
            ];
        });

        // 3. Department Stats (Tab 3)
        $deptStatsRaw = $buildFilteredQuery()
            ->select(
                DB::raw("COALESCE(wad.unit, 'General') AS department"),
                DB::raw('COUNT(DISTINCT ts.idacct) AS total_employees'),
                DB::raw('SUM(ts.np) AS total_nd_hrs'),
                DB::raw('SUM(CASE WHEN ts.holidayid IS NULL OR ts.holidayid = 0 THEN ts.np ELSE 0 END) AS regular_nd_hrs'),
                DB::raw('SUM(CASE WHEN ts.holidayid IS NOT NULL AND ts.holidayid > 0 THEN ts.np ELSE 0 END) AS holiday_nd_hrs')
            )
            ->groupBy(DB::raw("COALESCE(wad.unit, 'General')"))
            ->orderBy(DB::raw('SUM(ts.np)'), 'desc')
            ->get();

        $departmentStats = $deptStatsRaw->map(function ($row) {
            return [
                'department'      => $row->department,
                'total_employees' => (int)$row->total_employees,
                'total_nd_hrs'    => round((float)($row->total_nd_hrs ?? 0), 2),
                'regular_nd_hrs'  => round((float)($row->regular_nd_hrs ?? 0), 2),
                'holiday_nd_hrs'  => round((float)($row->holiday_nd_hrs ?? 0), 2)
            ];
        });

        // 4. Report Overview Stats
        $allFilteredQuery = $buildFilteredQuery();
        $totalHeadcount = (int)$allFilteredQuery->distinct('ts.idacct')->count('ts.idacct');
        $totalNdHours   = round((float)$buildFilteredQuery()->sum('ts.np'), 2);
        $regularNdHours = round((float)$buildFilteredQuery()->where(function($q) {
            $q->whereNull('ts.holidayid')->orWhere('ts.holidayid', 0);
        })->sum('ts.np'), 2);
        $holidayNdHours = round((float)$buildFilteredQuery()->where('ts.holidayid', '>', 0)->sum('ts.np'), 2);
        $processedHrs   = round((float)$buildFilteredQuery()->where('ts.is_locked', 1)->sum('ts.np'), 2);

        $avgNdPerEmp = $totalHeadcount > 0 ? round($totalNdHours / $totalHeadcount, 1) : 0;

        // 5. Dropdown lists
        $departments = DB::table('vw_accounts_details')
            ->whereNotNull('unit')
            ->where('unit', '!=', '')
            ->distinct()
            ->pluck('unit')
            ->sort()
            ->values()
            ->toArray();
        array_unshift($departments, 'All Departments');

        $payPeriods = PayPeriod::query()
            ->orderBy('id', 'desc')
            ->limit(24)
            ->get()
            ->map(function ($p) {
                $periodLabel = '';
                if (!empty($p->period_start) && !empty($p->period_end)) {
                    $periodLabel = date('M d, Y', strtotime($p->period_start)) . ' - ' . date('M d, Y', strtotime($p->period_end));
                } else {
                    $periodLabel = 'Pay Period #' . ($p->period ?? $p->id);
                }
                return [
                    'id'           => $p->id,
                    'period_label' => $periodLabel
                ];
            })
            ->toArray();

        return [
          'records' => [
            'data'         => $mappedRecords,
            'current_page' => $paginated->currentPage(),
            'last_page'    => $paginated->lastPage(),
            'from'         => $paginated->firstItem() ?? 0,
            'to'           => $paginated->lastItem() ?? 0,
            'total'        => $paginated->total()
          ],
          'employee_summaries' => [
            'data'         => $mappedEmpSummaries,
            'current_page' => $empPaginated->currentPage(),
            'last_page'    => $empPaginated->lastPage(),
            'from'         => $empPaginated->firstItem() ?? 0,
            'to'           => $empPaginated->lastItem() ?? 0,
            'total'        => $empPaginated->total()
          ],
          'department_stats' => $departmentStats,
          'stats' => [
            'total_headcount'     => $totalHeadcount,
            'total_nd_hours'      => $totalNdHours,
            'regular_nd_hours'    => $regularNdHours,
            'holiday_nd_hours'    => $holidayNdHours,
            'avg_nd_per_employee' => $avgNdPerEmp,
            'processed_nd_hours'  => $processedHrs
          ],
          'departments' => $departments,
          'statuses'    => ['All Statuses', 'Processed', 'Pending'],
          'pay_periods' => $payPeriods
        ];
    }
}
