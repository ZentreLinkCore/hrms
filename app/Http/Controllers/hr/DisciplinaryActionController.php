<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Queries\EmploymentRecord\GetEmploymentRecordQuery;
use Exception;
use Illuminate\Http\Request;

class DisciplinaryActionController extends Controller
{
    public function index(Request $request)
    {
        try {
            $disciplinary = GetEmploymentRecordQuery::getDisciplinaryActions($request->all());

            return response()->json([
                'disciplinary' => $disciplinary
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}