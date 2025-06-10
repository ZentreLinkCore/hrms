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
            
            if(isset($checkTimelogs['date_in']) && isset($checkTimelogs['date_out']) && $sched[$dayOfWeek]['type'] !== 'Restday') {
                $status = 'W';
            } else if ($sched[$dayOfWeek]['type'] === 'Restday') {
                $status = 'N';
            } else if ($isHoliday){
                $status = 'H';
            } else {
                $status = 'A';
            }
            $wrkhrs = 0;
            if (
                isset($checkTimelogs['timein']) && isset($checkTimelogs['timeout']) &&
                $checkTimelogs['timein'] && $checkTimelogs['timeout']
            ) {
                $timeIn = Carbon::parse($checkTimelogs['timein']);
                $timeOut = Carbon::parse($checkTimelogs['timeout']);

                // If timeout is less than timein, assume timeout is on the next day
                if ($timeOut->lessThan($timeIn)) {
                    $timeOut->addDay();
                }

                $wrkhrs = number_format($timeOut->diffInMinutes($timeIn) / 60, 2, '.', '');
            }
            
            
            $days[] = [
                'day' => Carbon::parse($date)->format('D, M j'),
                'status' => $status,
                'timein' => isset($checkTimelogs['timein']) && $checkTimelogs['timein'] ? Carbon::parse($checkTimelogs['timein'])->format('h:i A') : 0,
                'timeout' => isset($checkTimelogs['timeout']) && $checkTimelogs['timeout'] ? Carbon::parse($checkTimelogs['timeout'])->format('h:i A') : 0,
                'datein' => $checkTimelogs['date_in'] ?? null,
                'dateout' => $checkTimelogs['date_out'] ?? null,
                'wrkhrs' => $wrkhrs,
            ];
        }

        return $days;
    }
}
