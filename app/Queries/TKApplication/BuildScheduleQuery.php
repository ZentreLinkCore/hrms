<?php

namespace App\Queries\TKApplication;

use App\Queries\Query;
use App\Models\Shift;
use App\Models\Holiday;
use App\Models\AccountJob;
use App\Handlers\HandleGlobal;
use App\Handlers\Shift\HandleShiftSchedule;
use App\Handlers\Timesheet\HandleTimesheetLogs;
use App\Queries\ChangeShift\HandleChangeShiftQuery;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\Auth;
use DateTime;
use DatePeriod;
use DateInterval;
use Exception;

class BuildScheduleQuery extends Query
{
    // Builds the filing-form preview (per §5 Date-Click Filing Flow / generate_schedule route).
    public static function generate(array $params): array
    {
        $type = $params['type'] ?? null;
        $calendar = self::calendarEvents($params['date'] ?? []);
        $period = HandlePayPeriodQuery::current_payperiod();

        $events = match ($type) {
            'cs' => self::forChangeShift($calendar, $period),
            'aa' => self::forAttendanceAdjustment($calendar, $period),
            'obt' => self::forOfficialBusinessTrip($calendar, $period),
            'ot' => self::forOvertime($calendar, $period, $params),
            'leave' => self::forLeave($calendar, $period, $params),
            default => throw new Exception('Unknown schedule type.'),
        };

        $response = [
            'type' => $type,
            'generated_events' => $events,
        ];

        // Include shift options for change shift applications
        if ($type === 'cs') {
            $response['shifts'] = HandleGlobal::getFilterShift();
        }

        return $response;
    }

    public static function calendarEvents($calendarDates)
    {
        $sched = HandleShiftSchedule::shiftSchedule(Auth::id());

        $startDate = new DateTime($calendarDates['startDate']);
        $endDate = new DateTime($calendarDates['endDate']);
        $endDate->modify('+1 day');
        $dateArray = iterator_to_array(new DatePeriod($startDate, new DateInterval('P1D'), $endDate));

        $holidays = Holiday::getHolidays($calendarDates);

        return array_map(function ($date) use ($sched, $holidays) {
            $formattedDate = $date->format('Y-m-d');
            $dayOfWeek = $date->format('l');
            $holidayType = $holidays[$formattedDate]['type'] ?? null;
            $holidayName = $holidays[$formattedDate]['name'] ?? null;
            $holidayFlag = $holidays[$formattedDate]['flag'] ?? 0;
            $isRestday = $sched[$dayOfWeek]['type'] === 'Restday';
            $bgColor = $holidayFlag == 1 ? '#e63757' : ($isRestday ? '#008080' : '#ea6f4e');
            $className = $holidayFlag == 1 ? 'bg-danger-subtle' : ($isRestday ? 'bg-success-subtle' : 'bg-warning-subtle');

            return [
                'idshift' => $sched[$dayOfWeek]['id'] ?? 0,
                'title' => $holidayType ?? $sched[$dayOfWeek]['type'],
                'start' => $formattedDate,
                'end' => $formattedDate,
                'description' => $holidayName,
                'h_flag' => $holidayFlag,
                'backgroundColor' => $bgColor,
                'className' => $className,
            ];
        }, $dateArray);
    }

    private static function forChangeShift($calendar, $period)
    {
        $cshift = [];
        foreach ($calendar as $cs) {
            $cshift[] = [
                'idpayperiod' => $period['id'],
                'oldshift' => $cs['idshift'],
                'newshift' => null,
                'title' => $cs['title'],
                'start' => $cs['start'],
                'end' => $cs['end'],
            ];
        }

        return $cshift;
    }

    private static function forAttendanceAdjustment($calendar, $period)
    {
        $shiftIds = [];
        $adjustedCalendar = array_map(function ($aa) use (&$shiftIds) {
            $checkApproved = HandleChangeShiftQuery::checkApproved($aa['start'], Auth::id());

            $shiftId = $checkApproved ? $checkApproved['newshiftid'] : $aa['idshift'];
            $shiftIds[] = $shiftId;

            return array_merge($aa, ['computedShiftId' => $shiftId]);
        }, $calendar);

        $shifts = Shift::whereIn('id', $shiftIds)->get()->keyBy('id');

        return array_map(function ($aa) use ($period, $shifts) {
            $shift = $shifts->get($aa['computedShiftId']);

            return [
                'idpayperiod' => $period['id'],
                'idshift' => $shift->id ?? null,
                'title' => $shift->type ?? null,
                'start' => $aa['start'],
                'end' => $aa['end'],
                'break' => $shift->break ?? null,
            ];
        }, $adjustedCalendar);
    }

