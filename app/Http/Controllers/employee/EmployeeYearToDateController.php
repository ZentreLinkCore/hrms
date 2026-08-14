<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Queries\Employee\GetEmployeeYearToDateQuery;
use Illuminate\Http\Request;
use Exception;

class EmployeeYearToDateController extends Controller
{
    /**
     * Retrieve employee Year-to-Date (YTD) summary and monthly breakdowns.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $params = $request->all();
            $params['idacct'] = auth()->id();
            $data = GetEmployeeYearToDateQuery::execute($params);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
