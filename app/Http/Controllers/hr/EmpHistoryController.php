<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Queries\EmploymentRecord\GetEmploymentRecordQuery;
use Exception;
use Illuminate\Http\Request;

class EmpHistoryController extends Controller
{
    public function index(Request $request)
    {
        try {
            $workexperience = GetEmploymentRecordQuery::getEmploymentHistory($request->all());

            return response()->json([
                'workexperience' => $workexperience
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
