<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Queries\Leave\GetSickLeaveMonitoringQuery;
use Exception;

class SickLeaveMonitoringController extends Controller
{
    /**
     * Display a listing of sick leave monitoring records.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $data = GetSickLeaveMonitoringQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
