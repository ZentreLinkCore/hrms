<?php

namespace App\Http\Controllers\employee;

use PDO;
use DateTime;
use DatePeriod;
use DateInterval;
use App\Models\Shift;
use App\Models\Holiday;
use App\Models\AppLeave;
use App\Models\PayPeriod;
use App\Models\Timesheet;
use App\Models\AccountJob;
use App\Models\AppOvertime;
use Illuminate\Http\Request;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Models\ApproverMatrix;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Domain\Handlers\HandleGlobal;
use App\Domain\Handlers\Shift\HandleShiftSchedule;
use App\Models\AppOfficialBusinessTrip;
use Illuminate\Support\Facades\Validator;
use Barryvdh\Debugbar\Twig\Extension\Dump;
use App\Domain\Queries\Leave\HandleLeavesQuery;
use App\Domain\Queries\Holiday\HandleHolidayQuery;
use App\Domain\Queries\Overtime\HandleOvertimeQuery;
use App\Domain\Handlers\Timesheet\HandleTimesheetLogs;
use App\Domain\Queries\ChangeShift\HandleChangeShiftQuery;
use App\Domain\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Domain\Queries\OfficialBusinessTrip\HandleOfficialBusinessTripQuery;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Models\AccountDetailVW;
use App\Domain\Handlers\AccountLeave\HandleAccountLeave;
use App\Domain\Handlers\ApplicationStatus\HandleApplicationStatus;

class TKApplicationController extends Controller
{
    public function index() {   
        $calendarDates = array(
            'startDate' => '2023-01-01',
            'endDate' => '2033-01-01',
        );

        $shift = HandleGlobal::getFilterShift();
        $options = array(
            'shift' => $shift,
        );
        
        $data = array(
            'schedule' => $this->calendarEvents($calendarDates) ?? [],
            'application' => $this->getApplication(),
            'options' => $options,
            'app_stat' => $this->appStatus(),
            'leaves' => HandleAccountLeave::getLeaves(Auth::id()),
            'holidays' => HandleHolidayQuery::getHolidaysOfTheMonth(),
            'cutoff_period' => HandlePayPeriodQuery::current_payperiod(),
            'application_status' => HandleApplicationStatus::getApplicationStatus(Auth::id()),
        );

        return response()->json($data);
    }

    public function leave_page(Request $request){
        return response()->json([
            'leaves' => HandleAccountLeave::getLeaves(Auth::id(), $request['page']),
        ]);
    }
    
    public function view_application(Request $request){
        $data = [];
        
        if($request->type == 'cs'){            
            $data = HandleChangeShiftQuery::getShiftByCutoff(Auth::id(), $request['cutoff'], true);
            if(isset($request->app_id) && $request->app_id){
                $data['app_details'] = HandleChangeShiftQuery::getShiftDetails($request->app_id);
            }
        }
        
        if($request->type == 'aa'){
            $data = HandleAttendanceAdjustmentQuery::getAdjustmentByCutoff(Auth::id(), $request['cutoff'], true);
            if(isset($request->app_id) && $request->app_id){
                $data['app_details'] = HandleAttendanceAdjustmentQuery::getAdjustmentDetails($request->app_id);
            }
        }
        
        if($request->type == 'ot'){            
            $data = HandleOvertimeQuery::getOvertimeByCutoff(Auth::id(), $request['cutoff'], true);
            if(isset($request->app_id) && $request->app_id){
                $data['app_details'] = HandleOvertimeQuery::getOvertimeDetails($request->app_id);
            }
        }
        
        if($request->type == 'obt'){            
            $data = HandleOfficialBusinessTripQuery::getOBTByCutoff(Auth::id(), $request['cutoff'], true);
            if(isset($request->app_id) && $request->app_id){
                $data['app_details'] = HandleOfficialBusinessTripQuery::getOBTDetails($request->app_id);
            }
        }
        
        if($request->type == 'leave'){            
            $data = HandleLeavesQuery::getLeaveByCutoff(Auth::id(), $request['cutoff'], true);
            if(isset($request->app_id) && $request->app_id){
                $data['app_details'] = HandleLeavesQuery::getLeaveDetails($request->app_id);
            }
        }
        
        $data['account_details'] = AccountDetailVW::select('profile', 'empid', 'fullname', 'email', 'pos_id', 'contact_number', 'gender', 'status')
                  ->where('id', Auth::id())->first();
                  
        $positions = HandleGlobal::getFilterPosition();
        if (isset($data['account_details']->pos_id) && $data['account_details']->pos_id) {
            $values = array_column($positions, 'id');
            $index = array_search($data['account_details']->pos_id, $values);
            $data['account_details']->position = $positions[$index]['text'];
            unset($data['account_details']->pos_id);
        }
        
        return response()->json($data);
    }
    
    public function applicationDetails(Request $request){
        $res = $request->all();
        $data = [];
        
        if($res['type'] == 'cs'){            
            $data = HandleChangeShiftQuery::getShiftDetails($res['app_id']);
        }
        
        if($res['type'] == 'aa'){
            $data = HandleAttendanceAdjustmentQuery::getAdjustmentDetails($res['app_id']);
        }
        
        if($res['type'] == 'ot'){            
            $data = HandleOvertimeQuery::getOvertimeDetails($res['app_id']);
        }
        
        if($res['type'] == 'obt'){            
            $data = HandleOfficialBusinessTripQuery::getOBTDetails($res['app_id']);
        }
        
        if($res['type'] == 'leave'){
            $data = HandleLeavesQuery::getLeaveDetails($res['app_id']);
        }
        
        return response()->json($data);
    }

