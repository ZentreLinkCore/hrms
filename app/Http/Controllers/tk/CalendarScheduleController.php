<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Queries\Shift\GetCalendarScheduleQuery;
use App\Queries\Shift\GetCalendarScheduleStatsQuery;
use Exception;

class CalendarScheduleController extends Controller
{
    /**
     * Get Calendar Schedule Days and Assignments.
     */
    public function index(Request $request)
    {
        try {
            $data = GetCalendarScheduleQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get Calendar Schedule Stats.
     */
    public function stats(Request $request)
    {
        try {
            $data = GetCalendarScheduleStatsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
