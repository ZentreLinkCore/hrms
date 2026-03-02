<?php

namespace App\Domain\Handlers\Timesheet;

use Carbon\Carbon;
use App\Domain\Handlers\Handler;
use App\Domain\Queries\Leave\HandleLeavesQuery;
use App\Domain\Queries\Holiday\HandleHolidayQuery;
use App\Domain\Handlers\Shift\HandleShiftSchedule;
use App\Domain\Queries\Overtime\HandleOvertimeQuery;
use App\Domain\Queries\Timesheet\HandleTimesheetQuery;
use App\Domain\Queries\ChangeShift\HandleChangeShiftQuery;
use App\Domain\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Domain\Queries\OfficialBusinessTrip\HandleOfficialBusinessTripQuery;
use App\Models\AccountDetailVW;

class HandleTimesheet extends Handler
{
    public static function timesheet_details($period, $empid)
    {

        if (empty($empid)) {
            return [];
        }

        $employee = AccountDetailVW::select(
            'id', 'empid', 'fullname', 'fname', 'lname', 'mname', 'profile', 'pos_id', 'position'
        )->where('empid', $empid)->first();
        $start = Carbon::parse($period['period_start']);
        $end   = Carbon::parse($period['period_end']);
        $dates = self::getPeriodDates($start, $end);

        // Fetch all external data
        $data = self::fetchAllData($employee->id, $period, $start, $end, $dates);

        $days = [];
        foreach ($dates as $date) {
            $days[] = self::buildDayRecord($date, $data);
        }
        
        $timesheet = array(
            'timesheet_records' => $days,
            'employee' => $employee,
            'grandtotal' => self::calculateGrandTotals($days)
        );

        return $timesheet;
    }

     /*
    |--------------------------------------------------------------------------
    | DATA FETCHERS
    |--------------------------------------------------------------------------
    */

    private static function fetchAllData($employeeId, $period, $start, $end, $dates)
    {
        return [
            'timelogs'     => HandleTimesheetQuery::getTimesheetByDate($employeeId, $dates),
            'holidays'     => HandleHolidayQuery::getHolidays(['startDate' => $start->format('Y-m-d'), 'endDate' => $end->format('Y-m-d')]),
            'schedule'     => HandleShiftSchedule::shiftSchedule($employeeId),
            'adjustments'  => self::handleApplication(HandleAttendanceAdjustmentQuery::getAdjustmentByCutoff($employeeId, $period)),
            'changeShift'  => self::handleApplication(HandleChangeShiftQuery::getShiftByCutoff($employeeId, $period)),
            'overtime'     => self::handleApplication(HandleOvertimeQuery::getOvertimeByCutoff($employeeId, $period)),
            'obt'          => self::handleApplication(HandleOfficialBusinessTripQuery::getOBTByCutoff($employeeId, $period)),
            'leaves'       => self::handleApplication(HandleLeavesQuery::getLeaveByCutoff($employeeId, $period)),
        ];
    }

