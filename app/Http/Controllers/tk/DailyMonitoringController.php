<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use App\Queries\Timesheet\GetDailyMonitoringDashboardQuery;
use App\Queries\Timesheet\GetDailyAttendanceBoardQuery;
use App\Queries\Timesheet\GetDailyMonitoringDtrQuery;
use Illuminate\Http\Request;
use Exception;

class DailyMonitoringController extends Controller
{
    /**
     * Get dashboard metrics, exceptions feed, and department breakdown.
     */
    public function dashboard(Request $request)
    {
        try {
            $data = GetDailyMonitoringDashboardQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get attendance board roster with search and status filters.
     */
    public function board(Request $request)
    {
        try {
            $data = GetDailyAttendanceBoardQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get employee DTR daily logs and summary.
     */
    public function dtr(Request $request)
    {
        try {
            $data = GetDailyMonitoringDtrQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