    public function generate_schedule(Request $request) {
        $params = $request->date;

        $calendarEvents = $this->calendarEvents($params);

        $payperiod = HandlePayPeriodQuery::current_payperiod();

        if($request->type === 'cs'){
            $events = $this->changeShiftApp($calendarEvents, $payperiod);
        }
        
        if($request->type === 'aa'){
            $events = $this->attendanceAdjustmentApp($calendarEvents, $payperiod, $request);
        }
        
        if($request->type === 'obt'){
            $events = $this->obtApp($calendarEvents, $payperiod);
        }
        
        if($request->type === 'ot'){
            $events = $this->overtimeApp($calendarEvents, $payperiod, $request);
            if(!empty($events['status'])){
                return response()->json([
                    'message' => $events['message'],
                ], 400);
                
            }
        }

        if($request->type === 'leave'){
            $events = $this->leaveApp($calendarEvents, $payperiod, $request);
        }

        $response = array(
            'type' => $request->type,
            'generated_events' => $events,
        );

        // Include shift options for change shift applications
        if($request->type === 'cs'){
            $response['shifts'] = HandleGlobal::getFilterShift();
        }

        return response()->json($response, 200);
    }

    public function submit_application(Request $request){        
        // Decode JSON strings if sent via FormData
        $items = is_string($request->data) ? json_decode($request->data, true) : $request->data;
        $additional = is_string($request->additional) ? json_decode($request->additional, true) : $request->additional;
        $userdetails = AccountDetailVW::where('id', Auth::id())->first();
        $response = [];
        
        $getApprovers = ApproverMatrix::getApprovers($userdetails);        
        if (empty($getApprovers) || empty($getApprovers->approverList)) {
            return response()->json([
            'message' => 'No approvers configured for your account. Please contact HR.',
            ], 400);
        }

        $approverList = $getApprovers->approverList->map(function ($item) {
            if (isset($item['sub_approver']) && $item['sub_approver'] instanceof Collection) {
                $item['sub_approver'] = $item['sub_approver']->values()->all();
            }
            return $item;
        })->toArray();
        
        if($additional['type'] == 'cs' && isset($additional['type'])){
            foreach ($items as $item) {
                $exists = AppChangeShift::where('idacct', Auth::id())
                    ->where('date', $item['start'] ?? null)
                    ->whereIn('status', [0, 1])
                    ->exists();
        
                if ($exists) {
                    return response()->json([
                        'message' => 'Change shift request already exists for this date.',
                    ], 409);
                }
            }
            
            $app_details = DB::transaction(function () use ($additional, $items, $approverList) {
                $ctr=1;
                foreach($items as $item){
                    $docnumber = "CS".Auth::id().strtotime(now()).$ctr;
                    $ctr++;
                    
                    $exists = AppChangeShift::where('idacct', Auth::id())
                        ->where('date', $item['start'] ?? null)
                        ->whereIn('status', [0,1])
                        ->exists();
                    
                    if($exists){                        
                        return response()->json([
                            'message' => 'Change shift request already exists for this date.',
                        ], 409);
                    }

                    if (!$exists) {
                        $saveShift = AppChangeShift::create([
                            'docnumber' => $docnumber,
                            'idacct' => Auth::id(),
                            'oldshiftid' => $item['oldshift'] ?? 0,
                            'newshiftid' => $item['newshift'] ?? 0,
                            'date' => $item['start'] ?? null,
                            'remarks' => $additional['remarks'] ?? null,
                            'idpayperiod' => $item['idpayperiod'] ?? 0,
                            'approvers' => json_encode($approverList),
                        ]);

                        if($saveShift){
                            $details = HandleChangeShiftQuery::getShiftDetails($saveShift->id);
                        }
                    }
                }
                return $details;
            });

            $response = array(
                'message' => 'Change shift request submitted successfully.',
                'details' => $app_details ?? array()
            );
        }

        if($additional['type'] == 'aa' && isset($additional['type'])){
            foreach ($items as $item) {
                $exists = AppAdjustment::where('idacct', Auth::id())
                    ->where('date', $item['start'] ?? null)
                    ->whereIn('status', [0, 1])
                    ->exists();
        
                if ($exists) {
                    return response()->json([
                        'message' => 'Attendance adjustment already exists for this date. Cancel existing request first.',
                    ], 409);
                }
            }
            
            $app_details = DB::transaction(function () use ($request, $additional, $items, $approverList) {
                $ctr = 1;
        
                foreach ($items as $index => $item) {
                    $docnumber = "AA" . Auth::id() . strtotime(now()) . $ctr;
                    $ctr++;

                    $timein = date('H:i:s', strtotime($item['timein']));
                    $timeout = date('H:i:s', strtotime($item['timeout']));
        
                    $adjustment = AppAdjustment::create([
                        'docnumber' => $docnumber,
                        'idacct' => Auth::id(),
                        'idshift' => $item['idshift'] ?? 0,
                        'date' => $item['start'] ?? null,
                        'stime' => $timein ?? null,
                        'etime' => $timeout ?? null,
                        'hrs' => $item['hrs'] ?? 0.00,
                        'remarks' => $additional['remarks'] ?? null,
                        'idpayperiod' => $item['idpayperiod'] ?? 0,
                        'approvers' => json_encode($approverList),
                    ]);
                    
                    if(isset($adjustment) && $adjustment){
                        $details = HandleAttendanceAdjustmentQuery::getAdjustmentDetails($adjustment->id);
                        if ($request->hasFile("file")) {
                            $file = $request->file("file");
                            $this->uploadFile($adjustment, $file, 'aa');
                        }
                    }
                }
                return $details;
            });

            $response = array(
                'message' => 'Attendance adjustment submitted successfully.',
                'details' => $app_details ?? array()
            );
        }
        
        if($additional['type'] == 'ot' && isset($additional['type'])){
            $exists = AppOvertime::where('idacct', Auth::id())
                ->where('date_from', $items['dfrom'] ?? null)
                ->whereIn('status', [0, 1])
                ->exists();
    
            if ($exists) {
                return response()->json([
                    'message' => 'Overtime request already exists for this date.',
                ], 409);
            }
            
            $getTimeLogs = HandleTimesheetLogs::checkTimeLogs($items['dfrom'], Auth::id(), 'ot');
            if(empty($getTimeLogs) || !$getTimeLogs['timelogs']){
                $getTimeLogs['timelogs'] = HandleAttendanceAdjustmentQuery::checkAdjustmentLogs($items['dfrom'], Auth::id());
            }
            
            if (!$getTimeLogs) {
                return response()->json([
                    'message' => 'No attendance records found. Please log your time first.',
                ], 400);
            }
            
            // Calculate planhrs based on shift ftime and submitted etime
            $planhrs = 0;

            $timein  = $getTimeLogs['timelogs']['timein'] ?? null;
            $timeout = $getTimeLogs['timelogs']['timeout'] ?? null;
            $ftime   = $getTimeLogs['timelogs']['ftime'] ?? null;

            // On Rest Days (idshift = 1, per the employee's roster schedule) there is no
            // "regular" shift portion — the entire worked duration counts as overtime.
            // Relying only on shift.ftime is not enough because the timesheet row's
            // joined shift may still carry a real end time even on a rest day, so we
            // also check the submitted item's roster-derived idshift explicitly.
            $isRestDayOT = (int) ($items['idshift'] ?? 0) === 1;
            $referenceStartTime = ($isRestDayOT || empty($ftime)) ? $timein : $ftime;

            if ($referenceStartTime && $timeout) {
                $shiftEndTime = new DateTime($referenceStartTime);
                $submittedEndTime = new DateTime($timeout);
                
                // If submitted end time is before shift end time, add a day (for overnight shifts)
                if ($submittedEndTime < $shiftEndTime) {
                    $submittedEndTime->modify('+1 day');
                }
                
                $interval = $shiftEndTime->diff($submittedEndTime);
                $planhrs = $interval->h + ($interval->i / 60);
                
                // Round to 2 decimal places
                $planhrs = round($planhrs, 2);
            }
            
            // Validate that planhrs is at least 1 hour
            if ($planhrs < 1) {
                return response()->json([
                    'message' => 'Overtime must be at least 1 hour.',
                ], 400);
            }
            
            $app_details = DB::transaction(function () use ($additional, $items, $approverList, $planhrs) {
                $docnumber = "OT" . Auth::id() . strtotime(now());
    
                $saveOvertime = AppOvertime::create([
                    'docnumber' => $docnumber,
                    'idacct' => Auth::id(),
                    'idshift' => $items['idshift'] ?? 0,
                    'date' => $items['dfrom'] ?? null,
                    'date_from' => $items['dfrom'] ?? null,
                    'date_to' => $items['dto'] ?? null,
                    'stime' => $items['stime'] ?? null,
                    'etime' => $items['etime'] ?? null,
                    'planhrs' => $planhrs,
                    'hrs' => $items['reghrs'] ?? 0.00,
                    'remarks' => $additional['remarks'] ?? null,
                    'idpayperiod' => $items['idpayperiod'] ?? 0,
                    'approvers' => json_encode($approverList),
                ]);

                if($saveOvertime){
                    $details = HandleOvertimeQuery::getOvertimeDetails($saveOvertime->id);
                }

                return $details;
            });

            $response = array(
                'message' => 'Overtime request submitted successfully.',
                'details' => $app_details ?? array()
            );
        }
        
        if($additional['type'] == 'obt' && isset($additional['type'])){
            foreach ($items as $item) {
                $exists = AppOfficialBusinessTrip::where('idacct', Auth::id())
                    ->where('date', $item['start'] ?? null)
                    ->whereIn('status', [0, 1])
                    ->exists();
        
                if ($exists) {
                    return response()->json([
                        'message' => 'Official business trip request already exists for this date.',
                    ], 409);
                }
            }
            $app_details = DB::transaction(function () use ($additional, $items, $approverList) {
                $ctr = 1;
        
                foreach ($items as $index => $item) {
                    $docnumber = "OBT" . Auth::id() . strtotime(now()) . $ctr;
                    $ctr++;
        
                    $saveOfficialBusinessTrip = AppOfficialBusinessTrip::create([
                        'docnumber' => $docnumber,
                        'idacct' => Auth::id(),
                        'idshift' => $item['idshift'] ?? 0,
                        'date' => $item['start'] ?? null,
                        'stime' => $item['stime'] ?? null,
                        'etime' => $item['ftime'] ?? null,
                        'obt_type' => $additional['obt_type'] ?? null,
                        'hrs' => $item['reghrs'] ?? 0,
                        'remarks' => $additional['remarks'] ?? null,
                        'idpayperiod' => $item['idpayperiod'] ?? 0,
                        'approvers' => json_encode($approverList),
                    ]);

                    if(isset($saveOfficialBusinessTrip) && $saveOfficialBusinessTrip){
                        $details = HandleOfficialBusinessTripQuery::getOBTDetails($saveOfficialBusinessTrip->id);
                    }
                }

                return $details;
            });

            $response = array(
                'message' => 'Official business trip submitted successfully.',
                'details' => $app_details ?? array()
            );
        }

        if($additional['type'] == 'leave' && isset($additional['type'])){
            foreach ($items as $item) {
                $exists = AppLeave::where('idacct', Auth::id())
                    ->where('date', $item['start'] ?? null)
                    ->whereIn('status', [0, 1])
                    ->exists();
        
                if ($exists) {
                    return response()->json([
                        'message' => 'Leave application already exists for this date.',
                    ], 409);
                }
            }
            $app_details = DB::transaction(function () use ($request, $additional, $items, $approverList) {
                $ctr = 1;
        
                foreach ($items as $index => $item) {
                    $docnumber = "LV" . Auth::id() . strtotime(now()) . $ctr;
                    $ctr++;
        
                    $leave = AppLeave::create([
                        'docnumber' => $docnumber,
                        'idacct' => Auth::id(),
                        'idleave' => $item['idleave'] ?? 0,
                        'idshift' => $item['idshift'] ?? 0,
                        'date' => $item['start'] ?? null,
                        'idtimeleavetype' => $item['period'] ?? 0,
                        'stime' => $item['stime'] ?? null,
                        'etime' => $item['etime'] ?? null,
                        'hrs' => $item['reghrs'] ?? 0,
                        'days' => $item['days'] ?? 0,
                        'remarks' => $additional['remarks'] ?? null,
                        'idpayperiod' => $item['idpayperiod'] ?? 0,
                        'approvers' => json_encode($approverList),
                    ]);

                    if(isset($leave) && $leave){
                        $details = HandleLeavesQuery::getLeaveDetails($leave->id);
                        if ($request->hasFile("file")) {
                            $file = $request->file("file");
                            $this->uploadFile($leave, $file, 'leave');
                        }
                    }
                }
                return $details;
            });

            $response = array(
                'message' => 'Leave application submitted successfully.',
                'details' => $app_details ?? array()
            );
        }

        return response()->json($response, 200);
    }

