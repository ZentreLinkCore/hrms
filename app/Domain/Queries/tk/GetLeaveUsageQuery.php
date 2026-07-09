<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\AppLeave;

class GetLeaveUsageQuery extends Query
{
    public static function execute($params = [])
    {
        $search = $params['search'] ?? null;
        $leaveType = $params['leaveType'] ?? null;
        $status = $params['status'] ?? null;

        $query = AppLeave::from('app_leave AS al')
            ->leftJoin('vw_accounts_details AS wad', 'al.idacct', '=', 'wad.id')
            ->leftJoin('leaves AS l', 'al.idleave', '=', 'l.id')
            ->select(
                'al.id',
                'al.docnumber',
                'al.date',
                'al.days',
                'al.remarks',
                'al.created_at',
                'al.status as db_status',
                'wad.empid',
                'wad.fullname',
                'wad.unit',
                'l.alias as leave_type'
            );

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('al.docnumber', 'like', "%{$search}%")
                  ->orWhere('wad.empid', 'like', "%{$search}%")
                  ->orWhere('wad.fullname', 'like', "%{$search}%");
            });
        }

        if ($leaveType && $leaveType !== 'All') {
            $query->where('l.alias', $leaveType);
        }

        if ($status && $status !== 'All') {
            $statusMap = [
                'Pending' => 0,
                'Approved' => 1,
                'Rejected' => 2,
            ];
            if (isset($statusMap[$status])) {
                $query->where('al.status', $statusMap[$status]);
            }
        }

        $logs = $query->orderBy('al.date', 'desc')->get();

        return $logs->map(function ($log) {
            $statusStr = 'Pending';
            if ($log->db_status == 1) {
                $statusStr = 'Approved';
            } elseif ($log->db_status == 2) {
                $statusStr = 'Rejected';
            }

            return [
                'id' => $log->id,
                'docnumber' => $log->docnumber ?? 'N/A',
                'empid' => $log->empid ?? '',
                'fullname' => $log->fullname ?? 'Unknown',
                'unit' => $log->unit ?? '',
                'type' => $log->leave_type ?? 'Other',
                'start_date' => $log->date,
                'end_date' => $log->date,
                'days' => (float)($log->days ?? 1.0),
                'status' => $statusStr,
                'remarks' => $log->remarks ?? '',
                'date_filed' => $log->created_at ? $log->created_at->format('Y-m-d') : $log->date
            ];
        })->toArray();
    }
}
