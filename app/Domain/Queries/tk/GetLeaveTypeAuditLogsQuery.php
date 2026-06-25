<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\LeaveTypeConfigLog;

class GetLeaveTypeAuditLogsQuery extends Query
{
    public static function execute($params = [])
    {
        $logs = LeaveTypeConfigLog::with('leave')->orderBy('created_at', 'desc')->get();

        return $logs->map(function ($log) {
            return [
                'id' => $log->id,
                'leaveTypeId' => $log->idleave,
                'leaveTypeName' => $log->leave ? $log->leave->type : 'Unknown',
                'action' => $log->action,
                'user' => $log->user,
                'timestamp' => $log->created_at->format('Y-m-d H:i:s')
            ];
        });
    }
}
