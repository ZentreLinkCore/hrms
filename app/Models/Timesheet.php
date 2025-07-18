<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Shift;
use App\Models\Holiday;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;

class Timesheet extends Model
{
    protected $table = 'timesheet';
    
    public static function getTimeLogs($idacct) {
        $timesheet = self::where('idacct', $idacct)->get();

        $today = [];
        foreach ($timesheet as $record) {
            if (!empty($record['timein'])) {
                $today[] = [
                    'date' => $record['date'],
                    'title' => 'Time In: '.date('h:i A', strtotime($record['timein']))
                ];
            }
            
            if (!empty($record['timeout'])) {
                $today[] = [
                    'date' => $record['date'],
                    'title' => 'Time Out: '.date('h:i A', strtotime($record['timeout']))
                ];
            }
        }
        
        return $today;
    }
    
    public static function checkTimeLogs($date, $idacct, $type = null) {           
        $timelogs = self::select(
                'timesheet.idacct',
                'timesheet.day',
                'timesheet.date',
                'timesheet.date_in',
                'timesheet.date_out',
                'timesheet.timein',
                'timesheet.timeout',
                'shift.stime',
                'shift.ftime',
                'shift.break',
                'shift.reghrs'
            )
            ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id')
            ->where('timesheet.idacct', $idacct)->where('timesheet.date', $date)
            ->first();
        
        if($timelogs){

            if($type === 'aa'){
                $logs['timelogs'] = !empty($timelogs['timein']) && !empty($timelogs['timeout']) ? true : false;
            }

            if($type === 'ot'){
                $logs['timelogs'] = empty($timelogs['timein']) || empty($timelogs['timeout']) ? true : false;
                
                if((isset($timelogs['timeout']) && $timelogs['timeout'])){
                    $plannedTime = strtotime($timelogs['timeout']);
                    $actualTime = strtotime($timelogs['ftime']);
                    
                    $overtimeSeconds = $plannedTime - $actualTime;
                    $overtimeHours = (int)($overtimeSeconds / 3600);
                    
                    if($overtimeHours == 0){
                        $logs['plahrs'] = true;
                    }else{
                        $logs['plahrs'] = false;
                    }
                };

            }
            
            $logsdata = array(
                'logs' =>  $logs ?? [],
                'timelogs' => $timelogs
            );
        }
        
        return $logsdata ?? [];
    }
    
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

        $timelogs = self::where('idacct', $employees[0]->id)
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

