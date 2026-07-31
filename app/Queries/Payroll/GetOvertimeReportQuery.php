<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AppOvertime;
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
        $periodId   = $params['pay_period'] ?? null;
        $page       = (int)($params['page'] ?? 1);
        $empPage    = (int)($params['emp_page'] ?? 1);
        $perPage    = (int)($params['per_page'] ?? 15);

        // Helper Closure to build scoped/filtered app_overtime query
        $buildFilteredQuery = function() use ($search, $department, $status, $periodId) {
            $q = AppOvertime::from('app_overtime AS ao')
                ->leftJoin('vw_accounts_details AS wad', 'ao.idacct', '=', 'wad.id')
                ->leftJoin('payroll_period AS pp', 'ao.idpayperiod', '=', 'pp.id');

            if ($search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('ao.docnumber', 'like', "%{$search}%")
                      ->orWhere('wad.empid', 'like', "%{$search}%")
                      ->orWhere('wad.fullname', 'like', "%{$search}%")
                      ->orWhere('wad.unit', 'like', "%{$search}%")
                      ->orWhere('ao.remarks', 'like', "%{$search}%");
                });
            }

            if ($department && $department !== 'All Departments') {
                $q->where('wad.unit', $department);
            }

            if ($status && $status !== 'All Statuses') {
                if ($status === 'Approved' || $status === 'Approved Only') {
                    $q->where('ao.status', 1);
                } elseif ($status === 'Pending' || $status === 'Pending Approval') {
                    $q->where(function($sq) {
                        $sq->where('ao.status', 0)->orWhereNull('ao.status');
                    });
                } elseif ($status === 'Disapproved' || $status === 'Rejected') {
                    $q->where('ao.status', 2);
                }
            }

            if ($periodId) {
                $q->where('ao.idpayperiod', $periodId);
            }

            return $q;
        };

        // 1. Paginated Overtime Logs (Tab 1)
        $query = $buildFilteredQuery()
            ->select(
                'ao.id',
                'ao.docnumber',
                'ao.idacct',
                'ao.date',
                'ao.date_from',
                'ao.date_to',
                'ao.stime',
                'ao.etime',
                'ao.planhrs',
                'ao.hrs',
                'ao.remarks',
                'ao.idpayperiod',
                'ao.approvers',
                'ao.status AS db_status',
                'ao.created_at',
                'wad.empid',
                'wad.fullname',
                'wad.unit AS department',
                'wad.position AS position',
                'pp.period_start',
                'pp.period_end',
                'pp.period AS pay_period_label'
            );

        $paginated = $query->orderBy('ao.date', 'desc')->paginate($perPage, ['*'], 'page', $page);

        // Map Paginated Records to DTO
        $mappedRecords = collect($paginated->items())->map(function ($row) {
            $statusStr = 'Pending';
            if ($row->db_status == 1) {
                $statusStr = 'Approved';
            } elseif ($row->db_status == 2) {
                $statusStr = 'Disapproved';
            }

            $periodText = '';
            if (!empty($row->period_start) && !empty($row->period_end)) {
                $periodText = date('M d', strtotime($row->period_start)) . ' - ' . date('M d, Y', strtotime($row->period_end));
            } elseif (!empty($row->pay_period_label)) {
                $periodText = 'Pay Period ' . $row->pay_period_label;
            } else {
                $periodText = 'Jul 01 - Jul 15, 2026';
            }

            $approversList = [];
            if ($row->approvers) {
                $decoded = is_string($row->approvers) ? json_decode($row->approvers, true) : $row->approvers;
                if (is_array($decoded)) {
                    foreach ($decoded as $app) {
                        $approversList[] = [
                            'name'   => $app['name'] ?? ($app['fullname'] ?? 'Approver'),
                            'role'   => $app['role'] ?? ($app['position'] ?? 'Supervisor'),
                            'status' => $app['status'] ?? 'Approved',
                            'date'   => $app['date'] ?? date('Y-m-d H:i')
                        ];
                    }
                }
            }

            if (empty($approversList)) {
                $approversList = [
                    ['name' => 'Department Supervisor', 'role' => 'Line Manager', 'status' => $statusStr, 'date' => $row->date]
                ];
            }

            $planVal = (float)($row->planhrs ?? 4.0);
            $hrsVal  = (float)($row->hrs ?? 4.0);

            $sTimeStr = $row->stime ? date('H:i', strtotime($row->stime)) : '17:00';
            $eTimeStr = $row->etime ? date('H:i', strtotime($row->etime)) : '21:00';

            $rawId = !empty($row->empid) ? $row->empid : $row->idacct;
            $empIdStr = str_pad((string)$rawId, 5, '0', STR_PAD_LEFT);

            return [
                'id'              => $row->id,
                'docnumber'       => $row->docnumber ?? ('OT-' . date('Y') . '-' . str_pad($row->id, 4, '0', STR_PAD_LEFT)),
                'idacct'          => $row->idacct,
                'empid'           => $empIdStr,
                'fullname'        => $row->fullname ?? 'Employee Name',
                'department'      => $row->department ?? 'General',
                'position'        => $row->position ?? 'Staff',
                'date'            => $row->date,
                'date_from'       => $row->date_from ?? $row->date,
                'date_to'         => $row->date_to ?? $row->date,
                'stime'           => $sTimeStr,
                'etime'           => $eTimeStr,
                'planhrs'         => $planVal,
                'hrs'             => $hrsVal,
                'shift'           => 'Regular Day (08:00 - 17:00)',
                'approval_status' => $statusStr,
                'remarks'         => $row->remarks ?? 'Overtime request',
                'idpayperiod'     => $row->idpayperiod,
                'pay_period'      => $periodText,
                'approvers'       => $approversList,
                'created_at'      => $row->created_at ? (is_string($row->created_at) ? $row->created_at : $row->created_at->format('Y-m-d H:i')) : $row->date
            ];
        });

        // 2. Backend-Paginated Employee Summaries (Tab 2)
        $empQuery = AccountDetailVW::select('id', 'empid', 'fullname', 'unit AS department', 'position AS position');

        if ($search) {
            $empQuery->where(function ($q) use ($search) {
                $q->where('empid', 'like', "%{$search}%")
                  ->orWhere('fullname', 'like', "%{$search}%")
                  ->orWhere('unit', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($department && $department !== 'All Departments') {
            $empQuery->where('unit', $department);
        }

        $paginatedEmps = $empQuery->orderBy('empid', 'asc')->paginate($perPage, ['*'], 'emp_page', $empPage);

        $mappedEmployeeSummaries = collect($paginatedEmps->items())->map(function($emp) {
            $userOTs = AppOvertime::where('idacct', $emp->id)->get();
            $totalApps = $userOTs->count();

            $approvedHrs    = (float)$userOTs->where('status', 1)->sum('hrs');
            $pendingHrs     = (float)$userOTs->whereIn('status', [0, null])->sum('hrs');
            $disapprovedHrs = (float)$userOTs->where('status', 2)->sum('hrs');
            $totalHrs       = $approvedHrs + $pendingHrs;

            $rawId = !empty($emp->empid) ? $emp->empid : $emp->id;
            $empIdStr = str_pad((string)$rawId, 5, '0', STR_PAD_LEFT);

            return [
                'idacct'             => $emp->id,
                'empid'              => $empIdStr,
                'fullname'           => $emp->fullname ?? 'Employee Name',
                'department'         => $emp->department ?? 'General',
                'position'           => $emp->position ?? 'Staff',
                'total_applications' => $totalApps,
                'approved_ot_hrs'    => $approvedHrs,
                'pending_ot_hrs'     => $pendingHrs,
                'disapproved_ot_hrs' => $disapprovedHrs,
                'total_ot_hrs'       => $totalHrs
            ];
        })->values()->toArray();

        // 3. Department Stats Breakdown (Tab 3)
        $departmentStats = AppOvertime::from('app_overtime AS ao')
            ->leftJoin('vw_accounts_details AS wad', 'ao.idacct', '=', 'wad.id')
            ->whereNotNull('wad.unit')
            ->select(
                'wad.unit AS department',
                DB::raw('COUNT(ao.id) as total_applications'),
                DB::raw('SUM(CASE WHEN ao.status = 1 THEN CAST(COALESCE(ao.hrs, 0) AS DECIMAL(10,2)) ELSE 0 END) as approved_hrs'),
                DB::raw('SUM(CASE WHEN ao.status = 0 OR ao.status IS NULL THEN CAST(COALESCE(ao.hrs, 0) AS DECIMAL(10,2)) ELSE 0 END) as pending_hrs'),
                DB::raw('SUM(CAST(COALESCE(ao.hrs, 0) AS DECIMAL(10,2))) as total_ot_hrs')
            )
            ->groupBy('wad.unit')
            ->get()
            ->map(function($d) {
                return [
                    'department'         => $d->department,
                    'total_applications' => (int)$d->total_applications,
                    'total_ot_hrs'       => (float)$d->total_ot_hrs,
                    'approved_hrs'       => (float)$d->approved_hrs,
                    'pending_hrs'        => (float)$d->pending_hrs
                ];
            })
            ->values()
            ->toArray();

        // 4. Overall Headline Metrics (Scoped to Active Filters)
        $filteredAll = $buildFilteredQuery()->get();
        $totalApps   = $filteredAll->count();

        $totalOtHrs    = (float)$filteredAll->sum(fn($r) => (float)($r->hrs ?? 0));
        $approvedOtHrs = (float)$filteredAll->filter(fn($r) => $r->status == 1)->sum(fn($r) => (float)($r->hrs ?? 0));
        $pendingOtHrs  = (float)$filteredAll->filter(fn($r) => $r->status == 0 || is_null($r->status))->sum(fn($r) => (float)($r->hrs ?? 0));

        $activeStaffCount = $filteredAll->pluck('idacct')->unique()->count();
        $avgOtPerEmp      = $activeStaffCount > 0 ? round($totalOtHrs / $activeStaffCount, 1) : 0.0;

        // 5. Lookup Options
        $departments = AccountDetailVW::whereNotNull('unit')
            ->distinct()
            ->pluck('unit')
            ->prepend('All Departments')
            ->toArray();

        $targetYear = date('Y');
        $hasCurrentYear = PayPeriod::whereYear('period_start', $targetYear)
            ->orWhereYear('period_end', $targetYear)
            ->exists();

        $queryPeriods = PayPeriod::query();
        if ($hasCurrentYear) {
            $queryPeriods->where(function($q) use ($targetYear) {
                $q->whereYear('period_start', $targetYear)
                  ->orWhereYear('period_end', $targetYear);
            });
        }

        $payPeriods = $queryPeriods->orderBy('id', 'asc')->get()->map(function($p) {
            $label = '';
            if (!empty($p->period_start) && !empty($p->period_end)) {
                $label = date('M d', strtotime($p->period_start)) . ' - ' . date('M d, Y', strtotime($p->period_end));
            } elseif (!empty($p->period)) {
                $label = 'Pay Period ' . $p->period;
            } else {
                $label = 'Period #' . $p->id;
            }
            return [
                'id'           => $p->id,
                'period_label' => $label
            ];
        })->toArray();

        return [
            'records' => [
                'data'         => $mappedRecords->toArray(),
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'from'         => $paginated->firstItem() ?? 0,
                'to'           => $paginated->lastItem() ?? 0,
                'total'        => $paginated->total()
            ],
            'employee_summaries' => [
                'data'         => $mappedEmployeeSummaries,
                'current_page' => $paginatedEmps->currentPage(),
                'last_page'    => $paginatedEmps->lastPage(),
                'from'         => $paginatedEmps->firstItem() ?? 0,
                'to'           => $paginatedEmps->lastItem() ?? 0,
                'total'        => $paginatedEmps->total()
            ],
            'department_stats'   => $departmentStats,
            'stats'              => [
                'total_applications'     => $totalApps,
                'total_ot_hours'        => $totalOtHrs,
                'approved_ot_hours'     => $approvedOtHrs,
                'pending_ot_hours'      => $pendingOtHrs,
                'avg_ot_per_employee'   => $avgOtPerEmp,
                'active_employees_on_ot' => $activeStaffCount
            ],
            'departments'        => $departments,
            'statuses'           => ['All Statuses', 'Approved Only', 'Pending Approval', 'Disapproved'],
            'pay_periods'        => $payPeriods
        ];
    }
}
