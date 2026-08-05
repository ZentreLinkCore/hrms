<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\Timesheet;
use Illuminate\Support\Facades\DB;

class GetDailyAttendanceBoardQuery extends Query
{
    public static function execute($params = [])
    {
        $targetDate = $params['date'] ?? date('Y-m-d');

        // Fallback to max date if no logs exist for today
        $hasLogsToday = Timesheet::where('date', $targetDate)->exists();
        if (!$hasLogsToday) {
            $maxDate = Timesheet::max('date');
            if ($maxDate) {
                $targetDate = is_string($maxDate) ? $maxDate : $maxDate->format('Y-m-d');
            }
        }

        // Fetch active employees with shift and timesheet info
        $query = AccountDetailVW::where('vw_accounts_details.status', 1)
            ->leftJoin('shift', 'vw_accounts_details.wshift_id', '=', 'shift.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.profile',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'shift.type as shift_type',
                'shift.stime as shift_stime',
                'shift.ftime as shift_ftime'
            );

        // Apply Search Filter
        if (!empty($params['search'])) {
            $search = strtolower($params['search']);
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%");
            });
        }

        // Apply Department Filter
        if (!empty($params['department']) && $params['department'] !== 'All') {
            $query->where('vw_accounts_details.unit', $params['department']);
        }

        $employees = $query->get();

        // Fetch timesheets for target date
        $timesheets = Timesheet::where('date', $targetDate)
            ->get()
            ->keyBy('idacct');

        // Fetch leave records for target date
        $onLeaveAcctIds = DB::table('app_leave')
            ->where('date', $targetDate)
            ->where('status', 1)
            ->pluck('idacct')
            ->toArray();

        $data = [];

        foreach ($employees as $emp) {
            $ts = $timesheets->get($emp->id);
            $isOnLeave = in_array($emp->id, $onLeaveAcctIds);

            $hasTimeIn = $ts && !empty($ts->timein) && $ts->timein !== '--:--';
            $hasTimeOut = $ts && !empty($ts->timeout) && $ts->timeout !== '--:--';
            $isLate = $ts && (float)$ts->late > 0;

            // Determine status
            if ($isOnLeave) {
                $status = 'Leave';
            } elseif ($hasTimeIn && $hasTimeOut) {
                $status = $isLate ? 'Late' : 'Present';
            } elseif ($hasTimeIn && !$hasTimeOut) {
                $status = 'Under Review';
            } elseif ($ts && (float)$ts->absent > 0) {
                $status = 'Absent';
            } else {
                $status = 'Absent';
            }

            // Apply Status Filter if specified
            if (!empty($params['status']) && $params['status'] !== 'All') {
                if ($params['status'] === 'Present') {
                    if (!in_array($status, ['Present', 'Late', 'Under Review'])) {
                        continue;
                    }
                } elseif ($status !== $params['status']) {
                    continue;
                }
            }

            $shiftStr = $emp->shift_type ? $emp->shift_type : '08:30 AM - 05:30 PM';
            $warning = ($hasTimeIn && !$hasTimeOut) ? 'Missing Clock-Out' : null;

            $data[] = [
                'empid' => $emp->empid,
                'fullname' => $emp->fullname,
                'unit' => $emp->unit ?? 'Operations',
                'position' => $emp->position ?? 'Staff',
                'profile' => $emp->profile,
                'shift' => $shiftStr,
                'timein' => $hasTimeIn ? $ts->timein : '--:--',
                'timeout' => $hasTimeOut ? $ts->timeout : '--:--',
                'clock_in' => $hasTimeIn ? $ts->timein : '--:--',
                'clock_out' => $hasTimeOut ? $ts->timeout : '--:--',
                'status' => $status,
                'device' => 'Biometrics',
                'ip' => '192.168.1.100',
                'warning' => $warning,
            ];
        }

        return [
            'data' => $data,
            'total' => count($data),
        ];
    }
}