    private function getApplication() {
        $applications = [];

        $processRecords = function ($records, $title, $backgroundColor, $type) {
            $records = collect($records);
            return $records->map(function ($record) use ($title, $backgroundColor, $type) {
                if ($type == 'timesheet') {
                    $title = $record['title'];
                    $start = $record['date'];
                    $end = $record['date'];
                                            
                    $extendedProps = array();
                } else {
                    $icon = match ($record->status) {
                        1 => 'text-success',
                        2 => 'text-danger',
                        0 => 'text-warning',
                    };
    
                    if ($type == 'ot') {
                        $start = $record->date_from;
                        $end = $record->date_to;
                    } else {
                        $start = $end = $record->date;
                    }
    
                    $extendedProps = [
                        'id' => $record->id,
                        'docnumber' => $record->docnumber,
                        'remarks' => $record->remarks,
                        'isApplication' => true,
                        'status' => $record->status,
                        'type' => $type,
                        'icon' => '<span class="icon-xs mdi mdi-circle ' . $icon . ' me-1"></span>',
                    ];
    
                    if ($type == 'cs' && isset($record->type) && $record->type) {
                        $extendedProps['newshift'] = $record->type;
                    }
    
                    if ($type == 'leave' && isset($record->type) && $record->type) {
                        $title = $record['type'];
                        $backgroundColor = $record['color'];
                    }
                }

                return [
                    'title' => $title,
                    'start' => $start,
                    'end' => $end,
                    'backgroundColor' => $backgroundColor,
                    'extendedProps' => $extendedProps,
                ];
            })->toArray();
        };

        $changeShift = HandleChangeShiftQuery::app_shift(Auth::id());
        if(isset($changeShift) && $changeShift){
            $applications = array_merge(
                $applications,
                $processRecords($changeShift, 'Change Shift', '#40e0d0', 'cs')
            );
            
        }

        $adjustment = AppAdjustment::where('idacct', Auth::id())->get();
        if(isset($adjustment) && $adjustment){
            $applications = array_merge(
                $applications,
                $processRecords($adjustment, 'Attendance Adjustment', '#8a2be2', 'aa')
            );   
        }

        $overtime = AppOvertime::where('idacct', Auth::id())->get();
        if(isset($overtime) && $overtime){
            $applications = array_merge(
                $applications,
                $processRecords($overtime, 'Overtime', '#8d6e63', 'ot')
            );
        }

        $obtrip = AppOfficialBusinessTrip::where('idacct', Auth::id())->get();
        if(isset($obtrip) && $obtrip){
            $applications = array_merge(
                $applications,
                $processRecords($obtrip, 'Official Business Trip', '#00bbf0', 'obt')
            );
        }

        $leaves = HandleLeavesQuery::app_leave(Auth::id());
        if(isset($leaves) && $leaves){
            $applications = array_merge(
                $applications,
                $processRecords($leaves, 'Leaves', '#ffffff', 'leave')
            );
        }

        $timesheet = HandleTimesheetLogs::getTimeLogs(Auth::id());
        if(isset($timesheet) && $timesheet){
            $timesheet = collect($timesheet);
            $applications = array_merge(
                $applications,
                $processRecords($timesheet, 'Timesheet', '#25a848db', 'timesheet')
            );
        }

        return $applications;
    }

