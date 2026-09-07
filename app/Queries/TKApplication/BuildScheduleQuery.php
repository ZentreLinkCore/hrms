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
use App\Models\AccountDetailVW;
use App\Models\ApproverMatrix;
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
        $rawType = $params['type'] ?? null;
        $type = match ($rawType) {
            'change-shift', 'cs' => 'cs',
            'attendance-adjustment', 'aa' => 'aa',
            'overtime', 'ot' => 'ot',
            'official-business', 'obt' => 'obt',
            'leave' => 'leave',
            default => throw new Exception('Unknown schedule type: ' . $rawType),
        };
        $idacct = $params['idacct'] ?? Auth::id();

        // Ensure approval matrix is configured for this account before generating schedule
        $user = AccountDetailVW::where('id', $idacct)->first();
        if ($user) {
            $approvers = ApproverMatrix::getApprovers($user);
            if (empty($approvers) || empty($approvers->approverList) || (is_countable($approvers->approverList) && count($approvers->approverList) === 0)) {
                $name = $user->fullname ?? $user->name ?? 'this employee';
                throw new Exception("No approval matrix configured for {$name}. Please contact HR to set up the approval matrix before filing.");
            }
        }

        $calendar = self::calendarEvents($params['date'] ?? [], $idacct);
        $period = HandlePayPeriodQuery::current_payperiod();

        $events = match ($type) {
            'cs' => self::forChangeShift($calendar, $period),
            'aa' => self::forAttendanceAdjustment($calendar, $period, $idacct),
            'obt' => self::forOfficialBusinessTrip($calendar, $period),
            'ot' => self::forOvertime($calendar, $period, $params, $idacct),
            'leave' => self::forLeave($calendar, $period, $params, $idacct),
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

    public static function calendarEvents($calendarDates, $idacct = null)
    {
        $userId = $idacct ?: Auth::id();
        $sched = HandleShiftSchedule::shiftSchedule($userId);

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
            $isRestday = ($sched[$dayOfWeek]['type'] ?? '') === 'Restday';
            $bgColor = $holidayFlag == 1 ? '#e63757' : ($isRestday ? '#008080' : '#ea6f4e');
            $className = $holidayFlag == 1 ? 'bg-danger-subtle' : ($isRestday ? 'bg-success-subtle' : 'bg-warning-subtle');

            return [
                'idshift' => $sched[$dayOfWeek]['id'] ?? 0,
                'title' => $holidayType ?? ($sched[$dayOfWeek]['type'] ?? 'Day Shift'),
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
                'h_flag' => $cs['h_flag'] ?? 0,
                'description' => $cs['description'] ?? null,
            ];
        }

        return $cshift;
    }

    private static function forAttendanceAdjustment($calendar, $period, $idacct = null)
    {
        $userId = $idacct ?: Auth::id();
        $shiftIds = [];
        $adjustedCalendar = array_map(function ($aa) use (&$shiftIds, $userId) {
            $checkApproved = HandleChangeShiftQuery::checkApproved($aa['start'], $userId);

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
                'h_flag' => $aa['h_flag'] ?? 0,
                'description' => $aa['description'] ?? null,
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

    private static function forOvertime($calendar, $period, $params, $idacct = null)
    {
        $userId = $idacct ?: Auth::id();
        $shiftIds = array_column($calendar, 'idshift');
        $shifts = Shift::where('id', $shiftIds[0])->first();

        $dateVal = is_array($params['date'] ?? null) ? ($params['date']['startDate'] ?? null) : ($params['date'] ?? null);
        $checkAAFileApprove = HandleAttendanceAdjustmentQuery::checkApproved($dateVal, $userId);

        $account = AccountJob::where('idacct', $userId)->first();

        if (isset($checkAAFileApprove) && $checkAAFileApprove) {
            $shifts = Shift::where('id', $checkAAFileApprove['idshift'])->first();
            if ($shiftIds[0] != 1) {
                if (($account['joblvlid'] ?? 1) < 8 && $calendar[0]['h_flag'] == 1) {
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
            $checkTimeLogs = HandleTimesheetLogs::checkTimeLogs($dateVal, $userId, 'ot');

            if (empty($checkTimeLogs) || empty($checkTimeLogs['timelogs']) || (empty($checkTimeLogs['timelogs']['timein']) && empty($checkTimeLogs['timelogs']['timeout']))) {
                // No attendance logs on record: do not fabricate overtime hours
                $stime = $shifts['ftime'] ?? '00:00:00';
                $etime = $shifts['ftime'] ?? '00:00:00';
            } else {
                if ($shiftIds[0] != 1) {
                    if (($account['joblvlid'] ?? 1) < 8 && $calendar[0]['h_flag'] == 1) {
                        $stime = $checkTimeLogs['timelogs']['stime'] ?? '00:00:00';
                        $etime = $checkTimeLogs['timelogs']['timeout'] ?? '00:00:00';
                    } else {
                        $stime = $checkTimeLogs['timelogs']['ftime'] ?? '00:00:00';
                        $etime = $checkTimeLogs['timelogs']['timeout'] ?? '00:00:00';
                    }
                } elseif ($shiftIds[0] == 1) {
                    $stime = $checkTimeLogs['timelogs']['timein'] ?? '00:00:00';
                    $etime = $checkTimeLogs['timelogs']['timeout'] ?? '00:00:00';
                }
            }
        }

        $dfrom = is_array($params['date'] ?? null) ? ($params['date']['startDate'] ?? $dateVal) : $dateVal;
        $dto = is_array($params['date'] ?? null) ? ($params['date']['endDate'] ?? $dfrom) : $dfrom;

        return [
            'idpayperiod' => $period['id'],
            'idshift' => $shiftIds[0] ?? 1,
            'title' => $calendar[0]['title'] ?? 'Overtime',
            'dfrom' => $dfrom,
            'dto' => $dto,
            'stime' => $stime ?? '00:00:00',
            'etime' => $etime ?? '00:00:00',
            'reghrs' => $shifts['reghrs'] ?? 8,
            'eto_stat' => (($account['joblvlid'] ?? 1) < 8) ? 1 : 0,
        ];
    }

    private static function forLeave($calendar, $period, $params, $idacct = null)
    {
        $userId = $idacct ?: Auth::id();
        $shiftIds = [];
        $adjustedCalendar = array_map(function ($aa) use (&$shiftIds, $userId) {
            $checkApproved = HandleChangeShiftQuery::checkApproved($aa['start'], $userId);

            $shiftId = $checkApproved ? $checkApproved['newshiftid'] : $aa['idshift'];
            $shiftIds[] = $shiftId;

            return array_merge($aa, ['computedShiftId' => $shiftId]);
        }, $calendar);

        $shifts = Shift::whereIn('id', $shiftIds)->get()->keyBy('id');

        return array_map(function ($aa) use ($period, $shifts) {
            $shift = $shifts->get($aa['computedShiftId']);

            $days = 1;
            if ($shift && isset($shift['reghrs'])) {
                if ($shift['reghrs'] == 10) {
                    $days = $shift['reghrs'] / 10;
                } elseif ($shift['reghrs'] == 9) {
                    $days = $shift['reghrs'] / 9;
                } elseif ($shift['reghrs'] == 8) {
                    $days = $shift['reghrs'] / 8;
                }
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
                'stime' => $shift ? $shift['stime'] : '08:00:00',
                'etime' => $shift ? $shift['ftime'] : '17:00:00',
                'origstime' => $shift ? $shift['stime'] : '08:00:00',
                'origftime' => $shift ? $shift['ftime'] : '17:00:00',
                'origreghrs' => $shift['reghrs'] ?? 8,
                'origdays' => $days,
                'reghrs' => $shift['reghrs'] ?? 8,
                'days' => $days,
                'period' => 1,
            ];
        }, $adjustedCalendar);
    }
}
