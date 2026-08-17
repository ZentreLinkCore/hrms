<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Queries\EmploymentRecord\GetEmploymentRecordQuery;
use Exception;
use Illuminate\Http\Request;

class EducAttainController extends Controller
{
    public function index(Request $request)
    {
        try {
            $educattain = GetEmploymentRecordQuery::getEducationalAttainment($request->all());

            return response()->json([
                'educattain' => $educattain
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}