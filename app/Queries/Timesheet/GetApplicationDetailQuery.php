<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use Illuminate\Support\Facades\DB;

class GetApplicationDetailQuery extends Query
{
    public static function execute($type, $id)
    {
        $tableMap = [
            'leaves'       => 'app_leave',
            'logsheet'     => 'app_adjustment',
            'obt'          => 'app_obt',
            'overtime'     => 'app_overtime',
            'change-shift' => 'app_shift',
        ];

        // If type is cancelled, find which table it belongs to or query directly
        $table = $tableMap[$type] ?? null;

        if (!$table && $type === 'cancelled') {
            // Find from any of the 5 tables
            foreach ($tableMap as $t) {
                $row = DB::table("{$t} AS a")->where('a.id', $id)->first();
                if ($row) {
                    $table = $t;
                    break;
                }
            }
            if (!$table) {
                $table = 'app_leave';
            }
        }

        $row = DB::table("{$table} AS a")
            ->leftJoin('vw_accounts_details AS wad', 'a.idacct', '=', 'wad.id')
            ->leftJoin('vw_accounts_details AS cwad', 'a.cancelby', '=', 'cwad.id')
            ->leftJoin('payroll_period AS pp', 'a.idpayperiod', '=', 'pp.id')
            ->leftJoin('shift AS s', 'a.idshift', '=', 's.id')
            ->where('a.id', $id)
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
            ])
            ->first();

        if (!$row) {
            return null;
        }

        // Leave type join if leaves
        if ($table === 'app_leave' && !empty($row->idleave)) {
            $leave = DB::table('leaves')->where('id', $row->idleave)->first();
            if ($leave) {
                $row->leave_name = $leave->type ?? 'Leave';
                $row->leave_alias = $leave->alias ?? 'LV';
                $row->leave_color = $leave->color ?? '#3B82F6';
            }
        }

        // Old shift and new shift join if change shift
        if ($table === 'app_shift') {
            if (!empty($row->oldshiftid)) {
                $oldShift = DB::table('shift')->where('id', $row->oldshiftid)->first();
                if ($oldShift) {
                    $row->old_shift_name = $oldShift->type;
                    $row->old_shift_code = $oldShift->code;
                    $row->old_shift_time = ($oldShift->stime && $oldShift->ftime) ? (date('h:i A', strtotime($oldShift->stime)) . ' - ' . date('h:i A', strtotime($oldShift->ftime))) : '—';
                }
            }
            if (!empty($row->newshiftid)) {
                $newShift = DB::table('shift')->where('id', $row->newshiftid)->first();
                if ($newShift) {
                    $row->new_shift_name = $newShift->type;
                    $row->new_shift_code = $newShift->code;
                    $row->new_shift_time = ($newShift->stime && $newShift->ftime) ? (date('h:i A', strtotime($newShift->stime)) . ' - ' . date('h:i A', strtotime($newShift->ftime))) : '—';
                }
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
