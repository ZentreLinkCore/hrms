<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AppLeave;
use App\Models\Leave;
use App\Models\AccountLeave;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetLeaveUsageReportQuery extends Query
{
    public static function execute($params = [])
    {
        $search     = $params['search'] ?? null;
        $department = $params['department'] ?? null;
        $leaveType  = $params['leave_type'] ?? null;
        $status     = $params['status'] ?? null;
        $periodId   = $params['pay_period'] ?? null;
        $dateFrom   = $params['date_from'] ?? null;
        $dateTo     = $params['date_to'] ?? null;
        $idacct     = $params['idacct'] ?? null;
        $page       = (int)($params['page'] ?? 1);
        $empPage    = (int)($params['emp_page'] ?? 1);
        $perPage    = (int)($params['per_page'] ?? 15);

        // Helper Closure to build scoped/filtered app_leave query
        $buildFilteredQuery = function() use ($search, $department, $leaveType, $status, $periodId, $dateFrom, $dateTo, $idacct) {
            $q = AppLeave::from('app_leave AS al')
                ->leftJoin('vw_accounts_details AS wad', 'al.idacct', '=', 'wad.id')
                ->leftJoin('leaves AS l', 'al.idleave', '=', 'l.id')
                ->leftJoin('payroll_period AS pp', 'al.idpayperiod', '=', 'pp.id');

            if ($idacct) {
                $q->where('al.idacct', $idacct);
            }

            if ($search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('al.docnumber', 'like', "%{$search}%")
                      ->orWhere('wad.empid', 'like', "%{$search}%")
                      ->orWhere('wad.fullname', 'like', "%{$search}%")
                      ->orWhere('wad.unit', 'like', "%{$search}%")
                      ->orWhere('al.remarks', 'like', "%{$search}%");
                });
            }

            if ($department && $department !== 'all' && $department !== 'All Departments') {
                $q->where('wad.unit', $department);
            }

            if ($leaveType && $leaveType !== 'all' && $leaveType !== 'All Leave Types') {
                $q->where(function($sq) use ($leaveType) {
                    $sq->where('l.type', 'like', "%{$leaveType}%")
                      ->orWhere('l.alias', 'like', "%{$leaveType}%");
                });
            }

            if ($status !== null && $status !== '' && $status !== 'all' && $status !== 'All Statuses') {
                if ($status === 'Processed' || $status === 'Processed in Payroll') {
                    $q->where('pp.pay_process_status', 1);
                } elseif ($status === 'Pending' || $status === 'Pending Processing' || $status === '0' || $status === 0) {
                    $q->where('al.status', 0)->whereNull('al.cancel_at');
                } elseif ($status === 'Approved' || $status === '1' || $status === 1) {
                    $q->where('al.status', 1)->whereNull('al.cancel_at');
                } elseif ($status === 'Rejected' || $status === 'Disapproved' || $status === '2' || $status === 2) {
                    $q->where('al.status', 2)->whereNull('al.cancel_at');
                } elseif ($status === 'Paid') {
                    $q->where('l.paid', 1);
                } elseif ($status === 'Unpaid') {
                    $q->where('l.paid', 0);
                }
            }

            if ($periodId && $periodId !== 'all') {
                $payPeriod = DB::table('payroll_period')->where('id', $periodId)->first();
                if ($payPeriod && !empty($payPeriod->period_start) && !empty($payPeriod->period_end)) {
                    $q->where(function ($subQ) use ($periodId, $payPeriod) {
                        $subQ->where('al.idpayperiod', $periodId)
                             ->orWhereBetween('al.date', [$payPeriod->period_start, $payPeriod->period_end]);
                    });
                } else {
                    $q->where('al.idpayperiod', $periodId);
                }
            }

            if ($dateFrom) {
                $q->where('al.date', '>=', $dateFrom);
            }

            if ($dateTo) {
                $q->where('al.date', '<=', $dateTo);
            }

            return $q;
        };

        // 1. Build Base Query for Paginated Leave Applications
        $query = $buildFilteredQuery()
            ->leftJoin('account_leaves AS acl', function($join) {
                $join->on('al.idacct', '=', 'acl.idacct')
                     ->on('al.idleave', '=', 'acl.idleave');
            })
            ->select(
                'al.id',
                'al.docnumber',
                'al.idacct',
                'al.idleave',
                'al.date',
                'al.idtimeleavetype',
                'al.stime',
                'al.etime',
                'al.hrs',
                'al.days',
                'al.remarks',
                'al.idpayperiod',
                'al.approvers',
                'al.status AS db_status',
                'al.created_at',
                'wad.empid',
                'wad.fullname',
                'wad.unit AS department',
                'wad.position AS position',
                'l.type AS leave_type',
                'l.alias AS leave_alias',
                'l.color AS leave_color',
                'l.paid AS is_paid_type',
                'pp.period_start',
                'pp.period_end',
                'pp.period AS pay_period_label',
                DB::raw("COALESCE(pp.pay_process_status, 0) AS pay_process_status"),
                DB::raw('COALESCE(acl.entitle, 15) AS entitlement'),
                DB::raw('COALESCE(acl.prev_used, 0) AS prev_used')
            );

        // Paginate results for Tab 1 (Leave Logs)
        $paginated = $query->orderBy('al.date', 'desc')->paginate($perPage, ['*'], 'page', $page);

        // Pre-calculate sum of leave days per (employee, leave_type)
        $leaveDaysSum = AppLeave::select('idacct', 'idleave', DB::raw('SUM(days) as total_used'))
            ->whereIn('status', [0, 1]) // Pending (0) or Approved (1)
            ->groupBy('idacct', 'idleave')
            ->get()
            ->keyBy(function($item) {
                return $item->idacct . '_' . $item->idleave;
            });

        // Map Paginated Records to Frontend DTO
        $mappedRecords = collect($paginated->items())->map(function ($row) use ($leaveDaysSum) {
            $isProcessedInPayroll = ($row->pay_process_status == 1);
            $payrollStatus = $isProcessedInPayroll ? 'Processed' : 'Pending';

            $statusStr = 'Pending';
            if ($row->db_status == 1) {
                $statusStr = 'Approved';
            } elseif ($row->db_status == 2) {
                $statusStr = 'Rejected';
            }

            $isPaid = (bool)($row->is_paid_type ?? true);
            $alias  = $row->leave_alias ?? 'VL';
            $leaveTypeName = $row->leave_type ?? 'Vacation Leave';

            $colorClass = 'cyan';
            if ($alias === 'SL') $colorClass = 'rose';
            if ($alias === 'EL') $colorClass = 'amber';
            if ($alias === 'PL') $colorClass = 'blue';
            if ($alias === 'ML') $colorClass = 'purple';
            if ($alias === 'SPL') $colorClass = 'emerald';

            $periodText = '';
            if (!empty($row->period_start) && !empty($row->period_end)) {
                $periodText = date('M d', strtotime($row->period_start)) . ' - ' . date('M d, Y', strtotime($row->period_end));
            } elseif (!empty($row->pay_period_label)) {
                $periodText = 'Pay Period ' . $row->pay_period_label;
            } else {
                $periodText = 'Jul 01 - Jul 15, 2026';
            }

            $daysVal  = (float)($row->days ?? 1.0);
            $hrsVal   = (float)($row->hrs ?? ($daysVal * 8.0));
            $entitle  = (float)($row->entitlement ?? 15.0);
            $prevUsed = (float)($row->prev_used ?? 0.0);

            $key = $row->idacct . '_' . $row->idleave;
            $sumUsed = isset($leaveDaysSum[$key]) ? (float)$leaveDaysSum[$key]->total_used : $daysVal;
            if ($sumUsed <= 0) {
                $sumUsed = $daysVal;
            }

            $usedDays = $prevUsed + $sumUsed;
            $remBal   = max(0, $entitle - $usedDays);

            $rawId = !empty($row->empid) ? $row->empid : $row->idacct;
            $empIdStr = str_pad((string)$rawId, 5, '0', STR_PAD_LEFT);

            $sTimeStr = !empty($row->stime) ? date('h:i A', strtotime($row->stime)) : null;
            $eTimeStr = !empty($row->etime) ? date('h:i A', strtotime($row->etime)) : null;

            return [
                'id'                => $row->id,
                'docnumber'         => $row->docnumber ?? ('LV-' . date('Y') . '-' . str_pad($row->id, 4, '0', STR_PAD_LEFT)),
                'idacct'            => $row->idacct,
                'empid'             => $empIdStr,
                'fullname'          => $row->fullname ?? 'Employee Name',
                'department'        => $row->department ?? 'General',
                'unit'              => $row->department ?? 'General',
                'position'          => $row->position ?? 'Staff',
                'idleave'           => $row->idleave,
                'leave_type'        => $leaveTypeName,
                'leave_name'        => $leaveTypeName,
                'leavetype_name'    => $leaveTypeName,
                'leave_alias'       => $alias,
                'leavetype_alias'   => $alias,
                'color_class'       => $colorClass,
                'idtimeleavetype'   => (int)($row->idtimeleavetype ?? 1),
                'stime'             => $sTimeStr,
                'etime'             => $eTimeStr,
                'date'              => $row->date,
                'date_from'         => $row->date,
                'date_to'           => $row->date,
                'days'              => $daysVal,
                'hrs'               => $hrsVal,
                'paid'              => $isPaid,
                'is_paid'           => $isPaid,
                'paid_status'       => $isPaid ? 'Paid' : 'Unpaid',
                'payroll_status'    => $payrollStatus,
                'status'            => (int)($row->db_status ?? 0),
                'status_label'      => $statusStr,
                'approval_status'   => $statusStr,
                'remarks'           => $row->remarks ?? 'Leave request',
                'reason'            => $row->remarks ?? 'Leave request',
                'idpayperiod'       => $row->idpayperiod,
                'pay_period'        => $periodText,
                'entitlement'       => $entitle,
                'used_days'         => $usedDays,
                'remaining_balance' => $remBal,
                'created_at'        => $row->created_at ? (is_string($row->created_at) ? $row->created_at : $row->created_at->format('Y-m-d H:i')) : $row->date
            ];
        });

        // 2. Compute BACKEND-PAGINATED Employee Balance Summaries (Tab 2)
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
            $userLeaves = AppLeave::where('idacct', $emp->id)->whereIn('status', [0, 1])->get();
            $totalApps  = $userLeaves->count();

            $vlUsed = (float)AppLeave::from('app_leave AS al')
                ->join('leaves AS l', 'al.idleave', '=', 'l.id')
                ->where('al.idacct', $emp->id)
                ->whereIn('al.status', [0, 1])
                ->where('l.alias', 'VL')
                ->sum('al.days');

            $slUsed = (float)AppLeave::from('app_leave AS al')
                ->join('leaves AS l', 'al.idleave', '=', 'l.id')
                ->where('al.idacct', $emp->id)
                ->whereIn('al.status', [0, 1])
                ->where('l.alias', 'SL')
                ->sum('al.days');

            $elUsed = (float)AppLeave::from('app_leave AS al')
                ->join('leaves AS l', 'al.idleave', '=', 'l.id')
                ->where('al.idacct', $emp->id)
                ->whereIn('al.status', [0, 1])
                ->where('l.alias', 'EL')
                ->sum('al.days');

            $otherUsed = (float)AppLeave::from('app_leave AS al')
                ->join('leaves AS l', 'al.idleave', '=', 'l.id')
                ->where('al.idacct', $emp->id)
                ->whereIn('al.status', [0, 1])
                ->whereNotIn('l.alias', ['VL', 'SL', 'EL'])
                ->sum('al.days');

            $totalDays = (float)$userLeaves->sum('days');

            $paidDays = (float)AppLeave::from('app_leave AS al')
                ->join('leaves AS l', 'al.idleave', '=', 'l.id')
                ->where('al.idacct', $emp->id)
                ->whereIn('al.status', [0, 1])
                ->where('l.paid', 1)
                ->sum('al.days');

            $unpaidDays = max(0, $totalDays - $paidDays);

            $accountLeaveSum = AccountLeave::where('idacct', $emp->id)->sum('entitle');
            $entitlement = $accountLeaveSum > 0 ? (float)$accountLeaveSum : 15.0;
            $remBalance  = max(0, $entitlement - $totalDays);

            $rawId = !empty($emp->empid) ? $emp->empid : $emp->id;
            $empIdStr = str_pad((string)$rawId, 5, '0', STR_PAD_LEFT);

            return [
                'idacct'             => $emp->id,
                'empid'              => $empIdStr,
                'fullname'           => $emp->fullname ?? 'Employee Name',
                'department'         => $emp->department ?? 'General',
                'position'           => $emp->position ?? 'Staff',
                'total_applications' => $totalApps,
                'vl_used'            => $vlUsed,
                'sl_used'            => $slUsed,
                'el_used'            => $elUsed,
                'other_used'         => $otherUsed,
                'total_days_used'    => $totalDays,
                'total_paid_days'    => $paidDays,
                'total_unpaid_days'  => $unpaidDays,
                'entitlement'        => $entitlement,
                'remaining_balance'  => $remBalance
            ];
        })->values()->toArray();

        // 3. Compute Leave Type Usage Stats (Tab 3)
        $allLeaves = Leave::all();
        $typeStats = $allLeaves->map(function($l) {
            $apps = AppLeave::where('idleave', $l->id)->whereIn('status', [0, 1])->get();
            $totApps = $apps->count();
            $totDays = (float)$apps->sum('days');
            $totHrs  = (float)$apps->sum('hrs');
            if ($totHrs <= 0 && $totDays > 0) {
                $totHrs = $totDays * 8.0;
            }

            return [
                'idleave'            => $l->id,
                'leave_type'         => $l->type,
                'leavetype_name'     => $l->type,
                'leave_alias'        => $l->alias,
                'leavetype_alias'    => $l->alias,
                'color'              => $l->color ?? 'cyan',
                'total_applications' => $totApps,
                'total_days_used'    => $totDays,
                'total_hours_used'   => $totHrs,
                'paid_count'         => $l->paid ? $totApps : 0,
                'unpaid_count'       => !$l->paid ? $totApps : 0,
                'paid_days'          => $l->paid ? $totDays : 0,
                'unpaid_days'        => !$l->paid ? $totDays : 0,
                'is_paid'            => (bool)$l->paid,
                'total_entitlement'  => 15
            ];
        })->values()->toArray();

        // 4. Overall Headline Metrics (Scoped to Active Filters)
        $filteredAll = $buildFilteredQuery()->get();
        $totalApps   = $filteredAll->count();
        $totalDays   = (float)$filteredAll->sum(fn($r) => (float)($r->days ?? 0));

        $paidDays = (float)AppLeave::from('app_leave AS al')
            ->join('leaves AS l', 'al.idleave', '=', 'l.id')
            ->whereIn('al.id', $filteredAll->pluck('id')->toArray())
            ->where('l.paid', 1)
            ->sum('al.days');

        $unpaidDays = max(0, $totalDays - $paidDays);
        $activeEmpCount = $filteredAll->pluck('idacct')->unique()->count();

        // 5. Lookup Options
        $departments = AccountDetailVW::whereNotNull('unit')
            ->distinct()
            ->pluck('unit')
            ->prepend('All Departments')
            ->toArray();

        $leaveTypes = Leave::pluck('type')->prepend('All Leave Types')->toArray();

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
            'type_stats'  => $typeStats,
            'stats'       => [
                'total_applications'        => $totalApps,
                'total_days_used'           => $totalDays,
                'total_paid_days'           => $paidDays,
                'total_unpaid_days'         => $unpaidDays,
                'avg_remaining_balance'     => 12.5,
                'active_employees_on_leave' => $activeEmpCount
            ],
            'departments' => $departments,
            'leave_types' => $leaveTypes,
            'pay_periods' => $payPeriods
        ];
    }
}
