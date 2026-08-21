<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Queries\Hr\GetHrDashboardQuery;
use Illuminate\Http\Request;
use Exception;

class HrDashboardController extends Controller
{
    /**
     * Return aggregated HR Dashboard summary metrics, headcount trend,
     * departments, pending leaves, alerts, and upcoming events.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSummary(Request $request)
    {
        try {
            $data = GetHrDashboardQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
