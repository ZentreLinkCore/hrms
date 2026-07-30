<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Queries\Payroll\GetPhilhealthContributionTableQuery;
use App\Actions\Payroll\ComputePhilhealthContributionAction;
use App\Handlers\Payroll\SavePhilhealthScheduleHandler;
use App\Handlers\Payroll\DeletePhilhealthScheduleHandler;
use Illuminate\Http\Request;
use Exception;

class PhilhealthContributionController extends Controller
{
    /**
     * Display a listing of PhilHealth contribution schedules with pagination & summary stats.
     */
    public function index(Request $request)
    {
        try {
            $data = GetPhilhealthContributionTableQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Store a newly created PhilHealth contribution schedule.
     */
    public function store(Request $request)
    {
        try {
            $schedule = SavePhilhealthScheduleHandler::execute($request->all());
            return response()->json([
                'message' => 'PhilHealth contribution schedule saved successfully.',
                'data' => $schedule,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Display the specified PhilHealth contribution schedule.
     */
    public function show($id)
    {
        try {
            $schedule = \App\Models\PhilhealthContributionTable::findOrFail($id);
            return response()->json(['data' => $schedule]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    /**
     * Update the specified PhilHealth contribution schedule.
     */
    public function update(Request $request, $id)
    {
        try {
            $params = array_merge($request->all(), ['id' => (int) $id]);
            $schedule = SavePhilhealthScheduleHandler::execute($params);
            return response()->json([
                'message' => 'PhilHealth contribution schedule updated successfully.',
                'data' => $schedule,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Remove the specified PhilHealth contribution schedule.
     */
    public function destroy($id)
    {
        try {
            DeletePhilhealthScheduleHandler::execute((int) $id);
            return response()->json([
                'message' => 'PhilHealth contribution schedule deleted successfully.',
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Interactive salary basis lookup and contribution computation.
     */
    public function lookup(Request $request)
    {
        try {
            $salary = (float) $request->input('salary', 0);
            $year = (int) $request->input('year', 2026);
            $result = ComputePhilhealthContributionAction::execute($salary, $year);

            return response()->json(['data' => $result]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
