<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use Illuminate\Support\Facades\DB;

class GetApplicationDetailQuery extends Query
{
    public static function execute($type, $id)
    {
        $tableMap = [
            'leaves'                 => 'app_leave',
            'logsheet'               => 'app_adjustment',
            'obt'                    => 'app_obt',
            'official_business_trip' => 'app_obt',
            'overtime'               => 'app_overtime',
            'change-shift'           => 'app_shift',
            'change_shift'           => 'app_shift',
            'changeshift'            => 'app_shift',
        ];

        // If type is cancelled, find which table it belongs to or query directly
        $table = $tableMap[$type] ?? null;

        if (!$table && ($type === 'cancelled' || $type === 'cancelled_applications')) {
            // Find from any of the 5 tables
            foreach (['app_leave', 'app_adjustment', 'app_obt', 'app_overtime', 'app_shift'] as $t) {
                $checkRow = DB::table("{$t} AS a")->where('a.id', $id)->first();
                if ($checkRow) {
                    $table = $t;
                    break;
                }
            }
            if (!$table) {
                $table = 'app_leave';
            }
        }

        if (!$table) {
            $table = 'app_leave';
        }

        $query = DB::table("{$table} AS a")
            ->leftJoin('vw_accounts_details AS wad', 'a.idacct', '=', 'wad.id')
            ->leftJoin('vw_accounts_details AS cwad', 'a.cancelby', '=', 'cwad.id')
            ->leftJoin('payroll_period AS pp', 'a.idpayperiod', '=', 'pp.id');

        if ($table === 'app_shift') {
            $query->leftJoin('shift AS old_s', 'a.oldshiftid', '=', 'old_s.id')
                  ->leftJoin('shift AS new_s', 'a.newshiftid', '=', 'new_s.id')
                  ->select([
                      'a.*',
                      'wad.empid',
                      'wad.fullname',
                      'wad.unit',
                      'wad.position',
                      'cwad.fullname AS canceller_name',
                      'pp.period AS payperiod_name',
                      'old_s.type AS old_shift_name',
                      'old_s.code AS old_shift_code',
                      'old_s.stime AS old_shift_stime',
                      'old_s.ftime AS old_shift_ftime',
                      'new_s.type AS new_shift_name',
                      'new_s.code AS new_shift_code',
                      'new_s.stime AS new_shift_stime',
                      'new_s.ftime AS new_shift_ftime',
                  ]);
        } elseif ($table === 'app_leave') {
            $query->leftJoin('leaves AS l', 'a.idleave', '=', 'l.id')
                  ->select([
                      'a.*',
                      'wad.empid',
                      'wad.fullname',
                      'wad.unit',
                      'wad.position',
                      'cwad.fullname AS canceller_name',
                      'pp.period AS payperiod_name',
                      'l.type AS leave_name',
                      'l.alias AS leave_alias',
                      'l.color AS leave_color',
                  ]);
        } else {
            // app_adjustment, app_overtime, app_obt
            $query->leftJoin('shift AS s', 'a.idshift', '=', 's.id')
                  ->select([
                      'a.*',
                      'wad.empid',
                      'wad.fullname',
                      'wad.unit',
                      'wad.position',
                      'cwad.fullname AS canceller_name',
                      'pp.period AS payperiod_name',
                      's.type AS shift_name',
                      's.code AS shift_code',
                      's.stime AS shift_stime',
                      's.ftime AS shift_ftime',
                  ]);
        }

        $row = $query->where('a.id', $id)->first();

        if (!$row) {
            return null;
        }

        if ($table === 'app_shift') {
            if (!empty($row->old_shift_stime) && !empty($row->old_shift_ftime)) {
                $row->old_shift_time = date('h:i A', strtotime($row->old_shift_stime)) . ' - ' . date('h:i A', strtotime($row->old_shift_ftime));
            }
            if (!empty($row->new_shift_stime) && !empty($row->new_shift_ftime)) {
                $row->new_shift_time = date('h:i A', strtotime($row->new_shift_stime)) . ' - ' . date('h:i A', strtotime($row->new_shift_ftime));
            }
        }

        // Resolve approvers JSON chain with single whereIn DB lookup
        $approversChain = [];
        if (!empty($row->approvers)) {
            $rawApprovers = is_string($row->approvers) ? json_decode($row->approvers, true) : $row->approvers;
            if (is_array($rawApprovers)) {
                $approverIds = array_filter(array_column($rawApprovers, 'approver'));
                $approverNames = [];
                if (!empty($approverIds)) {
                    $approverNames = DB::table('vw_accounts_details')
                        ->whereIn('id', $approverIds)
                        ->pluck('fullname', 'id')
                        ->toArray();
                }

                foreach ($rawApprovers as $step) {
                    $approverId = $step['approver'] ?? null;
                    $approversChain[] = [
                        'id'            => $step['id'] ?? null,
                        'order'         => $step['order'] ?? 1,
                        'approver'      => $approverId,
                        'approver_name' => $approverNames[$approverId] ?? ($approverId ? "Approver #{$approverId}" : 'Supervisor'),
                        'status'        => (int)($step['status'] ?? 0),
                        'date_approve'  => !empty($step['date_approve']) ? date('Y-m-d H:i', strtotime($step['date_approve'])) : null,
                        'remarks'       => $step['remarks'] ?? null,
                    ];
                }
            }
        }

        $rowArray = (array)$row;
        $rowArray['approvers'] = $approversChain;
        $rowArray['status_label'] = !empty($row->cancel_at) ? 'Cancelled' : ($row->status == 1 ? 'Approved' : ($row->status == 2 ? 'Disapproved' : 'Pending'));

        return $rowArray;
    }
}
