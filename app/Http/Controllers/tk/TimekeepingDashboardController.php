<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use App\Queries\Timesheet\GetTimekeepingDashboardQuery;
use Illuminate\Http\Request;
use Exception;

class TimekeepingDashboardController extends Controller
{
    /**
     * Return the composed timekeeping dashboard summary.
     *
     * GET /api/timekeeping/dashboard/summary
     *
     * Accepted query params:
     *   date     – target attendance date (ISO 8601, defaults to today)
     *   idperiod – navigate to a specific pay period by ID
     *   prev     – truthy to navigate to previous period
     *   next     – truthy to navigate to next period
     *   bust     – truthy to bypass the 60s server-side cache
     */
    public function summary(Request $request)
    {
        try {
            $data = GetTimekeepingDashboardQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Return the timekeeping dashboard analytics dataset.
     *
     * GET /api/timekeeping/dashboard/analytics
     */
    public function analytics(Request $request)
    {
        try {
            $summary = GetTimekeepingDashboardQuery::execute($request->all());
            return response()->json($summary['analytics'] ?? []);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}

