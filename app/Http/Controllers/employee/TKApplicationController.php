<?php

namespace App\Http\Controllers\employee;

use App\Models\AccountJob;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\Auth;
use DateTime;
use DatePeriod;
use DateInterval;

class TKApplicationController extends Controller
{
    public function index()
    {
        $shiftSched = AccountJob::where('idacct', Auth::id())
            ->select('shift.*')
            ->leftJoin('shift', 'accountjob.wshift', '=', 'shift.id')
            ->first();

        $defaultSchedule = array_fill_keys(
            ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 
            'Restday'
        );

        $sched = $shiftSched ? array_merge($defaultSchedule, [
            'Monday' => $shiftSched->shiftmon == 1 ? $shiftSched->type : 'Restday',
            'Tuesday' => $shiftSched->shifttue == 1 ? $shiftSched->type : 'Restday',
            'Wednesday' => $shiftSched->shiftwed == 1 ? $shiftSched->type : 'Restday',
            'Thursday' => $shiftSched->shiftthu == 1 ? $shiftSched->type : 'Restday',
            'Friday' => $shiftSched->shiftfri == 1 ? $shiftSched->type : 'Restday',
            'Saturday' => $shiftSched->shiftsat == 1 ? $shiftSched->type : 'Restday',
            'Sunday' => $shiftSched->shiftsun == 1 ? $shiftSched->type : 'Restday',
        ]) : $defaultSchedule;

        $startDate = new DateTime('2023-01-01');
        $endDate = new DateTime('2026-01-01');
        $dateArray = iterator_to_array(new DatePeriod($startDate, new DateInterval('P1D'), $endDate));

        $holidays = Holiday::whereBetween('holidays.date', ['2023-01-01', '2026-01-01'])
            ->leftJoin('holiday_type', 'holidays.idtype', '=', 'holiday_type.id')
            ->select('holidays.date', 'holiday_type.type', 'holidays.name')
            ->get()
            ->mapWithKeys(function ($holiday) {
                return [
                    $holiday->date => [
                        'type' => $holiday->type,
                        'name' => $holiday->name,
                        'flag' => 1,
                    ]
                ];
            });

        $calendar = array_map(function ($date) use ($sched, $holidays) {
            $formattedDate = $date->format('Y-m-d');
            $dayOfWeek = $date->format('l');
            $holidayType = $holidays[$formattedDate]['type'] ?? null;
            $holidayName = $holidays[$formattedDate]['name'] ?? null;
            $holidayFlag = $holidays[$formattedDate]['flag'] ?? 0;
            $isRestday = $sched[$dayOfWeek] === 'Restday';
            $bgColor = $holidayFlag == 1 ? 'rgba(241,0,117,.25)' : ($isRestday ? 'rgba(1,104,250,.15)' : 'rgba(253,126,20,.25)');
            $borderColor = $holidayFlag == 1 ? '#f10075' : ($isRestday ? '#00cccc' : '#fd7e14');

            return [
                'title' => $holidayType ?? $sched[$dayOfWeek],
                'start' => $formattedDate,
                'end' => $formattedDate,
                'description' => $holidayName,
                'h_flag' => $holidayFlag,
                'backgroundColor' => $bgColor,
                'borderColor' => $borderColor,
            ];
        }, $dateArray);

        return response()->json($calendar);
    }
}
