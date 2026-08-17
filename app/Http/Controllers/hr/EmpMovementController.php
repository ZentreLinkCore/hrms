<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Queries\EmploymentRecord\GetEmploymentRecordQuery;
use Exception;
use Illuminate\Http\Request;

class EmpMovementController extends Controller
{
    public function index(Request $request)
    {
        try {
            $empmovement = GetEmploymentRecordQuery::getEmployeeMovements($request->all());

            return response()->json([
                'empmovement' => $empmovement
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
