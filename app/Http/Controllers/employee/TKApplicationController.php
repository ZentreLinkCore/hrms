<?php

namespace App\Http\Controllers\employee;

use Exception;
use Illuminate\Http\Request;
use App\Models\AppLeave;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppOvertime;
use App\Models\AccountDetailVW;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Handlers\HandleGlobal;
use App\Handlers\AccountLeave\HandleAccountLeave;
use App\Handlers\ApplicationStatus\HandleApplicationStatus;
use App\Handlers\ChangeShift\SubmitChangeShiftApplicationHandler;
use App\Handlers\AttendanceAdjustment\SubmitAttendanceAdjustmentApplicationHandler;
use App\Handlers\Overtime\SubmitOvertimeApplicationHandler;
use App\Handlers\OfficialBusinessTrip\SubmitOfficialBusinessTripApplicationHandler;
use App\Handlers\Leave\SubmitLeaveApplicationHandler;
use App\Actions\Approver\ResolveApproverListAction;
use App\Queries\ChangeShift\HandleChangeShiftQuery;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Queries\Overtime\HandleOvertimeQuery;
use App\Queries\Overtime\GetOvertimeDashboardQuery;
use App\Queries\OfficialBusinessTrip\HandleOfficialBusinessTripQuery;
use App\Queries\Leave\HandleLeavesQuery;
use App\Queries\Holiday\HandleHolidayQuery;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Queries\TKApplication\BuildScheduleQuery;
use App\Queries\TKApplication\GetFiledApplicationsQuery;
use App\Queries\TKApplication\GetApplicationStatusSummaryQuery;
use App\Queries\TKApplication\CheckExistingApplicationLogsQuery;

