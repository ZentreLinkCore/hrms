<?php

namespace App\Http\Controllers\tk;

use Carbon\Carbon;
use App\Models\Shift;
use App\Models\Holiday;
use App\Models\PayPeriod;
use App\Models\Timesheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;

class TimesheetController extends Controller
{
    public function index(Request $request)
    {
        $req = $request->all();
        $cutoff_period = PayPeriod::current_payperiod($req);

        if (!$cutoff_period) {
            return response()->json(['message' => 'No cutoff period found'], 404);
        }

        $period = [
            'id' => $cutoff_period->id,
            'period_start' => $cutoff_period->period_start,
            'period_end' => $cutoff_period->period_end,
        ];
        
        $employees = DB::table('vw_accounts_details')->select(
            'id', 'empid', 'fullname', 'fname', 'lname', 'mname', 'profile', 'pos_id'
        )->where('status', 1)->get();
        
        
        if(!empty($employees)) {
            $positions = GlobalController::getFilterPosition();
            $employees = $employees->map(function ($employee) use ($positions) {
                if (isset($employee->pos_id)) {
                    $values = array_column($positions, 'id');
                    $index = array_search($employee->pos_id, $values);
                    $employee->position = $positions[$index]['text'];
                }
                return $employee;
            });
        }
        
        $timesheets = $this->timesheet_details($period, $employees);

        return response()->json([
            'period' => $period,
            'employees' => $employees ?? [],
            'timesheets' => $timesheets ?? [],
        ], 200);
    }

    public function timesheet_details($period, $employees)
    {   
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
            $checkTimelogs = $timelogs->get($date);
            $formattedDate = Carbon::parse($date)->format('Y-m-d');
            $dayOfWeek = Carbon::parse($date)->format('l');
            $isHoliday = $holidays[$formattedDate]['flag'] ?? 0;
            $reghrs = $sched[$dayOfWeek]['reghrs'];
            $whrs = $this->calculateHrs($sched[$dayOfWeek]['stime'], $sched[$dayOfWeek]['ftime']) ?? [];
            $late = [
                'hhmm' => '00:00',
                'decimal' => '0.00',
            ];
            if ($checkTimelogs && isset($checkTimelogs['timein'])) {
                $late = $this->calculateHrs( '07:11:00', '07:00:00', true);
            }
            
            if(isset($checkTimelogs['date_in']) && isset($checkTimelogs['date_out']) && $sched[$dayOfWeek]['type'] !== 'Restday') {
                $status = 'W';
            } else if ($sched[$dayOfWeek]['type'] === 'Restday') {
                $status = 'N';
            } else if ($isHoliday){
                $status = 'H';
            } else {
                $status = 'A';
            }
            
            $acthrs = [
                'hhmm' => '00:00',
                'decimal' => '0.00',
            ];
            
            if (isset($checkTimelogs['timein']) && isset($checkTimelogs['timeout']) && $checkTimelogs['timein'] && $checkTimelogs['timeout']) {
                $acthrs = $this->calculateHrs($checkTimelogs['timein'], $checkTimelogs['timeout']);
            }
            
            $excess = [
                'hhmm' => '00:00',
                'decimal' => '0.00',
            ];
            
            if (!empty($acthrs) && !empty($whrs)) {
                $diffDecimal = $acthrs['decimal'] - $whrs['decimal'];
                $diffDecimal = ($diffDecimal >= 0) ? number_format($diffDecimal, 2) : '0.00';

                $time1 = Carbon::createFromFormat('H:i', $whrs['hhmm']);
                $time2 = Carbon::createFromFormat('H:i', $acthrs['hhmm']);

                $diffTime = ($time2->greaterThan($time1))
                    ? $time2->diff($time1)->format('%H:%I')
                    : '00:00';

                $excess = [
                    'hhmm' => $diffTime,
                    'decimal' => $diffDecimal,
                ];
            }
            
            $days[] = [
                'day' => Carbon::parse($date)->format('D, M j'),
                'status' => $status,
                'timein' => isset($checkTimelogs['timein']) && $checkTimelogs['timein'] ? Carbon::parse($checkTimelogs['timein'])->format('h:i A') : 0,
                'timeout' => isset($checkTimelogs['timeout']) && $checkTimelogs['timeout'] ? Carbon::parse($checkTimelogs['timeout'])->format('h:i A') : 0,
                'datein' => $checkTimelogs['date_in'] ?? null,
                'dateout' => $checkTimelogs['date_out'] ?? null,
                'reghrs' => $reghrs,
                'acthrs' => $acthrs,
                'whrs' => $whrs,
                'excess' => $excess,
                'late' => $late,
            ];
        }

        return $days;
    }
    
    private function calculateHrs($time1, $time2, $subtract = false) {
        if (empty($time1) || empty($time2)) {
            return [
                'hhmm' => '00:00',
                'decimal' => '0.00',
            ];
        }

        $time1 = Carbon::parse($time1);
        $time2 = Carbon::parse($time2);

        if (!$subtract) {
            $totalMinutes = abs($time1->diffInMinutes($time2));
        } else {
            // Only return positive late time, else return 0
            if ($time2->greaterThan($time1)) {
                $totalMinutes = $time2->diffInMinutes($time1);
            } else {
                $totalMinutes = 0;
            }
        }

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        return [
            'hhmm' => sprintf('%02d:%02d', max(0, $hours), max(0, $minutes)),
            'decimal' => number_format(max(0, $totalMinutes / 60), 2),
        ];
    }


}
