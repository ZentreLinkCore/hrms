<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Queries\Employee\GetEmployeeDashboardQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Get aggregated employee central dashboard data
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            $data = GetEmployeeDashboardQuery::execute(['idacct' => $userId]);

            return response()->json($data, 200);
        } catch (Exception $e) {
            Log::error('Dashboard data fetch error: ' . $e->getMessage(), [
                'exception' => $e,
                'user_id'   => Auth::id(),
            ]);

            return response()->json([
                'message' => 'Failed to fetch dashboard data',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Refresh employee central dashboard data
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh(Request $request)
    {
        return $this->index($request);
    }
}
