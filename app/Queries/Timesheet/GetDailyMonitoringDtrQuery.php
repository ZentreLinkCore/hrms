<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\Timesheet;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;

class GetDailyMonitoringDtrQuery extends Query
{
    public static function execute($params = [])
    {
        $empid = $params['empid'] ?? '';
        $cutoff_period = \App\Queries\PayPeriod\HandlePayPeriodQuery::handlePeriod($params);

        $startDate = $params['from'] ?? ($params['startDate'] ?? ($cutoff_period['period_start'] ?? date('Y-m-01')));
        $endDate = $params['to'] ?? ($params['endDate'] ?? ($cutoff_period['period_end'] ?? date('Y-m-t')));

        $emp = AccountDetailVW::where('empid', $empid)->first();
        if (!$emp) {
            return [
                'data' => [],
                'summary' => [
                    'presentDays' => 0,
                    'totalHours' => 0,
                    'totalOt' => 0,
                    'totalLate' => 0,
                    'totalUt' => 0,
                ],
            ];
        }

        $timesheets = Timesheet::where('idacct', $emp->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc')
            ->get();

        $logs = [];
        $totalHrs = 0;
        $totalOt = 0;
        $totalLate = 0;
        $totalUt = 0;
        $totalDaysPresent = 0;

        foreach ($timesheets as $ts) {
            $dateStr = $ts->date instanceof \DateTimeInterface ? $ts->date->format('Y-m-d') : (string)$ts->date;
            $dayStr = $ts->date instanceof \DateTimeInterface ? $ts->date->format('D') : date('D', strtotime($ts->date));

            $hasIn = !empty($ts->timein) && $ts->timein !== '--:--';
            $hasOut = !empty($ts->timeout) && $ts->timeout !== '--:--';
            $isLate = (float)$ts->late > 0;
            $isUt = (float)$ts->ut > 0;
            $isOt = (float)$ts->excess > 0;

            if ($hasIn) {
                $totalDaysPresent++;
                $totalHrs += (float)$ts->reghrs;
                $totalOt += (float)$ts->excess;
                $totalLate += (float)$ts->late * 60;
                $totalUt += (float)$ts->ut * 60;
            }

            // Status string
            if ($hasIn && $hasOut) {
                $status = $isLate ? 'Late' : 'On Time';
            } elseif ($hasIn && !$hasOut) {
                $status = 'Under Review';
            } elseif ((float)$ts->absent > 0) {
                $status = 'Absent';
            } else {
                $status = 'Rest Day';
            }

            // Auto-detect approved adjustment via HandleAttendanceAdjustmentQuery::checkApproved
            $approvedAdj = HandleAttendanceAdjustmentQuery::checkApproved($dateStr, $emp->id);
            $hasAdjustment = !empty($approvedAdj);

            $logs[] = [
                'date' => $dateStr,
                'day' => $dayStr,
                'shift' => '08:30 AM - 05:30 PM',
                'clock_in' => $hasIn ? $ts->timein : '--:--',
                'clock_out' => $hasOut ? $ts->timeout : '--:--',
                'worked_hrs' => (float)$ts->reghrs,
                'ot_hrs' => (float)$ts->excess,
                'late_min' => (int)round((float)$ts->late * 60),
                'ut_min' => (int)round((float)$ts->ut * 60),
                'status' => $status,
                'device' => 'Biometrics',
                'has_adjustment' => $hasAdjustment,
                'remarks' => $hasAdjustment ? 'Adjustment Auto-Merged' : null,
            ];
        }

        return [
            'period' => [
                'id' => $cutoff_period['id'] ?? null,
                'period_start' => $startDate,
                'period_end' => $endDate,
                'label' => $cutoff_period['label'] ?? '',
            ],
            'data' => $logs,
            'summary' => [
                'presentDays' => $totalDaysPresent,
                'totalHours' => round($totalHrs, 1),
                'totalOt' => round($totalOt, 1),
                'totalLate' => (int)round($totalLate),
                'totalUt' => (int)round($totalUt),
            ],
        ];
    }
}
