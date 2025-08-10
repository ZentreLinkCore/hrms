<?php

namespace App\Domain\Services\Timesheet;

use Carbon\Carbon;
use App\Models\Shift;
use App\Models\Holiday;
use App\Models\Timesheet;
use App\Domain\Services\Service;
use Illuminate\Support\Facades\Log;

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

        $timelogs = Timesheet::where('idacct', $employees[0]->id)
            ->whereIn('date', $dates)
            ->get()
            ->keyBy('date');
            
        $holidays = Holiday::getHolidays([
            'startDate' => $start->format('Y-m-d'),
            'endDate' => $end->format('Y-m-d')
        ]);
            
        $sched = Shift::shiftSchedule($employees[0]->id);

        foreach ($dates as $date) {
            $timelog = $timelogs->get($date);
            $carbonDate = Carbon::parse($date);
            $formattedDate = $carbonDate->format('Y-m-d');
            $dayOfWeek = $carbonDate->format('l');
            $schedule = $sched[$dayOfWeek] ?? [];
            $isHoliday = $holidays[$formattedDate]['flag'] ?? 0;

            // Default values
            $reghrs = $schedule['reghrs'] ?? '-';
            $acthrs  = $excess = $whrs = $late = $ut = $npHours = '-';
            $absent = 1;

            // Determine status
            if ( 
                !empty($timelog->date_in) && 
                !empty($timelog->date_out) && 
                ($schedule['type'] ?? '') !== 'Restday'
            ) {
                $status = 'W';
            } elseif ($isHoliday) {
                $status = 'H';
            } elseif (($schedule['type'] ?? '') === 'Restday') {
                $status = 'N';
            } else {
                $status = 'A';
            }

            if(!empty($timelog->date_in)){
                $beforeNextDay = Carbon::parse($timelog->date_in . ' ' . $timelog->timein);
                $afterNextDay = Carbon::parse($formattedDate . ' ' . '23:59:59');
                if($beforeNextDay->gt($afterNextDay)) {
                    $ftimein = Carbon::parse($timelog->date_in)->format('D, M j') . ' ' . Carbon::parse($timelog->timein)->format('h:i A');
                } else {
                    $ftimein = Carbon::parse($timelog->timein)->format('h:i A');
                }
            }

            // Calculate actual hours worked
            if (!empty($schedule['stime']) && !empty($schedule['ftime']) && !empty($timelog->timein) && !empty($timelog->timeout)) {
                // night premium calculation
                $stime   = Carbon::parse($timelog->date_in . ' ' . $schedule['stime']);
                $timein  = Carbon::parse($timelog->date_in . ' ' . $timelog->timein);
                $timeout = Carbon::parse($timelog->date_out . ' ' . $timelog->timeout);
                $npstime = Carbon::parse($timelog->date_in. ' ' . '22:00:00');
                // add 1 day if date_out > date_in
                if (Carbon::parse($timelog->date_out)->gt(Carbon::parse($timelog->date_in))) {
                    $ftime   = Carbon::parse($timelog->date_out . ' ' . $schedule['ftime']);
                    $npftime = Carbon::parse($timelog->date_out . ' ' . '06:00:00');
                    $ftimeout = Carbon::parse($timelog->date_out)->format('D, M j') . ' ' . Carbon::parse($timelog->timeout)->format('h:i A');
                } else {
                    $ftime   = Carbon::parse($timelog->date_out . ' ' . $schedule['ftime'])->addDay();
                    $npftime = Carbon::parse($timelog->date_out . ' ' . '06:00:00')->addDay();
                    $ftimeout = Carbon::parse($timelog->timeout)->format('h:i A');
                }

                Log::debug([$timein, $timeout]);

                $effectiveTimeIn = max($stime, $timein);
                $acthrs = self::calculateHrs($timein, $timeout);
                $whrs = self::calculateHrs($effectiveTimeIn, $ftime);
                
                if($timeout->gt($ftime)) {
                    $excess = self::calculateHrs($ftime, $timeout);
                }

                if ($stime->lt($timein)) {
                    $late = self::calculateHrs($stime, $timein);
                }
                
                if ($timeout->lt($ftime)) {
                    // Log::debug('UT Calculation: Timeout is before Shift End', [$ftime, $timeout]);
                    
                    $ut = self::calculateHrs($timeout, $ftime);
                    $whrs = self::calculateHrs($effectiveTimeIn, $timeout);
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
                        $absent = 0;
                    } else {
                        $absent = 1;
                    }
                }

                if ($timelog && $schedule && ($npstime < $timeout)) {
                    $npHours = self::calculateNightPremium($stime, $ftime, $timein, $timeout, $npstime, $npftime);
                }
            }

            $days[] = [
                'day' => $carbonDate->format('D, M j'),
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
                'absent' => $absent,
                'np' => $npHours,
            ];
        }

        return $days;
    }
    
    public static function calculateNightPremium(Carbon $stime, Carbon $ftime, Carbon $timein, Carbon $timeout, Carbon $npstime, Carbon $npftime) {
        $hours = '-';

        // Main Condition Cases
        if ($stime->lte($npstime) && $ftime->gte($npftime)) {
            Log::debug("condition 1: Shift fully covers night premium range");
            // Case 1: Shift fully covers night premium range
            if ($timein->lte($stime) && $timeout->gte($ftime)) {
                $hours = self::calculateHrs($npstime, $npftime);
            } elseif ($timein->gt($stime) && $timeout->lt($ftime)) {
                $hours = self::calculateHrs($timein, $timeout);
            } elseif ($timein->gt($stime) && $timein->gt($npstime)) {
                $hours = self::calculateHrs($timein, $npftime);
            } elseif ($timein->lte($stime) && $timeout->lt($ftime)) {
                $hours = self::calculateHrs($npstime, $timeout);
            }
        } elseif ($stime->gt($npstime) && $ftime->gte($npftime)) {
            Log::debug("condition 2: Shift starts after night premium range");
            // Case 2: Shift starts after night premium range
            if ($timein->lte($stime) && $timeout->gte($ftime)) {
                $hours = self::calculateHrs($timein, $npftime);
            } elseif ($timein->gt($stime) && $timeout->lt($ftime)) {
                if ($timein->gte($npstime) && $timeout->gte($npftime)) {
                    $hours = self::calculateHrs($timein, $npftime);
                } else {
                    Log::debug("shift starts after night premium range but timein is before npstime");
                    $hours = self::calculateHrs($stime, $timeout);
                }
            } elseif ($timein->gt($stime) && $timeout->gte($ftime)) {
                $hours = self::calculateHrs($timein, $npftime);
            } elseif ($timein->lte($stime) && $timeout->lt($ftime)) {
                if ($stime->gte($npstime) && $ftime->gte($npftime)) {
                    $hours = self::calculateHrs($npstime, $npftime);
                }
            }
        }
        
        return $hours;
    }
    
    private static function calculateHrs($time1, $time2) {
        // if ($time2->lessThan($time1)) {
        //     $time2->addDay();
        // }

        $totalMinutes = $time1->diffInMinutes($time2);
        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        return [
            'hhmm'    => sprintf('%02d:%02d', $hours, $minutes),
            'hrs' => number_format($totalMinutes / 60, 2),
        ];
    }
    
    private static function convertDecimalToHrs($decimalHours) {
        $hours = floor($decimalHours);
        $minutes = round(($decimalHours - $hours) * 60);
        return sprintf('%02d:%02d', $hours, $minutes);
    }
}
