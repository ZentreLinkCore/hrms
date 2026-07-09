<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domain\Queries\tk\GetTimesheetAdjustmentsQuery;
use App\Domain\Queries\tk\GetTimesheetAdjustmentStatisticsQuery;
use App\Domain\Handlers\tk\SubmitTimesheetAdjustmentHandler;
use App\Domain\Handlers\tk\ProcessTimesheetAdjustmentHandler;
use App\Models\AccountDetailVW;
use Exception;

class TimesheetAdjustmentController extends Controller
{
    /**
     * Get list of adjustments with filters.
     */
    public function index(Request $request)
    {
        try {
            $data = GetTimesheetAdjustmentsQuery::execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get statistics summary for dashboard cards.
     */
    public function statistics(Request $request)
    {
        try {
            $data = GetTimesheetAdjustmentStatisticsQuery::execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get list of active employees for Filing In Behalf selector.
     */
    public function employees()
    {
        try {
            $employees = AccountDetailVW::where('status', 1)->where('id', '<>', 1)->get();
            $data = $employees->map(function ($emp) {
                return [
                    'empid' => $emp->empid,
                    'fullname' => $emp->fullname,
                    'unit' => $emp->unit,
                    'position' => $emp->position,
                ];
            });
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Submit a new adjustment request.
     */
    public function store(Request $request)
    {
        try {
            $result = SubmitTimesheetAdjustmentHandler::execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Process approval of an adjustment.
     */
    public function approve($id, Request $request)
    {
        try {
            $result = ProcessTimesheetAdjustmentHandler::execute([
                'id' => $id,
                'status' => 1,
                'comments' => $request->input('comments', '')
            ]);
            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Process rejection of an adjustment.
     */
    public function reject($id, Request $request)
    {
        try {
            $result = ProcessTimesheetAdjustmentHandler::execute([
                'id' => $id,
                'status' => 2,
                'comments' => $request->input('comments', '')
            ]);
            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
