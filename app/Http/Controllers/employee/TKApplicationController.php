<?php

namespace App\Http\Controllers\employee;

use DateTime;
use DatePeriod;
use DateInterval;
use App\Models\Holiday;
use App\Models\PayPeriod;
use App\Models\AccountJob;
use Illuminate\Http\Request;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Http\Controllers\Controller;
use App\Models\AppOvertime;
use Illuminate\Support\Facades\Auth;

class TKApplicationController extends Controller
{
    public function index(Request $request)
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
            $bgColor = $holidayFlag == 1 ? 'rgba(241,0,117,.25)' : ($isRestday ? 'rgba(1,104,250,.15)' : 'rgba(91,71,251,.2)');
            $borderColor = $holidayFlag == 1 ? '#f10075' : ($isRestday ? '#00cccc' : '#5b47fb');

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
        
        $data = array(
            'schedule' => $calendar ?? [],
            'application' => $this->getApplication($request->application),
        );

        return response()->json($data);
    }

    public function getApplication($type)
    {
        $applications = [];

        // Helper function to process records
        $processRecords = function ($records, $title, $backgroundColor, $borderColor) {
            return $records->map(function ($record) use ($title, $backgroundColor, $borderColor) {
                $icon = $record->status == 1 ? 'text-success' : ($record->status == 2 ? 'text-danger' : 'text-warning');
                
                if($title === 'Overtime') {
                    $start = $record->date_from;
                    $end = $record->date_to;
                }else{
                    $start = $record->date;
                    $end = $record->date;  
                }

                return [
                    'title' => $title,
                    'start' => $start,
                    'end' => $end,
                    'backgroundColor' => $backgroundColor,
                    'borderColor' => $borderColor,
                    'extendedProps' => [
                        'isApplication' => true,
                        'icon' => '<span class="icon-xs mdi mdi-circle ' . $icon . ' me-1"></span>',
                    ]
                ];
            })->toArray();
        };

        if ($type === 'cs' || $type === null) {
            $changeShift = AppChangeShift::where('idacct', Auth::id())->get();
            $applications = array_merge(
                $applications,
                $processRecords($changeShift, 'Change Shift', 'rgba(253,126,20,.25)', '#fd7e14')
            );
        }

        if ($type === 'aa' || $type === null) {
            $adjustment = AppAdjustment::where('idacct', Auth::id())->get();
            $applications = array_merge(
                $applications,
                $processRecords($adjustment, 'Attendance Adjustment', 'rgba(16,183,89,.25)', '#10b759')
            );
        }
        
        if ($type === 'ot' || $type === null) {
            $overtime = AppOvertime::where('idacct', Auth::id())->get();
            $applications = array_merge(
                $applications,
                $processRecords($overtime, 'Overtime', 'rgba(91,71,251,.2', '#b77fdd')
            );
        }

        return $applications;
    }
}
