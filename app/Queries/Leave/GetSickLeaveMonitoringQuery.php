<?php

namespace App\Queries\Leave;

use App\Queries\Query;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Models\AccountDetailVW;
use App\Models\AppLeave;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GetSickLeaveMonitoringQuery extends Query
{
    /**
     * Execute sick leave monitoring report query with grouping, filters, and dashboard stats.
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = [])
    {
        $sort = $params['sort'] ?? 'desc';
        $search = $params['search'] ?? null;
        $entries = (int) ($params['entries'] ?? 10);
        $status = $params['status'] ?? null;
        $payPeriodId = $params['pay_period_id'] ?? null;

        $period = null;
        if (!empty($payPeriodId)) {
            $period = HandlePayPeriodQuery::handlePeriod(['idperiod' => $payPeriodId]);
            // If HandlePayPeriodQuery returned a response object or error, normalize to null
            if (!is_array($period) || empty($period['id'])) {
                $period = null;
            }
        }

        // Query grouped employees who have sick leave applications
        $query = AccountDetailVW::query()
            ->join('app_leave', 'vw_accounts_details.id', '=', 'app_leave.idacct')
            ->join('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile'
            )
            ->where('vw_accounts_details.id', '!=', 1)
            ->where(function ($q) {
                $q->whereIn('leaves.alias', ['SL', 'SLH', 'PSL'])
                  ->orWhere('leaves.type', 'like', '%sick%');
            })
            ->groupBy(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.status',
                'vw_accounts_details.profile'
            )
            ->orderBy('vw_accounts_details.fullname', 'asc');

        if (!$search) {
            $query->where('vw_accounts_details.status', 1);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('app_leave.remarks', 'like', "%{$search}%")
                  ->orWhere('app_leave.docnumber', 'like', "%{$search}%")
                  ->orWhere('leaves.type', 'like', "%{$search}%");
            });
        }

        if ($status !== null && $status !== '' && $status !== 'All') {
            $query->where('app_leave.status', $status);
        }

        if ($period) {
            $query->where(function ($q) use ($period) {
                $q->where('app_leave.idpayperiod', $period['id'])
                  ->orWhereBetween('app_leave.date', [$period['period_start'], $period['period_end']]);
            });
        }

        $employees = $query->paginate($entries);

        // Populate and format individual sick leaves for each employee
        foreach ($employees as $emp) {
            if (isset($emp->id)) {
                $leavesQuery = AppLeave::query()
                    ->join('leaves', 'app_leave.idleave', '=', 'leaves.id')
                    ->select(
                        'app_leave.id',
                        'app_leave.docnumber',
                        'app_leave.date',
                        'app_leave.remarks',
                        'app_leave.file',
                        'app_leave.approvers',
                        'app_leave.status',
                        'app_leave.date_approve',
                        'app_leave.created_at',
                        'app_leave.days',
                        'app_leave.stime',
                        'app_leave.etime',
                        'app_leave.idtimeleavetype',
                        'leaves.type as leavetype',
                        'leaves.alias as leavealias',
                        DB::raw("IF(app_leave.idtimeleavetype = 1, 'Whole Day', IF(app_leave.idtimeleavetype = 2, '1st Half', '2nd Half')) as dy_type"),
                        DB::raw("DATE_FORMAT(app_leave.date, '%M %e, %Y') as date_formatted"),
                        DB::raw("DATE_FORMAT(app_leave.date_approve, '%M %e, %Y') as date_approve_formatted"),
                        DB::raw("IF(app_leave.status = 1, 'Approved', IF(app_leave.status = 0, 'Pending', IF(app_leave.status = 2, 'Disapproved', 'Canceled'))) as status_name")
                    )
                    ->where('app_leave.idacct', $emp->id)
                    ->where(function ($q) {
                        $q->whereIn('leaves.alias', ['SL', 'SLH', 'PSL'])
                          ->orWhere('leaves.type', 'like', '%sick%');
                    })
                    ->orderBy('app_leave.date', $sort);

                if ($status !== null && $status !== '' && $status !== 'All') {
                    $leavesQuery->where('app_leave.status', $status);
                }

                if ($period) {
                    $leavesQuery->where(function ($q) use ($period) {
                        $q->where('app_leave.idpayperiod', $period['id'])
                          ->orWhereBetween('app_leave.date', [$period['period_start'], $period['period_end']]);
                    });
                }

                if ($search) {
                    $leavesQuery->where(function ($q) use ($search) {
                        $q->where('app_leave.remarks', 'like', "%{$search}%")
                          ->orWhere('app_leave.docnumber', 'like', "%{$search}%")
                          ->orWhere('leaves.type', 'like', "%{$search}%");
                    });
                }

                $emp->sickleaves = $leavesQuery->get()->map(function ($leave) use ($emp) {
                    $leave->empid = $emp->empid;
                    $leave->lvstart = $leave->stime ? Carbon::parse($leave->stime)->format('h:i A') : 'N/A';
                    $leave->lvend   = $leave->etime ? Carbon::parse($leave->etime)->format('h:i A') : 'N/A';
                    $leave->approvers = collect(json_decode($leave->approvers ?? '[]'))->map(function ($approver) {
                        $account = isset($approver->approver) ? AccountDetailVW::find($approver->approver) : null;
                        return [
                            'id'            => $approver->id ?? null,
                            'order'         => $approver->order ?? 1,
                            'status'        => match ((int) ($approver->status ?? 0)) {
                                0 => 'Pending',
                                1 => 'Approved',
                                2 => 'Disapproved',
                                3 => 'Canceled',
                                default => 'Pending',
                            },
                            'role'          => $approver->role ?? 'Designated Approver',
                            'approver_id'   => $approver->approver ?? null,
                            'approver_name' => $account->fullname ?? 'Unknown',
                            'date_approve'  => !empty($approver->date_approve)
                                                ? Carbon::parse($approver->date_approve)->format('Y-m-d H:i:s')
                                                : null,
                            'remarks'       => $approver->remarks ?? null,
                        ];
                    });
                    return $leave;
                });
            }
        }

        // Summary stats for dashboard widgets
        $stats = [
            'total_pending' => AppLeave::join('leaves', 'app_leave.idleave', '=', 'leaves.id')
                ->where('app_leave.status', 0)
                ->where(function ($q) {
                    $q->whereIn('leaves.alias', ['SL', 'SLH', 'PSL'])
                      ->orWhere('leaves.type', 'like', '%sick%');
                })
                ->count(),
            'total_approved_this_month' => AppLeave::join('leaves', 'app_leave.idleave', '=', 'leaves.id')
                ->where('app_leave.status', 1)
                ->whereMonth('app_leave.date', Carbon::now()->month)
                ->whereYear('app_leave.date', Carbon::now()->year)
                ->where(function ($q) {
                    $q->whereIn('leaves.alias', ['SL', 'SLH', 'PSL'])
                      ->orWhere('leaves.type', 'like', '%sick%');
                })
                ->count(),
            'total_today' => AppLeave::join('leaves', 'app_leave.idleave', '=', 'leaves.id')
                ->where('app_leave.status', 1)
                ->whereDate('app_leave.date', Carbon::today()->toDateString())
                ->where(function ($q) {
                    $q->whereIn('leaves.alias', ['SL', 'SLH', 'PSL'])
                      ->orWhere('leaves.type', 'like', '%sick%');
                })
                ->count(),
            'total_records' => $employees->total(),
        ];

        return [
            'employees' => $employees,
            'stats'     => $stats,
        ];
    }
}
