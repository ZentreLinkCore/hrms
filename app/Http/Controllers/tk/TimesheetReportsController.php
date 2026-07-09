<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domain\Queries\Timesheet\GetAbsencesReportQuery;
use App\Domain\Queries\Timesheet\GetTardinessReportQuery;
use App\Domain\Queries\Timesheet\GetUndertimeReportQuery;
use App\Domain\Queries\Timesheet\GetOvertimeReportQuery;
use App\Domain\Queries\Timesheet\GetNightPremiumReportQuery;
use Exception;

class TimesheetReportsController extends Controller
{
    public function absences(Request $request)
    {
        try {
            $data = GetAbsencesReportQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function tardiness(Request $request)
    {
        try {
            $data = GetTardinessReportQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function undertime(Request $request)
    {
        try {
            $data = GetUndertimeReportQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function overtime(Request $request)
    {
        try {
            $data = GetOvertimeReportQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function nightPremium(Request $request)
    {
        try {
            $data = GetNightPremiumReportQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