class TKApplicationController extends Controller
{
    public function index()
    {
        try {
            $calendarDates = [
                'startDate' => '2023-01-01',
                'endDate' => '2033-01-01',
            ];

            $options = [
                'shift' => HandleGlobal::getFilterShift(),
            ];

            $data = [
                'schedule' => BuildScheduleQuery::calendarEvents($calendarDates) ?? [],
                'application' => GetFiledApplicationsQuery::forCalendar(Auth::id()),
                'options' => $options,
                'app_stat' => GetApplicationStatusSummaryQuery::forAccount(Auth::id()),
                'leaves' => HandleAccountLeave::getLeaves(Auth::id()),
                'holidays' => HandleHolidayQuery::getAllHolidays(),
                'cutoff_period' => HandlePayPeriodQuery::current_payperiod(),
                'application_status' => HandleApplicationStatus::getApplicationStatus(Auth::id()),
            ];

            return response()->json($data);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function leave_page(Request $request)
    {
        try {
            return response()->json([
                'leaves' => HandleAccountLeave::getLeaves(Auth::id(), $request['page']),
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function view_application(Request $request)
    {
        try {
            $data = [];

            if ($request->type == 'cs') {
                $data = HandleChangeShiftQuery::getShiftByCutoff(Auth::id(), $request['cutoff'], true);
                if (isset($request->app_id) && $request->app_id) {
                    $data['app_details'] = HandleChangeShiftQuery::getShiftDetails($request->app_id);
                }
            }

            if ($request->type == 'aa') {
                $data = HandleAttendanceAdjustmentQuery::getAdjustmentByCutoff(Auth::id(), $request['cutoff'], true);
                if (isset($request->app_id) && $request->app_id) {
                    $data['app_details'] = HandleAttendanceAdjustmentQuery::getAdjustmentDetails($request->app_id);
                }
            }

            if ($request->type == 'ot') {
                $data = HandleOvertimeQuery::getOvertimeByCutoff(Auth::id(), $request['cutoff'], true);
                if (isset($request->app_id) && $request->app_id) {
                    $data['app_details'] = HandleOvertimeQuery::getOvertimeDetails($request->app_id);
                }
            }

            if ($request->type == 'obt') {
                $data = HandleOfficialBusinessTripQuery::getOBTByCutoff(Auth::id(), $request['cutoff'], true);
                if (isset($request->app_id) && $request->app_id) {
                    $data['app_details'] = HandleOfficialBusinessTripQuery::getOBTDetails($request->app_id);
                }
            }

            if ($request->type == 'leave') {
                $data = HandleLeavesQuery::getLeaveByCutoff(Auth::id(), $request['cutoff'], true);
                if (isset($request->app_id) && $request->app_id) {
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
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function applicationDetails(Request $request)
    {
        try {
            $res = $request->all();
            $data = [];

            if ($res['type'] == 'cs') {
                $data = HandleChangeShiftQuery::getShiftDetails($res['app_id']);
            }

            if ($res['type'] == 'aa') {
                $data = HandleAttendanceAdjustmentQuery::getAdjustmentDetails($res['app_id']);
            }

            if ($res['type'] == 'ot') {
                $data = HandleOvertimeQuery::getOvertimeDetails($res['app_id']);
            }

            if ($res['type'] == 'obt') {
                $data = HandleOfficialBusinessTripQuery::getOBTDetails($res['app_id']);
            }

            if ($res['type'] == 'leave') {
                $data = HandleLeavesQuery::getLeaveDetails($res['app_id']);
            }

            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function generate_schedule(Request $request)
    {
        try {
            $response = BuildScheduleQuery::generate($request->all());
            return response()->json($response, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function submit_application(Request $request)
    {
        try {
            // Decode JSON strings if sent via FormData
            $items = is_string($request->data) ? json_decode($request->data, true) : $request->data;
            $additional = is_string($request->additional) ? json_decode($request->additional, true) : $request->additional;
            $userdetails = AccountDetailVW::where('id', Auth::id())->first();

            $params = [
                'items' => $items,
                'additional' => $additional,
                'approverList' => ResolveApproverListAction::execute($userdetails),
                'file' => $request->hasFile('file') ? $request->file('file') : null,
            ];

            $rawType = $additional['type'] ?? null;
            $appType = match ($rawType) {
                'change-shift', 'cs' => 'cs',
                'attendance-adjustment', 'aa' => 'aa',
                'overtime', 'ot' => 'ot',
                'official-business', 'obt' => 'obt',
                'leave' => 'leave',
                default => throw new Exception('Unknown application type: ' . $rawType),
            };

            $additional['type'] = $appType;
            $params['additional'] = $additional;

            $response = match ($appType) {
                'cs' => SubmitChangeShiftApplicationHandler::execute($params),
                'aa' => SubmitAttendanceAdjustmentApplicationHandler::execute($params),
                'ot' => SubmitOvertimeApplicationHandler::execute($params),
                'obt' => SubmitOfficialBusinessTripApplicationHandler::execute($params),
                'leave' => SubmitLeaveApplicationHandler::execute($params),
            };

            return response()->json($response, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function checkExistingLogs(Request $request)
    {
        try {
            return response()->json(CheckExistingApplicationLogsQuery::forDate($request->all()));
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function cancel_application(Request $request)
    {
        try {
            if (empty($request['id'])) {
                throw new Exception('Application ID is required.');
            }

            $labels = [
                'cs' => 'Change shift request',
                'aa' => 'Attendance adjustment',
                'ot' => 'Overtime request',
                'obt' => 'Official business trip',
                'leave' => 'Leave application',
            ];

            $cancelType = match ($request['type']) {
                'change-shift', 'cs' => 'cs',
                'attendance-adjustment', 'aa' => 'aa',
                'overtime', 'ot' => 'ot',
                'official-business', 'obt' => 'obt',
                'leave' => 'leave',
                default => throw new Exception('Invalid application type or request.'),
            };

            $modelClass = match ($cancelType) {
                'cs' => AppChangeShift::class,
                'aa' => AppAdjustment::class,
                'ot' => AppOvertime::class,
                'obt' => AppOfficialBusinessTrip::class,
                'leave' => AppLeave::class,
            };

            $deleted = $modelClass::where('id', $request['id'])
                ->where('idacct', Auth::id())
                ->where('status', 0)
                ->delete();

            if (!$deleted) {
                throw new Exception('Application not found or cannot be cancelled.');
            }

            return response()->json([
                'message' => $labels[$cancelType] . ' cancelled successfully.',
            ], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function leavesCredit()
    {
        try {
            return response()->json(HandleAccountLeave::getLeaves(Auth::id(), true), 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function overtimeDashboard()
    {
        try {
            return response()->json(GetOvertimeDashboardQuery::forAccount(Auth::id()), 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