    private function calendarEvents($calendarDates) {
        
        $sched = HandleShiftSchedule::shiftSchedule(Auth::id());

        $startDate = new DateTime($calendarDates['startDate']);
        $endDate = new DateTime($calendarDates['endDate']);
        $endDate->modify('+1 day');
        $dateArray = iterator_to_array(new DatePeriod($startDate, new DateInterval('P1D'), $endDate));

        $holidays = Holiday::getHolidays($calendarDates);

        $calendar = array_map(function ($date) use ($sched, $holidays) {
            $formattedDate = $date->format('Y-m-d');
            $dayOfWeek = $date->format('l');
            $holidayType = $holidays[$formattedDate]['type'] ?? null;
            $holidayName = $holidays[$formattedDate]['name'] ?? null;
            $holidayFlag = $holidays[$formattedDate]['flag'] ?? 0;
            $isRestday = $sched[$dayOfWeek]['type'] === 'Restday';
            $bgColor = $holidayFlag == 1 ? '#e63757' : ($isRestday ? '#008080' : '#ea6f4e');
            $className = $holidayFlag == 1 ? 'bg-danger-subtle' : ($isRestday ? 'bg-success-subtle' : 'bg-warning-subtle');

            return [
                'idshift' => $sched[$dayOfWeek]['id'] ?? 0,
                'title' => $holidayType ?? $sched[$dayOfWeek]['type'],
                'start' => $formattedDate,
                'end' => $formattedDate,
                'description' => $holidayName,
                'h_flag' => $holidayFlag,
                'backgroundColor' => $bgColor,
                'className' => $className,
            ];
        }, $dateArray);

        return $calendar;
    }
    
