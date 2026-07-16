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
    public static function timesheet_details($period, $empid, array $shared = [])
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

        // Fetch all external data. Period-scoped data (holidays, prior period) can be
        // supplied via $shared by batch callers to avoid re-querying it per employee.
        $data = self::fetchAllData($employee->id, $period, $start, $end, $dates, $shared);

        $days = [];
        foreach ($dates as $date) {
            $days[] = self::buildDayRecord($date, $data);
        }

        $grandtotal = self::calculateGrandTotals($days, [
            'carryover_adjustments' => $data['carryover_adjustments'] ?? collect(),
            'carryover_overtime'    => $data['carryover_overtime'] ?? collect(),
            'carryover_leaves'      => $data['carryover_leaves'] ?? collect(),
        ]);

        // Strip the detailed breakdown fields from the daily records returned to the client
        // to prevent API payload bloat, as they are only needed in the grand totals.
        $breakdownFields = [
            'h_sh', 'h_shrd', 'h_lh', 'h_lhrd', 'h_lsh', 'h_lshrd',
            'ot_reg', 'ot_rd', 'ot_sh', 'ot_shrd', 'ot_lh', 'ot_lhrd', 'ot_lsh', 'ot_lshrd',
            'np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd',
            'npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd'
        ];

        foreach ($days as &$day) {
            foreach ($breakdownFields as $field) {
                unset($day[$field]);
            }
        }
        unset($day);
        
        $timesheet = array(
            'timesheet_records' => $days,
            'employee' => $employee,
            'grandtotal' => $grandtotal
        );

        return $timesheet;
    }

     /*
    |--------------------------------------------------------------------------
    | DATA FETCHERS
    |--------------------------------------------------------------------------
    */

    private static function fetchAllData($employeeId, $period, $start, $end, $dates, array $shared = [])
    {
        // Period-scoped data (identical for every employee in the same cutoff).
        // Reuse from $shared when a batch caller supplies it; otherwise resolve here
        // so single-employee callers keep working unchanged.
        $priorPeriod = array_key_exists('priorPeriod', $shared)
            ? $shared['priorPeriod']
            : self::resolvePriorPeriod($period);

        $holidays = $shared['holidays']
            ?? HandleHolidayQuery::getHolidays(['startDate' => $start->format('Y-m-d'), 'endDate' => $end->format('Y-m-d')]);

        return [
            'timelogs'        => HandleTimesheetQuery::getTimesheetByDate($employeeId, $dates),
            'holidays'        => $holidays,
            'schedule'        => HandleShiftSchedule::shiftSchedule($employeeId),
            // $lightweight = true: skip per-row approver-name lookups. The timesheet
            // calculation only needs hours/status/dates, not display enrichment.
            'adjustments'     => self::handleApplication(HandleAttendanceAdjustmentQuery::getAdjustmentByCutoff($employeeId, $period, false, true)),
            'changeShift'     => self::handleApplication(HandleChangeShiftQuery::getShiftByCutoff($employeeId, $period, false, true)),
            'overtime'        => self::handleApplication(HandleOvertimeQuery::getOvertimeByCutoff($employeeId, $period, false, true)),
            'obt'             => self::handleApplication(HandleOfficialBusinessTripQuery::getOBTByCutoff($employeeId, $period, false, true)),
            'leaves'          => self::handleApplication(HandleLeavesQuery::getLeaveByCutoff($employeeId, $period, false, true)),
            // Late-approved applications from prior cutoff become current-cutoff adjustments.
            'carryover_adjustments' => HandleAttendanceAdjustmentQuery::getCarryoverAdjustmentsByCutoff($employeeId, $period, $priorPeriod),
            'carryover_overtime'    => HandleOvertimeQuery::getCarryoverOvertimeByCutoff($employeeId, $period, $priorPeriod),
            // Late-approved leaves from the immediately prior cutoff (carryover scenario)
            'carryover_leaves' => HandleLeavesQuery::getCarryoverLeavesByCutoff($employeeId, $period, $priorPeriod),
        ];
    }

    /**
     * Resolve the immediately prior pay period (for carryover lookups).
     * Employee-independent — safe to compute once per cutoff.
     */
    private static function resolvePriorPeriod($period)
    {
        $priorPayPeriod = \App\Models\PayPeriod::where('period_end', '<', $period['period_start'])
            ->orderBy('period_end', 'desc')
            ->first();

        if (!$priorPayPeriod) {
            return null;
        }

        return [
            'id'           => $priorPayPeriod->id,
            'period_start' => $priorPayPeriod->period_start,
            'period_end'   => $priorPayPeriod->period_end,
        ];
    }

    /**
     * Build the period-scoped context (holidays + prior period) that is identical
     * for every employee in a cutoff. Batch callers should compute this ONCE and
     * pass it into timesheet_details() as $shared to avoid re-querying per employee.
     */
    public static function buildSharedPeriodData($period): array
    {
        $start = Carbon::parse($period['period_start']);
        $end   = Carbon::parse($period['period_end']);

        return [
            'priorPeriod' => self::resolvePriorPeriod($period),
            'holidays'    => HandleHolidayQuery::getHolidays([
                'startDate' => $start->format('Y-m-d'),
                'endDate'   => $end->format('Y-m-d'),
            ]),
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
        $datein = null;
        $dateout = null;
        $timein = null;
        $timeout = null;
        if ($timelog) {
            $datein = isset($timelog->date_in) ? ($timelog->date_in instanceof Carbon ? $timelog->date_in->toDateString() : (string) $timelog->date_in) : null;
            $dateout = isset($timelog->date_out) ? ($timelog->date_out instanceof Carbon ? $timelog->date_out->toDateString() : (string) $timelog->date_out) : null;
            $timein = $timelog->timein ?? null;
            $timeout = $timelog->timeout ?? null;
        }
        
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

        // Compute status (holiday, restday, absent, worked, etc.)
        [$status, $absent] = self::getDayStatus(
            $holiday,
            $schedule,
            $datein,
            $dateout,
            Carbon::now()->format('Y-m-d H:i:s'),
            $ftime ? Carbon::parse($date . ' ' . $ftime) : null,
        );
        
        if (!$holiday && !empty($data['changeShift'][$date]) && $data['changeShift'][$date]['status'] === 1) {
            if ($data['changeShift'][$date]['newshift_str'] !== 'Restday') {
                if (!empty($timein) && !empty($timeout)) {
                    $status = 'W';
                    $absent = null;
                } else {
                    $status = 'A';
                    $absent = 1;
                }
            } else {
                $status = 'N';
                $absent = null;
            }
        }
        
        if($status == 'H'){
            $schedule['type'] = $data['holidays'][$date]['name'] ?? 'Holiday';
        }

        // Actual computation of hrs, late, undertime, OT, NP, etc.
        [$whrs, $acthrs, $excess, $late, $ut, $planhrs, $npHours, $npOTHrs, $ftimein, $ftimeout, $halfday] =
            self::calculateDayMetrics($date, $datein, $dateout, $timein, $timeout, $stime, $ftime, $reghrs, $data, $status);

        $holidayType = $data['holidays'][$date]['type'] ?? '';
        $isRestDay = ($schedule['type'] ?? '') === 'Restday';

        $isLegalHoliday = $holidayType === 'Regular Holiday';
        $isSpecialHoliday = in_array($holidayType, ['Special Non-Working Holiday', 'Special Working Holiday']);
        $isDoubleHoliday = $holidayType === 'Double Holiday';

        $is_sh = $isSpecialHoliday && !$isRestDay;
        $is_shrd = $isSpecialHoliday && $isRestDay;
        $is_lh = $isLegalHoliday && !$isRestDay;
        $is_lhrd = $isLegalHoliday && $isRestDay;
        $is_lsh = $isDoubleHoliday && !$isRestDay;
        $is_lshrd = $isDoubleHoliday && $isRestDay;
        $is_rd = !$holiday && $isRestDay;
        $is_reg = !$holiday && !$isRestDay;

        $actualHrsValue = is_array($acthrs) ? (float) $acthrs['hrs'] : 0.0;
        $otHrsValue = is_array($planhrs) ? (float) $planhrs['hrs'] : 0.0;
        $npHrsValue = is_array($npHours) ? (float) $npHours['hrs'] : 0.0;
        $npotHrsValue = is_array($npOTHrs) ? (float) $npOTHrs['hrs'] : 0.0;

        $holidayHrs = ($isSpecialHoliday || $isLegalHoliday || $isDoubleHoliday) ? min($actualHrsValue, is_numeric($reghrs) ? (float) $reghrs : 8.0) : 0.0;

        return [
            'date'       => $date,
            'status'     => $status,
            'shift'      => $schedule['type'] ?? 'Restday',
            'shiftin'    => $schedule['stime'],
            'shiftout'   => $schedule['ftime'],
            'timein'     => !empty($timein) ? $ftimein : null,
            'timeout'    => !empty($timeout) ? $ftimeout : null,
            'datein'     => !empty($datein) ? $datein : null,
            'dateout'    => !empty($dateout) ? $dateout : null,
            'reghrs'     => $reghrs,
            'acthrs'     => $acthrs,
            'whrs'       => $whrs,
            'excess'     => $excess,
            'late'       => $late,
            'ut'         => $ut,
            'ot'         => $planhrs,
            'absent'     => $absent ? $absent : $halfday,
            'np'         => $npHours,
            'npot'       => $npOTHrs,
            'daystr'     => date('l', strtotime($date)),
            'monthstr'   => date('M', strtotime($date)),
            'daynum'     => date('d', strtotime($date)),

            // Detailed breakdowns
            'h_sh'       => $is_sh ? $holidayHrs : 0.0,
            'h_shrd'     => $is_shrd ? $holidayHrs : 0.0,
            'h_lh'       => $is_lh ? $holidayHrs : 0.0,
            'h_lhrd'     => $is_lhrd ? $holidayHrs : 0.0,
            'h_lsh'      => $is_lsh ? $holidayHrs : 0.0,
            'h_lshrd'    => $is_lshrd ? $holidayHrs : 0.0,
            'ot_reg'     => $is_reg ? $otHrsValue : 0.0,
            'ot_rd'      => $is_rd ? $otHrsValue : 0.0,
            'ot_sh'      => $is_sh ? $otHrsValue : 0.0,
            'ot_shrd'    => $is_shrd ? $otHrsValue : 0.0,
            'ot_lh'      => $is_lh ? $otHrsValue : 0.0,
            'ot_lhrd'    => $is_lhrd ? $otHrsValue : 0.0,
            'ot_lsh'     => $is_lsh ? $otHrsValue : 0.0,
            'ot_lshrd'   => $is_lshrd ? $otHrsValue : 0.0,
            'np_npreg'   => $is_reg ? $npHrsValue : 0.0,
            'np_rd'      => $is_rd ? $npHrsValue : 0.0,
            'np_sh'      => $is_sh ? $npHrsValue : 0.0,
            'np_shrd'    => $is_shrd ? $npHrsValue : 0.0,
            'np_lh'      => $is_lh ? $npHrsValue : 0.0,
            'np_lhrd'    => $is_lhrd ? $npHrsValue : 0.0,
            'np_lsh'     => $is_lsh ? $npHrsValue : 0.0,
            'np_lshrd'   => $is_lshrd ? $npHrsValue : 0.0,
            'npot_npot'  => $is_reg ? $npotHrsValue : 0.0,
            'npot_rd'    => $is_rd ? $npotHrsValue : 0.0,
            'npot_sh'    => $is_sh ? $npotHrsValue : 0.0,
            'npot_shrd'  => $is_shrd ? $npotHrsValue : 0.0,
            'npot_lh'    => $is_lh ? $npotHrsValue : 0.0,
            'npot_lhrd'  => $is_lhrd ? $npotHrsValue : 0.0,
            'npot_lsh'   => $is_lsh ? $npotHrsValue : 0.0,
            'npot_lshrd' => $is_lshrd ? $npotHrsValue : 0.0,

            'application'=> [
                'aa'   => $data['adjustments'][$date] ?? null,
                'cs'   => $data['changeShift'][$date] ?? null,
                'ot'   => $data['overtime'][$date] ?? null,
                'obt'  => $data['obt'][$date] ?? null,
                // Prefer current-cutoff leave; fall back to carryover leave for this date.
                // Carryover is tagged with is_carryover=1 so calculateGrandTotals can flag it.
                'leave'=> isset($data['leaves'][$date])
                    ? $data['leaves'][$date]
                    : (isset($data['carryover_leaves'][$date])
                        ? array_merge((array) $data['carryover_leaves'][$date], ['is_carryover' => 1])
                        : null),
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

    private static function calculateDayMetrics($date, $datein, $dateout, $timein, $timeout, $stime, $ftime, $reghrs, $data, $status = null)
    {
        $whrs = $acthrs = $excess = $late = $ut = $planhrs = $npHours = $npOTHrs = $ftimein = $ftimeout = $halfday = '-';
        $isRestDay = $status === 'N';

        if ($stime && $ftime) {
            $stimeObj = Carbon::parse("$date $stime");
            $ftimeObj = Carbon::parse("$date $ftime");
            
            if($ftimeObj->format('H:i:s') >= '00:00:00' && $ftimeObj->lt($stimeObj)) {
                $ftimeObj->addDay(); // Adjust for next day if shift ends after midnight
            }
            
            $whrs = self::calculateHrs($stimeObj, $ftimeObj);

            if($timein && $timeout){
                $datetimein  = Carbon::parse("{$datein} {$timein}");
                $datetimeout = Carbon::parse("{$dateout} {$timeout}");

                // Calculate actual hrs
                $actualStart = $stimeObj->gte($datetimein) ? $stimeObj : $datetimein;
                $acthrs      = self::calculateHrs($actualStart, $datetimeout);

                // Excess, late, undertime
                if (!$isRestDay && $datetimeout->gt($ftimeObj)) $excess = self::calculateHrs($ftimeObj, $datetimeout);
                if (!$isRestDay && $stimeObj->lt($datetimein))  $late = self::calculateHrs($stimeObj, $datetimein);
                if (!$isRestDay && $datetimeout->lt($ftimeObj)) $ut   = self::calculateHrs($datetimeout, $ftimeObj);

                // Check if late or undertime is 2 hours or more
                if ($reghrs !== '-' && !$isRestDay) {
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
                
                // Format time in/out with date if crossing to next day
                $afterNextDay = Carbon::parse($date . ' 23:59:59');
                $ftimein = null;
                if ($datetimein->gt($afterNextDay)) {
                    $ftimein = Carbon::parse("{$datein} {$timein}")->format('D, M j h:i A');
                } else {
                    $ftimein = Carbon::parse($timein)->format('h:i A');
                }

                $ftimeout = null;
                if ($datetimeout->gt($afterNextDay)) {
                    $ftimeout = Carbon::parse("{$dateout} {$timeout}")->format('D, M j h:i A');
                } else {
                    $ftimeout = Carbon::parse($timeout)->format('h:i A');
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
    
    public static function calculateGrandTotals($timesheets, $context = []) {
        if (empty($timesheets)) {
            return response()->json(['message' => 'No timesheet data found'], 404);
        }

        // Core numeric fields (leave_count excluded here — handled separately below
        // to avoid the double-count bug where 'leaves' appeared in $fields AND the
        // dedicated application.leave loop simultaneously).
        $fields = [
            'reghrs', 'acthrs', 'excess', 'late', 'ut', 'ot', 'np', 'npot', 'absent',
            'h_sh', 'h_shrd', 'h_lh', 'h_lhrd', 'h_lsh', 'h_lshrd',
            'ot_reg', 'ot_rd', 'ot_sh', 'ot_shrd', 'ot_lh', 'ot_lhrd', 'ot_lsh', 'ot_lshrd',
            'np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd',
            'npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd'
        ];
        $totals = array_fill_keys($fields, 0);
        $totalLeaves = 0;

        $adjustmentBuckets = ['reg', 'rd', 'sh', 'shrd', 'lh', 'lhrd', 'lsh', 'lshrd'];
        $adjustmentTypes = ['aa', 'ot', 'np', 'npot'];
        $adjustmentTotals = [];
        foreach ($adjustmentTypes as $type) {
            foreach ($adjustmentBuckets as $bucket) {
                $adjustmentTotals["adj_{$type}_{$bucket}"] = 0.0;
            }
        }

        // leave_breakdown: keyed by idleave, accumulates per-type days
        // Structure: [ idleave => ['idleave', 'leave_alias', 'leave_type', 'days', 'is_carryover'] ]
        $leaveBreakdown = [];

        foreach ($timesheets as $timesheet) {
            foreach ($fields as $field) {
                $value = $timesheet[$field] ?? 0;
                if (is_array($value)) {
                    $value = $value['hrs'] ?? 0;
                }
                $totals[$field] += floatval($value);
                $totals[$field] = $field !== 'absent' ? number_format($totals[$field], 2) : $totals[$field];
            }

            // Accumulate approved current-cutoff leaves into breakdown
            $leave = $timesheet['application']['leave'] ?? null;
            if (
                !empty($leave) &&
                isset($leave['status']) && $leave['status'] == 1
            ) {
                $days      = (float) ($leave['days'] ?? 0);
                $idleave   = $leave['idleave'] ?? null;
                $alias     = $leave['leave_alias'] ?? ($leave['type'] ?? 'Leave');
                $type      = $leave['type'] ?? 'Leave';
                $carryover = (int) ($leave['is_carryover'] ?? 0);
                $key       = ($idleave ?? $alias) . '_' . $carryover;

                $totalLeaves += $days;

                if (!isset($leaveBreakdown[$key])) {
                    $leaveBreakdown[$key] = [
                        'idleave'     => $idleave,
                        'leave_alias' => $alias,
                        'leave_type'  => $type,
                        'days'        => 0.0,
                        'is_carryover' => $carryover,
                    ];
                }
                $leaveBreakdown[$key]['days'] += $days;
            }
        }

        $carryoverAdjustments = $context['carryover_adjustments'] ?? collect();
        foreach ($carryoverAdjustments as $adj) {
            if ((int) ($adj->status ?? 0) !== 1) {
                continue;
            }
            $bucket = self::mapShiftTypeToBucket($adj->shift_str ?? null);
            $hrs = (float) ($adj->hrs ?? 0);
            $adjustmentTotals["adj_aa_{$bucket}"] += $hrs;

            // Calculate Night Premium (NP) adjustment if time spans NP window (10 PM to 6 AM)
            if (!empty($adj->stime) && !empty($adj->etime) && !empty($adj->date)) {
                try {
                    $stime = Carbon::parse("{$adj->date} {$adj->stime}");
                    $etime = Carbon::parse("{$adj->date} {$adj->etime}");
                    if ($etime->lt($stime)) {
                        $etime->addDay();
                    }
                    $npstime = Carbon::parse("{$adj->date} 22:00:00");
                    $npftime = Carbon::parse("{$adj->date} 06:00:00")->addDay();

                    $start = $npstime->gt($stime) ? $npstime : $stime;
                    $end = $npftime->lt($etime) ? $npftime : $etime;

                    if ($start->lt($end)) {
                        $nphrs = (float) ($start->diffInMinutes($end) / 60);
                        $adjustmentTotals["adj_np_{$bucket}"] += $nphrs;
                    }
                } catch (\Exception $e) {
                    // Ignore parse errors silently
                }
            }
        }

        $carryoverOvertime = $context['carryover_overtime'] ?? collect();
        foreach ($carryoverOvertime as $ot) {
            if ((int) ($ot->status ?? 0) !== 1) {
                continue;
            }
            $bucket = self::mapShiftTypeToBucket($ot->shift_str ?? null);
            $hrs = (float) ($ot->planhrs ?? $ot->hrs ?? 0);
            $adjustmentTotals["adj_ot_{$bucket}"] += $hrs;

            // Calculate Night Premium OT (NPOT) adjustment if overtime spans NP window (10 PM to 6 AM)
            if (!empty($ot->stime) && !empty($ot->etime) && !empty($ot->date)) {
                try {
                    $stime = Carbon::parse("{$ot->date} {$ot->stime}");
                    $etime = Carbon::parse("{$ot->date} {$ot->etime}");
                    if ($etime->lt($stime)) {
                        $etime->addDay();
                    }
                    $npstime = Carbon::parse("{$ot->date} 22:00:00");
                    $npftime = Carbon::parse("{$ot->date} 06:00:00")->addDay();

                    $start = $npstime->gt($stime) ? $npstime : $stime;
                    $end = $npftime->lt($etime) ? $npftime : $etime;

                    if ($start->lt($end)) {
                        $npothrs = (float) ($start->diffInMinutes($end) / 60);
                        $adjustmentTotals["adj_npot_{$bucket}"] += $npothrs;
                    }
                } catch (\Exception $e) {
                    // Ignore parse errors silently
                }
            }
        }

        $carryoverLeaves = $context['carryover_leaves'] ?? collect();
        foreach ($carryoverLeaves as $leave) {
            if ((int) ($leave->status ?? 0) !== 1) {
                continue;
            }

            $bucket = self::mapShiftTypeToBucket($leave->shift_str ?? null);
            $days = (float) ($leave->days ?? 0);
            $idleave = $leave->idleave ?? null;
            $alias = $leave->leave_alias ?? ($leave->type ?? 'Leave');
            $type = $leave->type ?? 'Leave';
            $key = ($idleave ?? $alias) . '_1';

            if (!isset($leaveBreakdown[$key])) {
                $leaveBreakdown[$key] = [
                    'idleave'      => $idleave,
                    'leave_alias'  => $alias,
                    'leave_type'   => $type,
                    'days'         => 0.0,
                    'is_carryover' => 1,
                ];
            }
            $leaveBreakdown[$key]['days'] += $days;
        }

        $grandTotals = [
            'reghrs'         => $totals['reghrs'],
            'acthrs'         => $totals['acthrs'],
            'excess'         => $totals['excess'],
            'late'           => $totals['late'],
            'ut'             => $totals['ut'],
            'ot'             => $totals['ot'],
            'np'             => $totals['np'],
            'npot'           => $totals['npot'],
            'absent'         => $totals['absent'],
            'leaves'         => $totalLeaves,              // total (all types combined)
            'leave_breakdown' => array_values($leaveBreakdown), // per-type array
        ];

        foreach ([
            'h_sh', 'h_shrd', 'h_lh', 'h_lhrd', 'h_lsh', 'h_lshrd',
            'ot_reg', 'ot_rd', 'ot_sh', 'ot_shrd', 'ot_lh', 'ot_lhrd', 'ot_lsh', 'ot_lshrd',
            'np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd',
            'npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd'
        ] as $f) {
            $grandTotals[$f] = $totals[$f];
        }

        foreach ($adjustmentTotals as $field => $value) {
            $grandTotals[$field] = number_format((float) $value, 2, '.', '');
        }

        return $grandTotals;
    }

    private static function mapShiftTypeToBucket($shiftType)
    {
        $shift = strtolower(trim((string) $shiftType));

        if ($shift === '') {
            return 'reg';
        }

        $isRest = str_contains($shift, 'rest');
        $isDouble = str_contains($shift, 'double');
        $isRegularHoliday = str_contains($shift, 'regular holiday') || str_contains($shift, 'legal holiday');
        $isSpecialHoliday = str_contains($shift, 'special');

        if ($isDouble) {
            return $isRest ? 'lshrd' : 'lsh';
        }
        if ($isRegularHoliday) {
            return $isRest ? 'lhrd' : 'lh';
        }
        if ($isSpecialHoliday) {
            return $isRest ? 'shrd' : 'sh';
        }
        if ($isRest) {
            return 'rd';
        }

        return 'reg';
    }
}
