<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use App\Queries\Manager\GetManagerDashboardQuery;
use App\Queries\Manager\GetManagerAnalyticsQuery;
use Illuminate\Http\Request;
use Exception;

/**
 * ManagerDashboardController
 *
 * Two read endpoints for the Manager Dashboard (spec §4.4):
 *   GET /api/manager/dashboard/summary   — first-paint aggregated payload
 *   GET /api/manager/dashboard/analytics — deferred YTD team analytics
 *
 * Both sit inside the existing auth:sanctum group in routes/api/manager.php (AC-16).
 * ValidationException from $request->validate() propagates as 422 automatically (AC-19).
 * All other exceptions return 400 with the exception message (AC-21).
 */
class ManagerDashboardController extends Controller
{
    /**
     * Aggregated first-paint payload: period, team size, approval stats,
     * attendance snapshot, pending approvals, departments, holidays, announcements.
     *
     * AC-1:  Exactly one GET /api/manager/dashboard/summary fires on page load.
     * AC-3:  Manager with no team → 200 with zero metrics, no other manager's data.
     * AC-13: No active pay period → 200 with period_notice, pending approvals skipped.
     * AC-16: Unauthenticated → 401 (enforced by the auth:sanctum group, not this method).
     * AC-19: Invalid date/unit_id params → 422 via validate(), not caught here.
     * AC-21: Any other server-side exception → 400 {"message": "<exception message>"}.
     */
    public function getSummary(Request $request)
    {
        // ValidationException propagates as 422 — do NOT wrap in try/catch (AC-19)
        $request->validate([
            'date'    => ['nullable', 'date_format:Y-m-d'],
            'unit_id' => ['nullable'],
        ]);

        try {
            return response()->json(GetManagerDashboardQuery::execute($request->all()));
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Deferred year-to-date team analytics (trend, department stats, top violators, alerts).
     * Fired after first paint so it cannot block the landing page (AC-14).
     *
     * AC-14: A failure here must leave the rest of the dashboard fully usable.
     * AC-21: Exceptions → 400 {"message": "<exception message>"}.
     */
    public function getAnalytics(Request $request)
    {
        try {
            return response()->json(GetManagerAnalyticsQuery::execute($request->all()));
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
