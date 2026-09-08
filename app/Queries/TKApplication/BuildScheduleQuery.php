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
use App\Actions\Shift\ResolveShiftForDateAction;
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
        $shiftsCache = Shift::all()->keyBy('id');

        return array_map(function ($date) use ($sched, $holidays, $userId, $shiftsCache) {
            $formattedDate = $date->format('Y-m-d');
            $dayOfWeek = $date->format('l');
            $holidayType = $holidays[$formattedDate]['type'] ?? null;
            $holidayName = $holidays[$formattedDate]['name'] ?? null;
            $holidayFlag = $holidays[$formattedDate]['flag'] ?? 0;

            // Resolve actual effective shift for this date (ChangeShift > RosterDraft > Timesheet > Weekly Template)
            $effectiveShiftId = ResolveShiftForDateAction::execute($userId, $formattedDate);
            $effectiveShift = $shiftsCache->get($effectiveShiftId);

            $shiftTitle = $effectiveShift ? $effectiveShift->type : ($sched[$dayOfWeek]['type'] ?? 'Day Shift');
            if ($effectiveShift && $effectiveShift->id == 1) {
                $shiftTitle = 'Rest Day';
            }

            $isRestday = $effectiveShift ? ($effectiveShift->id == 1 || stripos($effectiveShift->type, 'rest') !== false) : (($sched[$dayOfWeek]['type'] ?? '') === 'Restday');
            $bgColor = $holidayFlag == 1 ? '#e63757' : ($isRestday ? '#008080' : '#ea6f4e');
            $className = $holidayFlag == 1 ? 'bg-danger-subtle' : ($isRestday ? 'bg-success-subtle' : 'bg-warning-subtle');

            return [
                'idshift' => $effectiveShiftId,
                'title' => $holidayType ?? $shiftTitle,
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
        $dateVal = is_array($params['date'] ?? null) ? ($params['date']['startDate'] ?? null) : ($params['date'] ?? null);

        // Effective shift for the target date (mirrors Duty Roster: ChangeShift > RosterDraft > Timesheet > Template)
        $effectiveShiftId = ResolveShiftForDateAction::execute($userId, $dateVal ?: ($calendar[0]['start'] ?? date('Y-m-d')));
        $shifts = Shift::where('id', $effectiveShiftId)->first();
        $shiftIds = [$effectiveShiftId];
        $shiftTitle = $shifts ? $shifts->type : ($calendar[0]['title'] ?? 'Overtime');
        if ($shifts && $shifts->id == 1) {
            $shiftTitle = 'Rest Day';
        }

        $checkAAFileApprove = HandleAttendanceAdjustmentQuery::checkApproved($dateVal, $userId);

        $account = AccountJob::where('idacct', $userId)->first();

        if (isset($checkAAFileApprove) && $checkAAFileApprove) {
            $shifts = Shift::where('id', $checkAAFileApprove['idshift'])->first();
            if ($shiftIds[0] != 1) {
                if (($account['joblvlid'] ?? 1) < 8 && ($calendar[0]['h_flag'] ?? 0) == 1) {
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
                    if (($account['joblvlid'] ?? 1) < 8 && ($calendar[0]['h_flag'] ?? 0) == 1) {
                        $stime = $checkTimeLogs['timelogs']['stime'] ?? $shifts['stime'] ?? '00:00:00';
                        $etime = $checkTimeLogs['timelogs']['timeout'] ?? '00:00:00';
                    } else {
                        // Regular overtime starts at the end of the shift: use effective shift's ftime
                        $stime = $shifts['ftime'] ?? $checkTimeLogs['timelogs']['ftime'] ?? '00:00:00';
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

        $dateIn = $checkTimeLogs['timelogs']['date_in'] ?? $checkTimeLogs['timelogs']['date'] ?? $checkAAFileApprove['date'] ?? $dfrom;
        $dateOut = $checkTimeLogs['timelogs']['date_out'] ?? null;
        $actualTimeIn = $checkTimeLogs['timelogs']['timein'] ?? $checkAAFileApprove['timein'] ?? null;

        $toMinutes = function($t) {
            if (empty($t)) return null;
            if (preg_match('/(\d{1,2}):(\d{2})(?::(\d{2}))?\s*(AM|PM)?/i', (string)$t, $m)) {
                $h = (int)$m[1];
                $min = (int)$m[2];
                $ampm = strtoupper($m[4] ?? '');
                if ($ampm === 'PM' && $h !== 12) $h += 12;
                if ($ampm === 'AM' && $h === 12) $h = 0;
                return $h * 60 + $min;
            }
            return null;
        };

        $sMin = $toMinutes($stime);
        $eMin = $toMinutes($etime);
        $inMin = $toMinutes($actualTimeIn);
        $shiftStartMin = $toMinutes($shifts['stime'] ?? null);
        $shiftEndMin = $toMinutes($shifts['ftime'] ?? null);

        $otStartDate = $dateIn;
        // Overnight shift: shift started in evening and ended next morning (e.g. 10:00 PM - 06:00 AM)
        if ($shiftStartMin !== null && $shiftEndMin !== null && $shiftEndMin <= $shiftStartMin) {
            if ($sMin !== null && $sMin <= $shiftStartMin) {
                $otStartDate = date('Y-m-d', strtotime($dateIn . ' +1 day'));
            }
        } elseif ($inMin !== null && $sMin !== null && $sMin <= $inMin && ($shiftStartMin === null || $shiftStartMin > $sMin)) {
            $otStartDate = date('Y-m-d', strtotime($dateIn . ' +1 day'));
        }

        $otEndDate = !empty($dateOut) ? date('Y-m-d', strtotime($dateOut)) : $otStartDate;
        if (strtotime($otEndDate) < strtotime($otStartDate)) {
            $otEndDate = $otStartDate;
        }
        if ($eMin !== null && $sMin !== null && $eMin < $sMin) {
            $otEndDate = date('Y-m-d', strtotime($otStartDate . ' +1 day'));
        } elseif (empty($dateOut) && $otStartDate !== $dateIn) {
            $otEndDate = $otStartDate;
        }

        return [
            'idpayperiod' => $period['id'],
            'idshift' => $shiftIds[0] ?? 1,
            'title' => $shiftTitle,
            'dfrom' => $dfrom,
            'dto' => $dto,
            'stime' => $stime ?? '00:00:00',
            'etime' => $etime ?? '00:00:00',
            'ot_start_date' => $otStartDate,
            'ot_end_date' => $otEndDate,
            'shift_stime' => $shifts['stime'] ?? null,
            'shift_ftime' => $shifts['ftime'] ?? null,
            'timein' => $actualTimeIn,
            'timeout' => $checkTimeLogs['timelogs']['timeout'] ?? $checkAAFileApprove['timeout'] ?? null,
            'date_in' => $dateIn,
            'date_out' => $dateOut,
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
