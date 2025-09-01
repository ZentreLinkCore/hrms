<?php

namespace App\Domain\Services\Timesheet;

use Carbon\Carbon;
use App\Domain\Services\Service;
use Illuminate\Support\Facades\Log;
use App\Domain\Queries\Leave\HandleLeavesQuery;
use App\Domain\Queries\Holiday\HandleHolidayQuery;
use App\Domain\Services\Shift\ShiftScheduleService;
use App\Domain\Queries\Overtime\HandleOvertimeQuery;
use App\Domain\Queries\Timesheet\HandleTimesheetQuery;
use App\Domain\Queries\ChangeShift\HandleChangeShiftQuery;
use App\Domain\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Domain\Queries\OfficialBusinessTrip\HandleOfficialBusinessTripQuery;

class TimesheetService extends Service
{
    public static function timesheet_details($period, $employees){
        $start = Carbon::parse($period['period_start']);
        $end = Carbon::parse($period['period_end']);
        $days = [];

        if (empty($employees) || !isset($employees[0]->id)) {
            return $days;
        }

        $dates = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $dates[] = $date->format('Y-m-d');
        }

        $timelogs = HandleTimesheetQuery::getTimesheetByDate($employees[0]->id, $dates);

        $holidays = HandleHolidayQuery::getHolidays([
            'startDate' => $start->format('Y-m-d'),
            'endDate' => $end->format('Y-m-d')
        ]);
            
        $sched = ShiftScheduleService::shiftSchedule($employees[0]->id);
        $attendanceAdjustments = HandleAttendanceAdjustmentQuery::getAdjustmentByCutoff($employees[0]->id, $period);
        $changeShift = HandleChangeShiftQuery::getShiftByCutoff($employees[0]->id, $period);
        $overtime = HandleOvertimeQuery::getOvertimeByCutoff($employees[0]->id, $period);
        $officialBusinessTrip = HandleOfficialBusinessTripQuery::getOBTByCutoff($employees[0]->id, $period);
        $leaves = HandleLeavesQuery::getLeaveByCutoff($employees[0]->id, $period);

        $attendanceAdjustmentsData = self::handleApplication($attendanceAdjustments);
        $changeShiftData = self::handleApplication($changeShift);
        $overtimeData = self::handleApplication($overtime);
        $officialBusinessTripData = self::handleApplication($officialBusinessTrip);
        $leaveData = self::handleApplication($leaves);