    private static function getPeriodDates(Carbon $start, Carbon $end)
    {
        $dates = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $dates[] = $date->format('Y-m-d');
        }
        return $dates;
    }

     /*
    |--------------------------------------------------------------------------
    | DAY RECORD BUILDER
    |--------------------------------------------------------------------------
    */

    private static function buildDayRecord(string $date, array $data)
    {
        $timelog   = $data['timelogs']->get($date);
        
        // Extract and convert dates to string format
        $datein = ($timelog && $timelog->date_in) ? $timelog->date_in->format('Y-m-d') : null;
        $dateout = ($timelog && $timelog->date_out) ? $timelog->date_out->format('Y-m-d') : null;
        $timein = ($timelog && $timelog->timein) ? $timelog->timein : null;
        $timeout = ($timelog && $timelog->timeout) ? $timelog->timeout : null;
        
        $schedule  = self::resolveSchedule($date, $data['schedule'], $data['changeShift']);
        $holiday   = $data['holidays'][$date]['flag'] ?? 0;

        // Prepare base values
        $stime  = $schedule['stime'] ?? null;
        $ftime  = $schedule['ftime'] ?? null;
        $reghrs = $schedule['reghrs'] ?? '-';
        
        // adjustments
        if (
            (!empty($data['adjustments'][$date]) && $data['adjustments'][$date]['status'] === 1) ||
            (!empty($data['obt'][$date]) && $data['obt'][$date]['status'] === 1)
        ) {
            foreach (['adjustments', 'obt'] as $src) {
                if (!empty($data[$src][$date])) {
                    $row = $data[$src][$date];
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
        
         // Determine if check-in time is after scheduled time in (for late calculation)
        $checkinTime = $timein && $stime && Carbon::parse($timein)->gt(Carbon::parse($stime));

        // Compute status (holiday, restday, absent, worked, etc.)
        [$status, $absent] = self::getDayStatus(
            $holiday,
            $schedule,
            $datein,
            $dateout,
            Carbon::now()->format('Y-m-d H:i:s'),
            $ftime ? Carbon::parse($date . ' ' . $ftime) : null,
        );
        
        if (!empty($data['changeShift'][$date]) && $data['changeShift'][$date]['status'] === 1) {
            if($data['changeShift'][$date]['newshift_str'] !== 'Restday') {
                $status = 'A';
            }
        }
        
        if($status == 'H'){
            $schedule['type'] = $data['holidays'][$date]['name'] ?? 'Holiday';
        }

        // Actual computation of hrs, late, undertime, OT, NP, etc.
        [$whrs, $acthrs, $excess, $late, $ut, $planhrs, $npHours, $npOTHrs, $ftimein, $ftimeout, $halfday] =
            self::calculateDayMetrics($date, $datein, $dateout, $timein, $timeout, $stime, $ftime, $reghrs, $data);

        return [
            'status'     => $status,
            'shift'      => $schedule['type'] ?? 'Restday',
            'shiftin'    => $schedule['stime'],
            'shiftout'   => $schedule['ftime'],
            'timein'     => !empty($timein) ? $ftimein : null,
            'timeout'    => !empty($timeout) ? $ftimeout : null,
            'datein'     => !empty($datein) ? $datein : null,
            'dateout'    => !empty($dateout) ? $dateout : null,
            'checkinTime' => $checkinTime,
            'reghrs'     => $reghrs,
            'acthrs'     => $acthrs,
            'whrs'       => $whrs,
            'excess'     => $excess,
            'late'       => $late,
            'ut'         => $ut,
            'ot'         => $planhrs,
            'absent'     => $absent ? $absent : ((!$timein && $timeout) ? 1 : $halfday),
            'np'         => $npHours,
            'npot'       => $npOTHrs,
            'daystr'     => date('l', strtotime($date)),
            'monthstr'   => date('M', strtotime($date)),
            'daynum'     => date('d', strtotime($date)),
            'application'=> [
                'aa'   => $data['adjustments'][$date] ?? null,
                'cs'   => $data['changeShift'][$date] ?? null,
                'ot'   => $data['overtime'][$date] ?? null,
                'obt'  => $data['obt'][$date] ?? null,
                'leave'=> $data['leaves'][$date] ?? null,
            ],
        ];
    }

    private static function resolveSchedule(string $date, $sched, $changeShift)
    {
        $dayOfWeek = Carbon::parse($date)->format('l');
        $schedule  = $sched[$dayOfWeek] ?? [];

        if (!empty($changeShift[$date]) && $changeShift[$date]['status'] === 1) {
            $schedule['stime'] = $changeShift[$date]['new_stime'];
            $schedule['ftime'] = $changeShift[$date]['new_ftime'];
        }

        // If ftime < stime, add a day (crosses midnight)
        if (!empty($schedule['stime']) && !empty($schedule['ftime'])) {
            $stime = Carbon::parse("$date {$schedule['stime']}");
            $ftime = Carbon::parse("$date {$schedule['ftime']}");
            if ($ftime->lt($stime)) {
                $schedule['ftime'] = $ftime->addDay()->format('H:i:s');
            }
        }

        return $schedule;
    }

    /*
    |--------------------------------------------------------------------------
    | CALCULATIONS
    |--------------------------------------------------------------------------
    */

    private static function calculateDayMetrics($date, $datein, $dateout, $timein, $timeout, $stime, $ftime, $reghrs, $data)
    {
        $whrs = $acthrs = $excess = $late = $ut = $planhrs = $npHours = $npOTHrs = $ftimein = $ftimeout = $halfday = '-';

        if ($stime && $ftime) {
            $stimeObj = Carbon::parse("$date $stime");
            $ftimeObj = Carbon::parse("$date $ftime");
            
            if($ftimeObj->format('H:i:s') >= '00:00:00' && $ftimeObj->lt($stimeObj)) {
                $ftimeObj->addDay(); // Adjust for next day if shift ends after midnight
            }
            
            $whrs = self::calculateHrs($stimeObj, $ftimeObj);

            // Format time in if exists
            if(($timein && $datein) || ($timeout && $dateout)){
                $formatTime = function(?string $time, ?string $entryDate) use ($date): ?string {
                    if (!$time || !$entryDate) return null;
                    
                    $datetime = Carbon::parse("{$entryDate} {$time}");
                    $endOfDay = Carbon::parse($date . ' 23:59:59');
                    
                    return $datetime->gt($endOfDay)
                        ? $datetime->format('D, M j h:i A')
                        : Carbon::parse($time)->format('h:i A');
                };

                $ftimein  = $formatTime($timein, $datein);
                $ftimeout = $formatTime($timeout, $dateout);
            }

            // Calculate metrics only when both timein and timeout exist
            if($timein && $timeout){
                $datetimein  = Carbon::parse("{$datein} {$timein}");
                $datetimeout = Carbon::parse("{$dateout} {$timeout}");

                // Calculate actual hrs
                $actualStart = $stimeObj->gte($datetimein) ? $stimeObj : $datetimein;
                $acthrs      = self::calculateHrs($actualStart, $datetimeout);

                // Excess, late, undertime
                if ($datetimeout->gt($ftimeObj)) $excess = self::calculateHrs($ftimeObj, $datetimeout);
                if ($stimeObj->lt($datetimein))  $late   = self::calculateHrs($stimeObj, $datetimein);
                if ($datetimeout->lt($ftimeObj)) $ut     = self::calculateHrs($datetimeout, $ftimeObj);

                // Check if late or undertime is 2 hours or more
                if ($reghrs !== '-') {
                    $halfRegHrs = $reghrs / 2;
                    $halfRegHrsStr = self::convertDecimalToHrs($halfRegHrs);

                    $lateHrs = is_array($late) ? $late['hhmm'] : null;
                    $utHrs = is_array($ut) ? $ut['hhmm'] : null;
                    $whrsHrs = is_array($whrs) ? $whrs['hhmm'] : null;

                    $isHalfDay = function($hrs) use ($halfRegHrsStr) {
                        return $hrs && strtotime($hrs) >= strtotime('02:00') && strtotime($hrs) <= strtotime($halfRegHrsStr);
                    };

                    if ($isHalfDay($lateHrs) || $isHalfDay($utHrs)) {
                        $halfday = 0.5;
                    } elseif ($whrsHrs && strtotime($whrsHrs) >= strtotime($halfRegHrsStr)) {
                        $halfday = '-';
                    } else {
                        $halfday = 1;
                    }
                }

                // Night premium
                $npstime  = Carbon::parse("{$datein} 22:00:00");
                if (Carbon::parse($dateout)->gt(Carbon::parse($datein))) {
                    $npftime  = Carbon::parse("{$dateout} 06:00:00");
                } else {
                    $npftime = Carbon::parse("{$dateout} 06:00:00")->addDay();
                }
                $npHours  = self::calculateNightPremium($stimeObj, $ftimeObj, $datetimein, $datetimeout, $npstime, $npftime);

                // Overtime plan
                if (!empty($data['overtime'][$date]) && $data['overtime'][$date]['status'] === 1) {                    
                    $otStime = Carbon::parse("$date {$data['overtime'][$date]['stime']}");
                    $otEtime = Carbon::parse("$date {$data['overtime'][$date]['etime']}");
                    if($otStime->format('H:i:s') >= '00:00:00') $otStime->addDay();
                    if($otEtime->format('H:i:s') >= '00:00:00') $otEtime->addDay();
                    $planhrs = self::calculateHrs($otStime, $otEtime);
                    if ($npstime->lt($otEtime)) {
                        $stimeObj = $otStime;
                        $ftimeObj = $otEtime;
                        $npOTHrs = self::calculateNightPremium($stimeObj, $ftimeObj, $otStime, $otEtime, $npstime, $npftime);
                    }
                }
            }
        }

        return [$whrs, $acthrs, $excess, $late, $ut, $planhrs, $npHours, $npOTHrs, $ftimein, $ftimeout, $halfday];
    }

    /*
    |--------------------------------------------------------------------------
    | UTILITIES
    |--------------------------------------------------------------------------
    */

    private static function calculateNightPremium(Carbon $stime, Carbon $ftime, Carbon $timein, Carbon $timeout, Carbon $npstime, Carbon $npftime)
    {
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

    private static function calculateHrs($time1, $time2)
    {
        $totalMinutes = $time1->diffInMinutes($time2);
        if ($totalMinutes <= 0) return '-';

        return [
            'hhmm' => sprintf('%02d:%02d', floor($totalMinutes / 60), $totalMinutes % 60),
            'hrs'  => number_format($totalMinutes / 60, 2),
        ];
    }

    private static function convertDecimalToHrs($decimalHours)
    {
        $hours = floor($decimalHours);
        $minutes = round(($decimalHours - $hours) * 60);
        return sprintf('%02d:%02d', $hours, $minutes);
    }

    private static function handleApplication($app)
    {
        $data = [];
        foreach ($app['data'] as $item) {
            $data[$item['date']] = $item;
        }
        return $data;
    }

    private static function getDayStatus($isHoliday, $schedule, $datein, $dateout, $nowDateTime, $ftime)
    {
        if ($isHoliday) return ['H', null];
        if (($schedule['type'] ?? '') === 'Restday') return ['N', null];

        if (
            (!empty($datein) && empty($dateout)) ||
            ((empty($datein) || empty($dateout)) && $ftime && Carbon::parse($nowDateTime)->gt($ftime))
        ) {
            return ['A', 1];
        }
        return ['W', null];
    }
    
    public static function calculateGrandTotals($timesheets) {
        if (empty($timesheets)) {
            return response()->json(['message' => 'No timesheet data found'], 404);
        }

        // Calculate overall totals
        $fields = ['reghrs', 'acthrs', 'excess', 'late', 'ut', 'ot', 'np', 'npot', 'absent', 'leaves'];
        $totals = array_fill_keys($fields, 0);

        foreach ($timesheets as $timesheet) {

            foreach ($fields as $field) {
                $value = $timesheet[$field] ?? 0;
                if (is_array($value)) {
                    $value = $value['hrs'] ?? 0;
                }
                
                if ($totals['absent'] !== '-') {
                    $value = floatval($value);
                }
                
                $totals[$field] += floatval($value);
                $totals[$field] = $field !== 'absent' ? number_format($totals[$field], 2) : $totals[$field]; // Ensure totals are not negative
            }

            if(
                $timesheet['application']['leave'] && 
                !empty($timesheet['application']['leave']) && 
                $timesheet['application']['leave']['status'] == 1){
                $value = $timesheet['application']['leave']['days'];
                $totals['leaves'] += $value;
            }
            
        }
        
        $grandTotals = [
            'reghrs' => $totals['reghrs'],
            'acthrs' => $totals['acthrs'],
            'excess' => $totals['excess'],
            'late'   => $totals['late'],
            'ut'     => $totals['ut'],
            'ot'     => $totals['ot'],
            'np'     => $totals['np'],
            'npot'   => $totals['npot'],
            'absent' => $totals['absent'],
            'leaves' => $totals['leaves'],
        ];

        return $grandTotals;
    }
}