            // Calculate actual hours worked
            if (!empty($schedule['stime']) && !empty($schedule['ftime']) && !empty($timelog->timein) && !empty($timelog->timeout)) {
                // night premium calculation
                $stime   = Carbon::parse($timelog->date_in . ' ' . $schedule['stime']);
                $ftime   = Carbon::parse($timelog->date_out . ' ' . $schedule['ftime']);
                $timein  = Carbon::parse($timelog->date_in . ' ' . $timelog->timein);
                $timeout = Carbon::parse($timelog->date_out . ' ' . $timelog->timeout);
                $npstime = Carbon::parse($timelog->date_in. ' ' . '22:00:00');
                $npftime = Carbon::parse($timelog->date_out. ' ' . '06:00:00');
                
                $effectiveTimeIn = max($stime, $timein);
                $acthrs = self::calculateHrs($effectiveTimeIn, $timeout);
                $whrs = self::calculateHrs($effectiveTimeIn, $ftime);
                
                if($timeout->gt($ftime)) {
                    $excess = self::calculateHrs($ftime, $timeout);
                }

                if ($stime->lt($timein)) {
                    $late = self::calculateHrs($schedule['stime'], $timein);
                }
                
                if ($timeout->lt($ftime)) {
                    Log::debug('UT Calculation: Timeout is before Shift End', [$ftime, $timeout]);
                    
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

                if ($timelog && $schedule) {
                    $npHours = self::calculateNightPremium($stime, $ftime, $timein, $timeout, $npstime, $npftime);
                }
            }
            
            Log::error('test');

            $days[] = [
                'day' => $carbonDate->format('D, M j'),
                'status' => $status,
                'timein' => !empty($timelog->timein) ? Carbon::parse($timelog->timein)->format('h:i A') : null,
                'timeout' => !empty($timelog->timeout) ? Carbon::parse($timelog->timeout)->format('h:i A') : null,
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
            // Case 1: Shift fully covers night premium range
            if ($timein->lte($stime) && $timeout->gte($ftime)) {
                $hours = self::calculateHrs($npstime, $npftime);
            } elseif ($timein->gt($stime) && $timeout->gte($ftime)) {
                $hours = ($timein->gte($npstime)) ? self::calculateHrs($timein, $npftime) : self::calculateHrs($npstime, $npftime);
            } elseif ($timein->lte($stime) && $timeout->lt($ftime)) {
                Log::debug('Night Premium Calculation: Time In is before Shift Start and Time Out is before Shift End');
                
                $hours = ($timeout->lte($npftime))
                    ? self::calculateHrs($npstime, $timeout)
                    : self::calculateHrs($npstime, $npftime);
            } elseif ($timein->gt($stime) && $timeout->lt($ftime)) {
                if ($timein->gte($npstime) && $timeout->lte($npftime)) {
                    $hours = self::calculateHrs($timein, $timeout);
                } elseif ($timein->gte($npstime) && $timeout->gt($npftime)) {
                    $hours = self::calculateHrs($timein, $npftime);
                } elseif ($timein->lt($npstime) && $timeout->lte($npftime)) {
                    $hours = self::calculateHrs($npstime, $timeout);
                } else {
                    $hours = self::calculateHrs($npstime, $npftime);
                }
            }
        } elseif ($stime->gt($npstime) && $ftime->gte($npftime)) {
            // Case 2: Shift starts after night premium start
            if ($timein->lte($stime) && $timeout->gte($ftime)) {
                $hours = self::calculateHrs($stime, $npftime);
            } elseif ($timein->gt($stime) && $timeout->gte($ftime)) {
                $hours = self::calculateHrs($timein, $npftime);
            } elseif ($timein->lte($stime) && $timeout->lt($ftime)) {
                $hours = ($timeout->lte($npftime))
                    ? self::calculateHrs($stime, $timeout)
                    : self::calculateHrs($stime, $npftime);
            } elseif ($timein->gt($stime) && $timeout->lt($ftime)) {
                $hours = ($timeout->lte($npftime))
                    ? self::calculateHrs($timein, $timeout)
                    : self::calculateHrs($timein, $npftime);
            }

        } elseif ($stime->lte($npstime) && $ftime->lt($npftime)) {
            // Case 3: Shift ends before night premium ends
            if ($timein->lte($stime) && $timeout->gte($ftime)) {
                $hours = self::calculateHrs($npstime, $ftime);
            } elseif ($timein->gt($stime) && $timeout->gte($ftime)) {
                $hours = ($timein->gte($npstime))
                    ? self::calculateHrs($timein, $ftime)
                    : self::calculateHrs($npstime, $ftime);
            } elseif ($timein->lte($stime) && $timeout->lt($ftime)) {
                $hours = self::calculateHrs($npstime, $timeout);
            } elseif ($timein->gt($stime) && $timeout->lt($ftime)) {
                $hours = ($timein->gte($npstime))
                    ? self::calculateHrs($timein, $timeout)
                    : self::calculateHrs($npstime, $timeout);
            }

        } elseif ($stime->gt($npstime) && $ftime->lt($npftime)) {
            // Case 4: Shift fully inside night premium window
            if ($timein->lte($stime) && $timeout->gte($ftime)) {
                $hours = self::calculateHrs($stime, $ftime);
            } elseif ($timein->gt($stime) && $timeout->gte($ftime)) {
                $hours = self::calculateHrs($timein, $ftime);
            } elseif ($timein->lte($stime) && $timeout->lt($ftime)) {
                $hours = self::calculateHrs($stime, $timeout);
            } elseif ($timein->gt($stime) && $timeout->lt($ftime)) {
                $hours = self::calculateHrs($timein, $timeout);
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
            'decimal' => number_format($totalMinutes / 60, 2),
        ];
    }
    
    private static function convertDecimalToHrs($decimalHours) {
        $hours = floor($decimalHours);
        $minutes = round(($decimalHours - $hours) * 60);
        return sprintf('%02d:%02d', $hours, $minutes);
    }
    
}