        foreach ($dates as $date) {
            $timelog = $timelogs->get($date);
            $datein = $timelog->date_in ?? null;
            $dateout = $timelog->date_out ?? null;
            $timein = $timelog->timein ?? null;
            $timeout = $timelog->timeout ?? null;
            $date = Carbon::parse($date);
            $formattedDate = $date->format('Y-m-d');
            $dayOfWeek = $date->format('l');
            $schedule = $sched[$dayOfWeek] ?? [];
            $isHoliday = $holidays[$formattedDate]['flag'] ?? 0;
            $dateNow = Carbon::now()->format('Y-m-d');
            $nowDateTime = Carbon::parse($dateNow . ' '. $schedule['stime']);
            $stime = Carbon::parse($formattedDate . ' '. $schedule['stime']);
            $ftime = Carbon::parse($formattedDate . ' '. $schedule['ftime']);
            
            if(!empty($changeShiftData[$formattedDate]) && $changeShiftData[$formattedDate]['status'] === 1){
                $stime = Carbon::parse($formattedDate . ' '. $changeShiftData[$formattedDate]['new_stime']);
                $ftime = Carbon::parse($formattedDate . ' '. $changeShiftData[$formattedDate]['new_ftime']);
            }
            
            if($ftime->format('H:i:s') >= '00:00:00' && $ftime->lt($stime)) {
                $ftime->addDay(); // Adjust for next day if shift ends after midnight
            }
            
            $planhrs = '-';
            if (!empty($overtimeData[$formattedDate]) && $overtimeData[$formattedDate]['status'] === 1) {
                $otStime = Carbon::parse($formattedDate . ' ' . $overtimeData[$formattedDate]['stime']);
                $otEtime = Carbon::parse($formattedDate . ' ' . $overtimeData[$formattedDate]['etime']);
                if($otEtime->format('H:i:s') >= '00:00:00' && $otEtime->lt($otStime)) {
                    $otEtime->addDay();
                }
                
                $planhrs = self::calculateHrs($otStime, $otEtime);
            }

            // Default values
            $reghrs = $schedule['reghrs'] ?? '-';
            $acthrs  = $excess = $late = $ut = $npHours = '-';

            // Determine status
            list($status, $absent) = self::getDayStatus(
                $isHoliday,
                $schedule,
                $datein,
                $dateout,
                $nowDateTime,
                $ftime
            );
            
            if(isset($stime) && isset($ftime)) {
                $whrs = self::calculateHrs($stime, $ftime);
            }

            if(!empty($datein)){
                $beforeNextDay = Carbon::parse($datein . ' ' . $timein);
                $afterNextDay = Carbon::parse($formattedDate . ' ' . '23:59:59');
                if($beforeNextDay->gt($afterNextDay)) {
                    $ftimein = Carbon::parse($datein)->format('D, M j') . ' ' . Carbon::parse($timein)->format('h:i A');
                } else {
                    $ftimein = Carbon::parse($timein)->format('h:i A');
                }
            }

            if (
                (!empty($officialBusinessTripData[$formattedDate]['status']) && $officialBusinessTripData[$formattedDate]['status'] === 1) ||
                (!empty($attendanceAdjustmentsData[$formattedDate]['status']) && $attendanceAdjustmentsData[$formattedDate]['status'] === 1)
            ) {
                $status = 'W';

                foreach (['attendanceAdjustmentsData', 'officialBusinessTripData'] as $src) {
                    if (!empty(${$src}[$formattedDate])) {
                        $row = ${$src}[$formattedDate];

                        $datein  = $row['date'];
                        $dateout = $row['date'];
                        $timein  = $row['stime'];
                        $timeout = $row['etime'];

                        if (!empty($timeout) && !empty($timein)) {
                            $stimeCheck = Carbon::parse("$datein $timein");
                            $etimeCheck = Carbon::parse("$datein $timeout");

                            if ($etimeCheck->format('H:i:s') > '00:00:00' && $etimeCheck->lt($stimeCheck)) {
                                $dateout = Carbon::parse($dateout)->addDay()->format('Y-m-d');
                            }
                        }
                    }
                }
            }

            // Calculate actual hours worked
            if (!empty($schedule['stime']) && !empty($schedule['ftime']) && !empty($timein) && !empty($timeout)) {
                // night premium calculation
                $datetimein  = Carbon::parse($datein . ' ' . $timein);
                $datetimeout = Carbon::parse($dateout . ' ' . $timeout);
                $npstime = Carbon::parse($datein . ' ' . '22:00:00');
                // add 1 day if date_out > date_in
                if (Carbon::parse($dateout)->gt(Carbon::parse($datein))) {
                    $npftime = Carbon::parse($dateout . ' ' . '06:00:00');
                    $ftimeout = Carbon::parse($dateout)->format('D, M j') . ' ' . Carbon::parse($datetimeout)->format('h:i A');
                } else {
                    $npftime = Carbon::parse($dateout . ' ' . '06:00:00')->addDay();
                    $ftimeout = Carbon::parse($datetimeout)->format('h:i A');
                }

                // Calculate actual hours worked based on the later of scheduled start or actual time in
                $actualStart = $stime->gte($datetimein) ? $stime : $datetimein;
                $acthrs = self::calculateHrs($actualStart, $datetimeout);
                
                if($datetimeout->gt($ftime)) {
                    $excess = self::calculateHrs($ftime, $datetimeout);
                }

                if ($stime->lt($datetimein)) {
                    $late = self::calculateHrs($stime, $datetimein);
                }
                
                if ($datetimeout->lt($ftime)) {
                    $ut = self::calculateHrs($datetimeout, $ftime);
                }
                
                if ($reghrs !== '-') {
                    $halfRegHrs = $reghrs / 2;
                    $halfRegHrsStr = self::convertDecimalToHrs($halfRegHrs);

                    $lateHrs = is_array($late) ? $late['hhmm'] : null;
                    $utHrs = is_array($ut) ? $ut['hhmm'] : null;
                    $whrsHrs = is_array($whrs) ? $whrs['hhmm'] : null;

                    $isHalfAbsent = function($hrs) use ($halfRegHrsStr) {
                        return $hrs && strtotime($hrs) >= strtotime('02:00') && strtotime($hrs) <= strtotime($halfRegHrsStr);
                    };

                    if ($isHalfAbsent($lateHrs) || $isHalfAbsent($utHrs)) {
                        $absent = 0.5;
                    } elseif ($whrsHrs && strtotime($whrsHrs) >= strtotime($halfRegHrsStr)) {
                        $absent = '-';
                    } else {
                        $absent = 1;
                    }
                }

                if ($schedule && ($npstime < $datetimeout)) {
                    $npHours = self::calculateNightPremium($stime, $ftime, $datetimein, $datetimeout, $npstime, $npftime);
                }
            }

            $days[] = [
                'status' => $status,
                'shift' => $schedule['type'] ?? 'Restday',
                'timein' => !empty($timelog->timein) ? $ftimein : null,
                'timeout' => !empty($timelog->timeout) ? $ftimeout : null,
                'datein' => $timelog->date_in ?? null,
                'dateout' => $timelog->date_out ?? null,
                'reghrs' => $reghrs,
                'acthrs' => $acthrs,
                'whrs' => $whrs,
                'excess' => $excess,
                'late' => $late,
                'ut' => $ut,
                'ot' => $planhrs ?? '-',
                'absent' => $absent,
                'np' => $npHours,
                'daystr' => date('l', strtotime($formattedDate)),
                'monthstr' => date('M', strtotime($formattedDate)),
                'daynum' => date('d', strtotime($formattedDate)),
                'application' => array(
                    'aa' => $attendanceAdjustmentsData[$formattedDate] ?? null,
                    'cs' => $changeShiftData[$formattedDate] ?? null,
                    'ot' => $overtimeData[$formattedDate] ?? null,
                    'obt' => $officialBusinessTripData[$formattedDate] ?? null,
                    'leave' => $leaveData[$formattedDate] ?? null,
                ),
            ];
        }

