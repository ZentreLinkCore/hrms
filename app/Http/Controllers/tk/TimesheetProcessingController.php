<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Queries\Timesheet\GetTimesheetProcessingRosterQuery;
use App\Queries\Timesheet\GetPeriodLockStatusQuery;
use App\Queries\Timesheet\GetTimesheetExceptionsQuery;
use App\Queries\Timesheet\GetPeriodLockHistoryQuery;
use App\Handlers\Timesheet\ProcessTimesheetsHandler;
use App\Handlers\Timesheet\TogglePeriodLockHandler;
use App\Handlers\Timesheet\LockPeriodHandler;
use App\Handlers\Timesheet\UnlockPeriodHandler;
use App\Queries\Timesheet\GetTimesheetClosingPeriodsQuery;
use Exception;

class TimesheetProcessingController extends Controller
{
    public function roster(Request $request)
    {
        try {
            $data = GetTimesheetProcessingRosterQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function process(Request $request)
    {
        try {
            ProcessTimesheetsHandler::execute($request->all());
            return response()->json(['success' => true], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function toggleLock(Request $request)
    {
        try {
            TogglePeriodLockHandler::execute($request->all());
            return response()->json(['success' => true], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function closingStatus(Request $request)
    {
        try {
            $data = GetPeriodLockStatusQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function periods(Request $request)
    {
        try {
            $data = GetTimesheetClosingPeriodsQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function exceptions(Request $request)
    {
        try {
            $data = GetTimesheetExceptionsQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function lockHistory(Request $request)
    {
        try {
            $data = GetPeriodLockHistoryQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function lockPeriod(Request $request)
    {
        try {
            $params = array_merge($request->all(), ['user_id' => Auth::id()]);
            LockPeriodHandler::execute($params);
            return response()->json(['success' => true], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function unlockPeriod(Request $request)
    {
        try {
            $params = array_merge($request->all(), ['user_id' => Auth::id()]);
            UnlockPeriodHandler::execute($params);
            return response()->json(['success' => true], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
