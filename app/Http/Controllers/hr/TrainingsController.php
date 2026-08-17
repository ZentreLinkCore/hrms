<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Queries\EmploymentRecord\GetEmploymentRecordQuery;
use Exception;
use Illuminate\Http\Request;

class TrainingsController extends Controller
{
    public function index(Request $request)
    {
        try {
            $trainings = GetEmploymentRecordQuery::getTrainingsTaken($request->all());

            return response()->json([
                'trainings' => $trainings
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}