        return $days;
    }
    
    public static function calculateNightPremium(Carbon $stime, Carbon $ftime, Carbon $timein, Carbon $timeout, Carbon $npstime, Carbon $npftime) {
        $nphrs = '-';

        // Determine the latest start among nap, shift and actual timein
        $start = $npstime;
        if ($stime->gt($start))   $start = $stime;
        if ($timein->gt($start))  $start = $timein;

        // Determine the earliest end among nap, shift and actual timeout
        $end = $npftime;
        if ($ftime->lt($end))     $end = $ftime;
        if ($timeout->lt($end))   $end = $timeout;

        // Only calculate if there is a positive overlap
        if ($start->lt($end)) {
            $nphrs = self::calculateHrs($start, $end);
        }
        
        return $nphrs;
    }
    
    private static function calculateHrs($time1, $time2) {
        $totalMinutes = $time1->diffInMinutes($time2);
        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        $hhmm = sprintf('%02d:%02d', $hours, $minutes);
        $hrs = number_format($totalMinutes / 60, 2);

        if ($hhmm === '00:00' && $hrs === '0.00') {
            return '-';
        }

        return [
            'hhmm' => $hhmm,
            'hrs' => $hrs,
        ];
    }
    
    private static function convertDecimalToHrs($decimalHours) {
        $hours = floor($decimalHours);
        $minutes = round(($decimalHours - $hours) * 60);
        return sprintf('%02d:%02d', $hours, $minutes);
    }
    
    private static function handleApplication($app){
        $data = [];
        foreach ($app['data'] as $item) {
            $data[$item['date']] = $item;
        }
        return $data;
    }
    
    private static function getDayStatus($isHoliday, $schedule, $datein, $dateout, $nowDateTime, $ftime) {
        if ($isHoliday) {
            return ['H', '-'];
        }
        if (($schedule['type'] ?? '') === 'Restday') {
            return ['N', '-'];
        }
        if (
            (!empty($datein) && empty($dateout)) ||
            ((empty($datein) || empty($dateout)) && $nowDateTime->gt($ftime))
        ) {
            return ['A', 1];
        }
        return ['W', '-'];
    }
}
