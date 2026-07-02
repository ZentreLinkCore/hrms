<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domain\Queries\tk\GetLeavePoliciesQuery;
use App\Domain\Queries\tk\GetLeavePolicyStatisticsQuery;
use App\Domain\Handlers\tk\SaveLeavePolicyHandler;
use App\Domain\Handlers\tk\DeleteLeavePolicyHandler;
use App\Domain\Handlers\tk\ToggleLeavePolicyStatusHandler;
use Exception;

class LeavePoliciesController extends Controller
{
    /**
     * Get leave policies list with filters.
     */
    public function index(Request $request)
    {
        try {
            $data = GetLeavePoliciesQuery::execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $data,
                'total' => count($data)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Store new leave policy.
     */
    public function store(Request $request)
    {
        try {
            $data = SaveLeavePolicyHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Update leave policy.
     */
    public function update(Request $request)
    {
        try {
            $id = $request->input('id');
            $data = SaveLeavePolicyHandler::execute(array_merge($request->all(), ['id' => $id]));
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Delete leave policy.
     */
    public function destroy(Request $request)
    {
        try {
            $data = DeleteLeavePolicyHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Toggle active status of leave policy.
     */
    public function toggleStatus(Request $request)
    {
        try {
            $data = ToggleLeavePolicyStatusHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get leave statistics.
     */
    public function statistics(Request $request)
    {
        try {
            $data = GetLeavePolicyStatisticsQuery::execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
