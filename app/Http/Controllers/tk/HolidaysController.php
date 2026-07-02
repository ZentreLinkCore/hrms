<?php

namespace App\Http\Controllers\tk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domain\Queries\tk\GetHolidaysQuery;
use App\Domain\Queries\tk\GetHolidayStatisticsQuery;
use App\Domain\Handlers\tk\SaveHolidayHandler;
use App\Domain\Handlers\tk\DeleteHolidayHandler;
use App\Domain\Handlers\tk\ImportNationalHolidaysHandler;
use Exception;

class HolidaysController extends Controller
{
    /**
     * Get holidays with filtering and search.
     */
    public function index(Request $request)
    {
        try {
            $data = GetHolidaysQuery::execute($request->all());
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
     * Add new holiday.
     */
    public function store(Request $request)
    {
        try {
            $data = SaveHolidayHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Update existing holiday.
     */
    public function update(Request $request)
    {
        try {
            $id = $request->input('id');
            $data = SaveHolidayHandler::execute(array_merge($request->all(), ['id' => $id]));
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Delete holiday configuration.
     */
    public function destroy(Request $request)
    {
        try {
            $data = DeleteHolidayHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Import standard national holidays.
     */
    public function import(Request $request)
    {
        try {
            $data = ImportNationalHolidaysHandler::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get statistics summary.
     */
    public function statistics(Request $request)
    {
        try {
            $data = GetHolidayStatisticsQuery::execute($request->all());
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
