<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domain\Queries\tk\GetShiftsQuery;
use App\Domain\Queries\tk\GetShiftStatsQuery;
use App\Domain\Queries\tk\GetShiftPolicyQuery;
use App\Domain\Handlers\tk\SaveShiftHandler;
use App\Domain\Handlers\tk\ToggleShiftStatusHandler;
use App\Domain\Handlers\tk\DuplicateShiftHandler;
use App\Domain\Handlers\tk\SaveShiftPolicyHandler;
use Exception;

class ShiftsController extends Controller
{
    /**
     * Get shift templates with filtering and pagination.
     */
    public function index(Request $request)
    {
        try {
            $data = GetShiftsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get shifts statistics summary.
     */
    public function stats(Request $request)
    {
        try {
            $data = GetShiftStatsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get shift policy configuration.
     */
    public function getPolicy(Request $request)
    {
        try {
            $data = GetShiftPolicyQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Update shift policy configuration.
     */
    public function updatePolicy(Request $request)
    {
        try {
            $data = SaveShiftPolicyHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Create shift template.
     */
    public function store(Request $request)
    {
        try {
            $data = SaveShiftHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Update shift template.
     */
    public function update(Request $request)
    {
        try {
            $id = $request->input('id');
            $data = SaveShiftHandler::execute(array_merge($request->all(), ['id' => $id]));
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Toggle active status of shift template.
     */
    public function toggleStatus(Request $request)
    {
        try {
            $data = ToggleShiftStatusHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Duplicate shift template.
     */
    public function duplicate(Request $request)
    {
        try {
            $data = DuplicateShiftHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
