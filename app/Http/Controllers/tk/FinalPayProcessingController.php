<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Queries\FinalPay\GetSeparatedEmployeesQuery;
use App\Handlers\FinalPay\UpdateFinalPayChecklistHandler;
use App\Handlers\FinalPay\UpdateFinalPayWorkflowStatusHandler;
use Exception;

class FinalPayProcessingController extends Controller
{
    public function index(Request $request)
    {
        try {
            $data = GetSeparatedEmployeesQuery::execute($request->all());
            return response()->json(['data' => $data]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function updateChecklist(Request $request)
    {
        try {
            $data = UpdateFinalPayChecklistHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function updateWorkflow(Request $request)
    {
        try {
            $data = UpdateFinalPayWorkflowStatusHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function export(Request $request, $empid)
    {
        try {
            // Simulated export payload matching front-end contract requirement
            return response()->json([
                'success' => true,
                'downloadUrl' => '/storage/exports/final-pay-' . $empid . '.xlsx',
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