    private static function forOfficialBusinessTrip($calendar, $period)
    {
        $shiftIds = array_column($calendar, 'idshift');
        $shifts = Shift::whereIn('id', $shiftIds)->get()->keyBy('id');

        return array_map(function ($obt) use ($period, $shifts) {
            $shift = $shifts->get($obt['idshift']);

            return [
                'idpayperiod' => $period['id'],
                'idshift' => $obt['idshift'],
                'title' => $obt['title'],
                'start' => $obt['start'],
                'end' => $obt['end'],
                'stime' => isset($shift->stime) && $shift->stime ? $shift->stime : 0,
                'ftime' => isset($shift->ftime) && $shift->ftime ? $shift->ftime : 0,
                'break' => $shift ? $shift->break : null,
                'breakin' => $shift->breakin ?? 0,
                'breakout' => $shift->breakout ?? 0,
                'reghrs' => $shift->reghrs ?? 0,
            ];
        }, $calendar);
    }

    private static function forOvertime($calendar, $period, $params)
    {
        $shiftIds = array_column($calendar, 'idshift');
        $shifts = Shift::where('id', $shiftIds[0])->first();

        $checkAAFileApprove = HandleAttendanceAdjustmentQuery::checkApproved($params['date'], Auth::id());

        $account = AccountJob::where('idacct', Auth::id())->first();

        if (isset($checkAAFileApprove) && $checkAAFileApprove) {
            $shifts = Shift::where('id', $checkAAFileApprove['idshift'])->first();
            if ($shiftIds[0] != 1) {
                if ($account['joblvlid'] < 8 && $calendar[0]['h_flag'] == 1) {
                    $stime = $shifts['stime'];
                    $etime = $checkAAFileApprove['etime'];
                } else {
                    $stime = $shifts['ftime'];
                    $etime = $checkAAFileApprove['etime'];
                }
            } elseif ($shiftIds[0] == 1) {
                $stime = $checkAAFileApprove['stime'];
                $etime = $checkAAFileApprove['etime'];
            }
        } else {
            $checkTimeLogs = HandleTimesheetLogs::checkTimeLogs($params['date']['startDate'], Auth::id(), 'ot');

            if (empty($checkTimeLogs)) {
                throw new Exception('No attendance records available for this date.');
            }

            if ($shiftIds[0] != 1) {
                if ($account['joblvlid'] < 8 && $calendar[0]['h_flag'] == 1) {
                    $stime = $checkTimeLogs['timelogs']['stime'];
                    $etime = $checkTimeLogs['timelogs']['timeout'];
                } else {
                    $stime = $checkTimeLogs['timelogs']['ftime'];
                    $etime = $checkTimeLogs['timelogs']['timeout'];
                }
            } elseif ($shiftIds[0] == 1) {
                $stime = $checkTimeLogs['timelogs']['timein'];
                $etime = $checkTimeLogs['timelogs']['timeout'];
            }
        }

        return [
            'idpayperiod' => $period['id'],
            'idshift' => $shiftIds[0],
            'title' => $calendar[0]['title'],
            'dfrom' => $params['date']['startDate'],
            'dto' => $params['date']['endDate'],
            'stime' => $stime,
            'etime' => $etime,
            'reghrs' => $shifts['reghrs'],
            'eto_stat' => $account['joblvlid'] < 8 ? 1 : 0,
        ];
    }

    private static function forLeave($calendar, $period, $params)
    {
        $shiftIds = [];
        $adjustedCalendar = array_map(function ($aa) use (&$shiftIds) {
            $checkApproved = HandleChangeShiftQuery::checkApproved($aa['start'], Auth::id());

            $shiftId = $checkApproved ? $checkApproved['newshiftid'] : $aa['idshift'];
            $shiftIds[] = $shiftId;

            return array_merge($aa, ['computedShiftId' => $shiftId]);
        }, $calendar);

        $shifts = Shift::whereIn('id', $shiftIds)->get()->keyBy('id');

        return array_map(function ($aa) use ($period, $shifts) {
            $shift = $shifts->get($aa['computedShiftId']);

            if ($shift['reghrs'] == 10) {
                $days = $shift['reghrs'] / 10;
            } elseif ($shift['reghrs'] == 9) {
                $days = $shift['reghrs'] / 9;
            } elseif ($shift['reghrs'] == 8) {
                $days = $shift['reghrs'] / 8;
            }

            return [
                'idpayperiod' => $period['id'],
                'idshift' => $shift ? $shift->id : null,
                'title' => $shift ? $shift->type : null,
                'start' => $aa['start'],
                'end' => $aa['end'],
                'break' => $shift ? $shift->break : null,
                'breakin' => $shift['breakin'] ?? 0,
                'breakout' => $shift['breakout'] ?? 0,
                'stime' => $shift['stime'],
                'etime' => $shift['ftime'],
                'reghrs' => $shift['reghrs'] ?? 0,
                'days' => $days ?? 0,
            ];
        }, $adjustedCalendar);
    }
}
