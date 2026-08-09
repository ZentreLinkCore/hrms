<?php

namespace App\Queries\TKApplication;

use App\Queries\Query;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Handlers\Timesheet\HandleTimesheetLogs;
use Illuminate\Support\Facades\Auth;

class CheckExistingApplicationLogsQuery extends Query
{
    // Pre-filing check: can an OT/AA request be filed for this date, given approved AA or timesheet state.
    public static function forDate(array $params): array
    {
        $type = $params['type'] ?? null;
        $checkAAFileApprove = HandleAttendanceAdjustmentQuery::checkApproved($params['date'] ?? null, Auth::id());
        $checkTimelogs = HandleTimesheetLogs::checkTimeLogs($params['date']['startDate'] ?? null, Auth::id(), $type);

        if (isset($checkAAFileApprove) && $checkAAFileApprove) {
            if ($type == 'ot') {
                return ['status' => false];
            }

            if ($type == 'aa') {
                return [
                    'status' => true,
                    'message' => 'Attendance adjustment already filed for this date.',
                ];
            }
        } elseif (isset($checkTimelogs['logs']) && $checkTimelogs['logs']) {
            if ($type == 'ot') {
                if (isset($checkTimelogs['logs']['timelogs']) && $checkTimelogs['logs']['timelogs']) {
                    return [
                        'status' => true,
                        'message' => 'Attendance records are incomplete for this date.',
                    ];
                } elseif (isset($checkTimelogs['logs']['plahrs']) && $checkTimelogs['logs']['plahrs']) {
                    return [
                        'status' => true,
                        'message' => 'Calculated overtime hours are zero.',
                    ];
                }

                return ['status' => false];
            }

            if ($type == 'aa') {
                return [
                    'status' => $checkTimelogs['logs']['timelogs'],
                    'message' => 'Time logs are already complete for this date.',
                ];
            }
        } else {
            if ($type == 'ot') {
                return [
                    'status' => true,
                    'message' => 'No attendance records found for this date.',
                ];
            }

            if ($type == 'aa') {
                return ['status' => false];
            }
        }

        return ['status' => false];
    }
}
