<?php

namespace App\Http\Controllers\hr;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Queries\DailyTemperature\GetDailyTemperatureQuery;

class DailyTemperatureController extends Controller
{
    /**
     * Display paginated daily temperature records.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $data = GetDailyTemperatureQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve daily temperature records: ' . $e->getMessage()
            ], 500);
        }
    }
}
