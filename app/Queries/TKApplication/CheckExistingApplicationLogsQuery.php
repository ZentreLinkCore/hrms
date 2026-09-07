<?php

namespace App\Queries\TKApplication;

use App\Queries\Query;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Handlers\Timesheet\HandleTimesheetLogs;
use App\Actions\Overtime\CalculateOvertimePlanHoursAction;
use Illuminate\Support\Facades\Auth;
use DateTime;
use Exception;

class CheckExistingApplicationLogsQuery extends Query
{
    // Pre-filing check: can an OT/AA request be filed for this date, given approved AA or timesheet state.
    public static function forDate(array $params): array
    {
        $type = $params['type'] ?? null;
        $idacct = $params['idacct'] ?? Auth::id();
        $dateVal = is_array($params['date'] ?? null) ? ($params['date']['startDate'] ?? null) : ($params['date'] ?? null);

        if ($type === 'ot') {
            try {
                if (empty($dateVal)) {
                    return [
                        'status' => true,
                        'message' => 'Please select a valid date for overtime filing.',
                    ];
                }

                $startDate = is_array($params['date'] ?? null) ? ($params['date']['startDate'] ?? $dateVal) : $dateVal;
                $endDate = is_array($params['date'] ?? null) ? ($params['date']['endDate'] ?? $startDate) : $startDate;

                $startD = new DateTime($startDate);
                $endD = new DateTime($endDate);
                if ($startD > $endD) {
                    return [
                        'status' => true,
                        'message' => 'Invalid date range: Start date cannot be after end date.',
                    ];
                }

                $diffDays = (int) $startD->diff($endD)->format('%a');
                if ($diffDays > 0) {
                    return [
                        'status' => true,
                        'message' => 'Overtime application is single date only.',
                    ];
                }

                $curr = clone $startD;
                $totalPlanHrs = 0;
                while ($curr <= $endD) {
                    $dStr = $curr->format('Y-m-d');
                    $planHrs = CalculateOvertimePlanHoursAction::execute([
                        'dfrom' => $dStr,
                        'idshift' => $params['idshift'] ?? null,
                        'idacct' => $idacct,
                    ]);

                    if ($planHrs < 1) {
                        return [
                            'status' => true,
                            'message' => "Overtime must be at least 1 hour beyond regular shift. Calculated overtime for {$dStr} is only {$planHrs} hr(s).",
                        ];
                    }
                    $totalPlanHrs += $planHrs;
                    $curr->modify('+1 day');
                }

                return [
                    'status' => false,
                    'planhrs' => $totalPlanHrs,
                ];
            } catch (Exception $e) {
                return [
                    'status' => true,
                    'message' => $e->getMessage(),
                ];
            }
        }

        $checkAAFileApprove = HandleAttendanceAdjustmentQuery::checkApproved($dateVal, $idacct);
        $checkTimelogs = HandleTimesheetLogs::checkTimeLogs($dateVal, $idacct, $type);

        if (isset($checkAAFileApprove) && $checkAAFileApprove) {
            if ($type == 'aa') {
                return [
                    'status' => true,
                    'message' => 'Attendance adjustment already filed for this date.',
                ];
            }
        } elseif (isset($checkTimelogs['logs']) && $checkTimelogs['logs']) {
            if ($type == 'aa') {
                return [
                    'status' => $checkTimelogs['logs']['timelogs'],
                    'message' => 'Time logs are already complete for this date.',
                ];
            }
        } else {
            if ($type == 'aa') {
                return ['status' => false];
            }
        }

        return ['status' => false];
    }
}