    private function changeShiftApp($calendar, $period) {
        $cshift = [];
        foreach($calendar as $cs){
            $cshift[] = array(
                'idpayperiod'   => $period['id'],
                'oldshift'      => $cs['idshift'],
                'newshift'      => null,
                'title'         => $cs['title'],
                'start'         => $cs['start'],
                'end'           => $cs['end'],
            );
        };
        
        return $cshift;
    }
    
    private function attendanceAdjustmentApp($calendar, $period) {
        $shiftIds = [];
        $adjustedCalendar = array_map(function ($aa) use (&$shiftIds) {
            $checkApproved = HandleChangeShiftQuery::checkApproved($aa['start'], Auth::id());

            $shiftId = $checkApproved ? $checkApproved['newshiftid'] : $aa['idshift'];
            $shiftIds[] = $shiftId;

            return array_merge($aa, ['computedShiftId' => $shiftId]);
        }, $calendar);

        $shifts = Shift::whereIn('id', $shiftIds)->get()->keyBy('id');

        $attendance = array_map(function ($aa) use ($period, $shifts) {
            $shift = $shifts->get($aa['computedShiftId']);

            return [
                'idpayperiod' => $period['id'],
                'idshift'     => $shift->id ?? null,
                'title'       => $shift->type ?? null,
                'start'       => $aa['start'],
                'end'         => $aa['end'],
                'break'       => $shift->break ?? null,
            ];
        }, $adjustedCalendar);

        return $attendance;
    }
    
    private function obtApp($calendar, $period){        
        $shiftIds = array_column($calendar, 'idshift');
        $shifts = Shift::whereIn('id', $shiftIds)->get()->keyBy('id');
        
        $obtrip = array_map(function ($obt) use ($period, $shifts) {
            $shift = $shifts->get($obt['idshift']);
            
            return [
                'idpayperiod' => $period['id'],
                'idshift'     => $obt['idshift'],
                'title'       => $obt['title'],
                'start'       => $obt['start'],
                'end'         => $obt['end'],
                'stime'       => isset($shift->stime) && $shift->stime ? $shift->stime : 0,
                'ftime'       => isset($shift->ftime) && $shift->ftime ? $shift->ftime : 0,
                'break'       => $shift ? $shift->break : null,
                'breakin'     => $shift->breakin ?? 0,
                'breakout'    => $shift->breakout ?? 0,
                'reghrs'      => $shift->reghrs ?? 0,
            ];
        }, $calendar);
        
        return $obtrip;
    }
    
