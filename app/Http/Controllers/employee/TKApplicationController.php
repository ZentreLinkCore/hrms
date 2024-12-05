<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\AccountJob;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppOvertime;
use App\Models\Holiday;
use App\Models\PayPeriod;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TKApplicationController extends Controller
{
    public function index(Request $request) {   
        $calendarDates = array(
            'startDate' => '2023-01-01',
            'endDate' => '2026-01-01',
        );

        $shift = GlobalController::getFilterShift();
        $options = array(
            'shift' => $shift,
        );
        
        $data = array(
            'schedule' => $this->calendarEvents($calendarDates) ?? [],
            'application' => $this->getApplication($request->application),
            'options' => $options,
        );

        return response()->json($data);
    }

    public function generate_schedule(Request $request) {
        $params = $request->date;

        $calendarEvents = $this->calendarEvents($params);

        $payperiod = PayPeriod::current_payperiod();

        if ($request->type === 'cs'){
            $item_cs = [];
            foreach($calendarEvents as $cs){
                $item_cs[] = array(
                    'idpayperiod'   => $payperiod['id'],
                    'oldshift'      => $cs['idshift'],
                    'title'         => $cs['title'],
                    'start'         => $cs['start'],
                    'end'           => $cs['end'],
                );
            };

            $response = array(
                'type' => $request->type,
                'generated_events' => $item_cs,
            );
        }

        return response()->json($response, 200);
    }

    public function submit_application(Request $request){
        $items = $request->data;

        if($request->type == 'cs' && isset($request->type)){
            DB::transaction(function () use ($request, $items) {
                $ctr=1;
                foreach($items as $item){
                    $docnumber = "CS".Auth::id().strtotime(now()).$ctr;
                    $ctr++;

                    AppChangeShift::create([
                        'docnumber' => $docnumber,
                        'idacct' => Auth::id(),
                        'oldshiftid' => $item['oldshift'] ?? 0,
                        'newshiftid' => $item['newshift'] ?? 0,
                        'date' => $item['start'] ?? null,
                        'remarks' => $request->remarks ?? null,
                        'idpayperiod' => $item['idpayperiod'] ?? 0,
                    ]);
                }
            });

            $response = array(
                'message' => 'Change Shift Application Submitted Successfully',
            );
        }

        return response()->json($response, 200);
    }

    private function getApplication($type) {
        $applications = [];

        // Helper function to process records
        $processRecords = function ($records, $title, $backgroundColor, $type) {
            return $records->map(function ($record) use ($title, $backgroundColor, $type) {
                $icon = $record->status == 1 ? 'text-success' : ($record->status == 2 ? 'text-danger' : 'text-warning');
                
                if(in_array($type, ['ot', 'obt'])) {
                    $start = $record->date_from;
                    $end = $record->date_to;
                }else{
                    $start = $end = $record->date;
                }

                return [
                    'title' => $title,
                    'start' => $start,
                    'end' => $end,
                    'backgroundColor' => $backgroundColor,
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
                $processRecords($changeShift, 'Change Shift', '#40e0d0', 'cs')
            );
        }

        if ($type === 'aa' || $type === null) {
            $adjustment = AppAdjustment::where('idacct', Auth::id())->get();
            $applications = array_merge(
                $applications,
                $processRecords($adjustment, 'Attendance Adjustment', '#8a2be2', 'aa')
            );
        }
        
        if ($type === 'ot' || $type === null) {
            $overtime = AppOvertime::where('idacct', Auth::id())->get();
            $applications = array_merge(
                $applications,
                $processRecords($overtime, 'Overtime', '#8d6e63', 'ot')
            );
        }

        if ($type === 'obt' || $type === null) {
            $obt = AppOfficialBusinessTrip::where('idacct', Auth::id())->get();
            $applications = array_merge(
                $applications,
                $processRecords($obt, 'Official Business Trip', '#00bbf0', 'obt')
            );
        }

        return $applications;
    }

    private function calendarEvents($calendarDates) {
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

        $startDate = new DateTime($calendarDates['startDate']);
        $endDate = new DateTime($calendarDates['endDate']);
        $endDate->modify('+1 day');
        $dateArray = iterator_to_array(new DatePeriod($startDate, new DateInterval('P1D'), $endDate));

        $holidays = Holiday::whereBetween('holidays.date', [$calendarDates['startDate'], $calendarDates['endDate']])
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

        $calendar = array_map(function ($date) use ($sched, $holidays, $shiftSched) {
            $formattedDate = $date->format('Y-m-d');
            $dayOfWeek = $date->format('l');
            $holidayType = $holidays[$formattedDate]['type'] ?? null;
            $holidayName = $holidays[$formattedDate]['name'] ?? null;
            $holidayFlag = $holidays[$formattedDate]['flag'] ?? 0;
            $isRestday = $sched[$dayOfWeek] === 'Restday';
            $bgColor = $holidayFlag == 1 ? '#f10075' : ($isRestday ? '#008080' : '#ea6f4e');

            return [
                'idshift' => $shiftSched['id'] ?? 0,
                'title' => $holidayType ?? $sched[$dayOfWeek],
                'start' => $formattedDate,
                'end' => $formattedDate,
                'description' => $holidayName,
                'h_flag' => $holidayFlag,
                'backgroundColor' => $bgColor,
            ];
        }, $dateArray);

        return $calendar;
    }
}
