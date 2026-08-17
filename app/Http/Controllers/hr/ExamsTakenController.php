<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Queries\EmploymentRecord\GetEmploymentRecordQuery;
use Exception;
use Illuminate\Http\Request;

class ExamsTakenController extends Controller
{
    public function index(Request $request)
    {
        try {
            $examinationtaken = GetEmploymentRecordQuery::getExaminationsTaken($request->all());

            return response()->json([
                'examinationtaken' => $examinationtaken
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