    private function overtimeApp($calendar, $period, $request){        
        
        $shiftIds = array_column($calendar, 'idshift');
        $shifts = Shift::where('id', $shiftIds[0])->first();

        $checkAAFileApprove = HandleAttendanceAdjustmentQuery::checkApproved($request['date'], Auth::id());

        $account = AccountJob::where('idacct', Auth::id())->first();

        if(isset($checkAAFileApprove) && $checkAAFileApprove){
            $shifts = Shift::where('id', $checkAAFileApprove['idshift'])->first();
            if(($shiftIds[0] != 1)){
                if($account['joblvlid'] < 8 && $calendar[0]['h_flag'] == 1){
                    $stime = $shifts['stime'];
                    $etime = $checkAAFileApprove['etime'];
                }else{
                    $stime = $shifts['ftime'];
                    $etime = $checkAAFileApprove['etime'];
                }
            }else if(($shiftIds[0] == 1)){
                $stime = $checkAAFileApprove['stime'];
                $etime = $checkAAFileApprove['etime']; 
            }
        }else{
            $checkTimeLogs = HandleTimesheetLogs::checkTimeLogs($request['date']['startDate'], Auth::id(), 'ot');
            
            if(empty($checkTimeLogs)){
                return array(
                    'message' => 'No attendance records available for this date.',
                    'status' => 400,
                );
            }
            
            if(($shiftIds[0] != 1)){
                if($account['joblvlid'] < 8 && $calendar[0]['h_flag'] == 1){
                    $stime = $checkTimeLogs['timelogs']['stime'];
                    $etime = $checkTimeLogs['timelogs']['timeout'];
                }else{
                    $stime = $checkTimeLogs['timelogs']['ftime'];
                    $etime = $checkTimeLogs['timelogs']['timeout'];
                }
            }else if(($shiftIds[0] == 1)){
                $stime = $checkTimeLogs['timelogs']['timein']; 
                $etime = $checkTimeLogs['timelogs']['timeout']; 
            }
        }

        $overtime = array(
            'idpayperiod'   => $period['id'],
            'idshift'       => $shiftIds[0],
            'title'         => $calendar[0]['title'],
            'dfrom'         => $request['date']['startDate'],
            'dto'           => $request['date']['endDate'],
            'stime'         => $stime,
            'etime'         => $etime,
            'reghrs'        => $shifts['reghrs'],
            'eto_stat'      => $account['joblvlid'] < 8 ? 1 : 0,
        );
        
        return $overtime;
    }

    private function leaveApp($calendar, $period, $request){        
        $shiftIds = [];
        $adjustedCalendar = array_map(function ($aa) use (&$shiftIds) {
            $checkApproved = HandleChangeShiftQuery::checkApproved($aa['start'], Auth::id());

            $shiftId = $checkApproved ? $checkApproved['newshiftid'] : $aa['idshift'];
            $shiftIds[] = $shiftId;

            return array_merge($aa, ['computedShiftId' => $shiftId]);
        }, $calendar);

        $shifts = Shift::whereIn('id', $shiftIds)->get()->keyBy('id');

        $leave = array_map(function ($aa) use ($period, $shifts) {
            $shift = $shifts->get($aa['computedShiftId']);

            if($shift['reghrs'] == 10){
                $days = $shift['reghrs'] / 10;
            }else if($shift['reghrs'] == 9){
                $days = $shift['reghrs'] / 9;
            }else if($shift['reghrs'] == 8){
                $days = $shift['reghrs'] / 8;
            }

            return [
                'idpayperiod' => $period['id'],
                'idshift'     => $shift ? $shift->id : null,
                'title'       => $shift ? $shift->type : null,
                'start'       => $aa['start'],
                'end'         => $aa['end'],
                'break'       => $shift ? $shift->break : null,
                'breakin'     => $shift['breakin'] ?? 0,
                'breakout'    => $shift['breakout'] ?? 0,
                'stime'       => $shift['stime'],
                'etime'       => $shift['ftime'],
                'reghrs'      => $shift['reghrs'] ?? 0,
                'days'        => $days ?? 0,
            ];
        }, $adjustedCalendar);

        return $leave;
    }

    public function uploadFile($app, $file, $type){
        if ($file) {
            $filename = $app->docnumber . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            $path = 'application/' . $type;
            
            $file->storeAs($path, $filename, 'public');
            
            $app->update([
                'file' => $filename,
            ]);
            
            return true;
        }

        return false;
    }
    
    public function checkExistingLogs(Request $request){
        $checkAAFileApprove = HandleAttendanceAdjustmentQuery::checkApproved($request['date'], Auth::id());
        $checkTimelogs = HandleTimesheetLogs::checkTimeLogs($request['date']['startDate'], Auth::id(), $request['type']);

        if(isset($checkAAFileApprove) && $checkAAFileApprove ){
            if($request['type'] == 'ot'){
                return response()->json([
                    'status' => false,
                ]);
            }
            
            if($request['type'] == 'aa'){
                return response()->json([
                    'status' => true,
                    'message' => 'Attendance adjustment already filed for this date.',
                ]);  
            };            
        }else if((isset($checkTimelogs['logs']) && $checkTimelogs['logs'])){
            if($request['type'] == 'ot'){
                if(isset($checkTimelogs['logs']['timelogs']) && $checkTimelogs['logs']['timelogs']){
                    return response()->json([
                        'status' => true,
                        'message' => 'Attendance records are incomplete for this date.',
                    ]);
                } else if(isset($checkTimelogs['logs']['plahrs']) && $checkTimelogs['logs']['plahrs']){
                    return response()->json([
                        'status' => true,
                        'message' => 'Calculated overtime hours are zero.',
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                    ]);
                }
            }
            
            if($request['type'] == 'aa'){
                return response()->json([
                    'status' => $checkTimelogs['logs']['timelogs'],
                    'message' => 'Time logs are already complete for this date.',
                ]);
            }
        }else{
            if($request['type'] == 'ot'){
                return response()->json([
                    'status' => true,
                    'message' => 'No attendance records found for this date.',
                ]);
            }
            if($request['type'] == 'aa'){
                return response()->json([
                    'status' => false,
                ]);
            }
        }
    }

