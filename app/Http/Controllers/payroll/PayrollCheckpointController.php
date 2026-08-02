<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Queries\Payroll\GetActiveCheckpointQuery;
use App\Handlers\Payroll\SaveProcessingCheckpointHandler;
use App\Handlers\Payroll\CancelProcessingCheckpointHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class PayrollCheckpointController extends Controller
{
    /**
     * Fetch active interrupted checkpoint for current user and scope key
     */
    public function getActiveCheckpoint(Request $request)
    {
        try {
            $params = array_merge($request->all(), [
                'idacct' => Auth::id()
            ]);
            $result = GetActiveCheckpointQuery::execute($params);
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Persist or update processing checkpoint progress
     */
    public function saveCheckpoint(Request $request)
    {
        try {
            $params = array_merge($request->all(), [
                'idacct' => Auth::id()
            ]);
            $checkpoint = SaveProcessingCheckpointHandler::execute($params);
            return response()->json(['checkpoint' => $checkpoint]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Cancel an active processing checkpoint
     */
    public function cancelCheckpoint(Request $request)
    {
        try {
            $params = array_merge($request->all(), [
                'idacct' => Auth::id()
            ]);
            $success = CancelProcessingCheckpointHandler::execute($params);
            return response()->json(['success' => $success]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