    public function cancel_application(Request $request){
        if(empty($request['id'])){
            return response()->json([
                'status' => 400,
                'message' => 'Application ID is required.',
            ], 400);
        }

        $response = null;

        if($request['type'] == 'cs'){
            AppChangeShift::where('id', $request['id'])->delete();

            $response = array(
                'message' => 'Change shift request cancelled successfully.',
            );
        }
        if($request['type'] == 'aa'){
            AppAdjustment::where('id', $request['id'])->delete();

            $response = array(
                'message' => 'Attendance adjustment cancelled successfully.',
            );
        }
        if($request['type'] == 'ot'){
            AppOvertime::where('id', $request['id'])->delete();

            $response = array(
                'message' => 'Overtime request cancelled successfully.',
            );
        }
        if($request['type'] == 'obt'){
            AppOfficialBusinessTrip::where('id', $request['id'])->delete();

            $response = array(
                'message' => 'Official business trip cancelled successfully.',
            );
        }
        if($request['type'] == 'leave'){
            AppLeave::where('id', $request['id'])->delete();

            $response = array(
                'message' => 'Leave application cancelled successfully.',
            );
        }

        if (!$response) {
            return response()->json([
                'status' => 400,
                'message' => 'Invalid application type or request.',
            ], 400);
        }

        return response()->json($response, 200);
    }
    
    private function appStatus(){
        $cshift = AppChangeShift::where('idacct', Auth::id())
            ->selectRaw('
                IFNULL(SUM(IF(status = 0, 1, 0)), 0) AS pending, 
                IFNULL(SUM(IF(status = 1, 1, 0)), 0) AS approved, 
                IFNULL(SUM(IF(status = 2, 1, 0)), 0) AS declined,
                IFNULL(COUNT(id), 0) as total')
            ->first();
        $adjustment = AppAdjustment::where('idacct', Auth::id())
            ->selectRaw('
                IFNULL(SUM(IF(status = 0, 1, 0)), 0) AS pending, 
                IFNULL(SUM(IF(status = 1, 1, 0)), 0) AS approved, 
                IFNULL(SUM(IF(status = 2, 1, 0)), 0) AS declined,
                IFNULL(COUNT(id), 0) as total')
            ->first();
        $overtime = AppOvertime::where('idacct', Auth::id())
            ->selectRaw('
                IFNULL(SUM(IF(status = 0, 1, 0)), 0) AS pending, 
                IFNULL(SUM(IF(status = 1, 1, 0)), 0) AS approved, 
                IFNULL(SUM(IF(status = 2, 1, 0)), 0) AS declined,
                IFNULL(COUNT(id), 0) as total')
            ->first();
        $obtrip = AppOfficialBusinessTrip::where('idacct', Auth::id())
            ->selectRaw('
                IFNULL(SUM(IF(status = 0, 1, 0)), 0) AS pending, 
                IFNULL(SUM(IF(status = 1, 1, 0)), 0) AS approved, 
                IFNULL(SUM(IF(status = 2, 1, 0)), 0) AS declined,
                IFNULL(COUNT(id), 0) as total')
            ->first();

        $summary = [
            array_merge(['text' => 'Change Shift'], $cshift->only(['pending', 'approved', 'declined', 'total'])),
            array_merge(['text' => 'Attendance Adjustment'], $adjustment->only(['pending', 'approved', 'declined', 'total'])),
            array_merge(['text' => 'Overtime'], $overtime->only(['pending', 'approved', 'declined', 'total'])),
            array_merge(['text' => 'Official Business Trip'], $obtrip->only(['pending', 'approved', 'declined', 'total'])),
        ];
            
        return $summary;
    }

    public function leavesCredit(){
        $leave_credit = HandleAccountLeave::getLeaves(Auth::id(), true);
        return response()->json($leave_credit, 200);
    }

    public function overtimeDashboard(){
        $overtimeApps = AppOvertime::where('idacct', Auth::id())->get();
        
        // Calculate summary stats
        $totalHours = 0;
        $approvedHours = 0;
        $pendingHours = 0;
        
        foreach($overtimeApps as $app){
            $totalHours += $app->planhrs ?? 0;
            if($app->status == 1){
                $approvedHours += $app->planhrs ?? 0;
            }
            if($app->status == 0){
                $pendingHours += $app->planhrs ?? 0;
            }
        }
        
        // Monthly stats
        $currentMonth = now()->format('Y-m');
        $thisMonthApps = AppOvertime::where('idacct', Auth::id())
            ->whereRaw("DATE_FORMAT(date_from, '%Y-%m') = ?", [$currentMonth])
            ->count();
            
        $approvedApps = AppOvertime::where('idacct', Auth::id())
            ->where('status', 1)
            ->count();
        
        // Check available OT for today
        $today = now()->format('Y-m-d');
        $todayTimelogs = HandleTimesheetLogs::checkTimeLogs($today, Auth::id(), 'ot');
        
        // Check if OT already filed for today
        $alreadyFiledToday = AppOvertime::where('idacct', Auth::id())
            ->where('date_from', $today)
            ->whereIn('status', [0, 1]) // Pending or Approved
            ->exists();
        
        // If no timelogs, check for approved attendance adjustment
        if(empty($todayTimelogs) || !isset($todayTimelogs['timelogs']) || empty($todayTimelogs['timelogs'])){
            $aaLogs = HandleAttendanceAdjustmentQuery::checkAdjustmentLogs($today, Auth::id());
            if($aaLogs){
                $todayTimelogs = ['timelogs' => $aaLogs];
            }
        }
        
        $availableOT = null;
        if($todayTimelogs && isset($todayTimelogs['timelogs'])){
            // Get the Timesheet/AppAdjustment object
            $logs = $todayTimelogs['timelogs'];
            
            // Convert object to array if needed for easier access
            if(is_object($logs)){
                $logs = $logs->toArray();
            }
            
            if($logs && (isset($logs['timein']) || isset($logs['stime']))){
                // Handle both Timesheet and AppAdjustment structures
                $regularHours = floatval($logs['reghrs'] ?? $logs['hrs'] ?? 8);
                $shiftEnd = $logs['ftime'] ?? null; // Shift end time
                
                // For AppAdjustment: stime = timein, etime = timeout
                $timein = $logs['timein'] ?? $logs['stime'] ?? null;
                $timeout = $logs['timeout'] ?? $logs['etime'] ?? null;
                
                // If no shift end time but we have idshift, get it from Shift table
                if(!$shiftEnd && isset($logs['idshift']) && $logs['idshift']){
                    $shift = Shift::find($logs['idshift']);
                    if($shift){
                        $shiftEnd = $shift->ftime;
                        if(!$regularHours || $regularHours == 8){
                            $regularHours = floatval($shift->reghrs ?? 8);
                        }
                    }
                }
                
                // Determine end time: use timeout if available, otherwise use current time if past shift end
                $endTime = null;
                $isEstimated = false;
                
                if($timeout){
                    // User has clocked out
                    $endTime = new DateTime($today . ' ' . $timeout);
                } elseif($shiftEnd){
                    // User still working - check if current time is past shift end
                    $now = now();
                    $shiftEndTime = new DateTime($today . ' ' . $shiftEnd);
                    
                    if($now > $shiftEndTime){
                        // Past shift end - use current time for estimation
                        $endTime = $now;
                        $isEstimated = true;
                    }
                }
                
                // Calculate available OT if we have an end time
                if($endTime){
                    $startTime = new DateTime($today . ' ' . $timein);
                    
                    // Calculate total worked hours
                    $interval = $startTime->diff($endTime);
                    $totalWorkedHours = ($interval->days * 24) + $interval->h + ($interval->i / 60) + ($interval->s / 3600);
                    
                    $availableExtraHours = max(0, $totalWorkedHours - $regularHours);
                    
                    // Only show if there's at least 1 hour of OT available
                    if($availableExtraHours >= 1){
                        $availableOT = [
                            'total_worked' => round($totalWorkedHours, 2),
                            'regular_hours' => $regularHours,
                            'available_hours' => round($availableExtraHours, 2),
                            'date' => $today,
                            'is_estimated' => $isEstimated, // true if user hasn't clocked out yet
                        ];
                    }
                }
            }
        }
        
        // Recent applications (limit 10)
        $recentApps = AppOvertime::where('idacct', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function($app){
                return [
                    'id' => $app->id,
                    'date' => $app->date_from,
                    'date_formatted' => \Carbon\Carbon::parse($app->date_from)->format('M d, Y'),
                    'hours' => $app->planhrs ?? 0,
                    'start_time' => $app->stime ? \Carbon\Carbon::parse($app->stime)->format('g:i A') : null,
                    'end_time' => $app->etime ? \Carbon\Carbon::parse($app->etime)->format('g:i A') : null,
                    'time_range' => ($app->stime && $app->etime) 
                        ? \Carbon\Carbon::parse($app->stime)->format('g:i A') . ' - ' . \Carbon\Carbon::parse($app->etime)->format('g:i A')
                        : null,
                    'reason' => $app->remarks,
                    'status' => match($app->status){
                        1 => 'approved',
                        2 => 'rejected',
                        default => 'pending',
                    },
                ];
            });
        
        $data = [
            'summary' => [
                'total_hours' => round($totalHours, 2),
                'approved_hours' => round($approvedHours, 2),
                'pending_hours' => round($pendingHours, 2),
            ],
            'stats' => [
                'this_month' => $thisMonthApps,
                'approved' => $approvedApps,
            ],
            'available_ot_today' => $availableOT,
            'already_filed_today' => $alreadyFiledToday,
            'recent_applications' => $recentApps,
        ];
        
        return response()->json($data, 200);
    }

}
