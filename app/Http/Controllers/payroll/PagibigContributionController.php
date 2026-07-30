<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Queries\Payroll\GetPagibigContributionTableQuery;
use App\Actions\Payroll\ComputePagibigContributionAction;
use App\Handlers\Payroll\SavePagibigScheduleHandler;
use App\Handlers\Payroll\DeletePagibigScheduleHandler;
use Illuminate\Http\Request;
use Exception;

class PagibigContributionController extends Controller
{
    /**
     * Display a listing of Pag-IBIG contribution schedules with pagination & summary stats.
     */
    public function index(Request $request)
    {
        try {
            $data = GetPagibigContributionTableQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Store a newly created Pag-IBIG contribution schedule.
     */
    public function store(Request $request)
    {
        try {
            $schedule = SavePagibigScheduleHandler::execute($request->all());
            return response()->json([
                'message' => 'Pag-IBIG contribution schedule saved successfully.',
                'data'    => $schedule,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Display the specified Pag-IBIG contribution schedule.
     */
    public function show($id)
    {
        try {
            $schedule = \App\Models\PagibigContributionTable::findOrFail($id);
            return response()->json(['data' => $schedule]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    /**
     * Update the specified Pag-IBIG contribution schedule.
     */
    public function update(Request $request, $id)
    {
        try {
            $params = array_merge($request->all(), ['id' => (int) $id]);
            $schedule = SavePagibigScheduleHandler::execute($params);
            return response()->json([
                'message' => 'Pag-IBIG contribution schedule updated successfully.',
                'data'    => $schedule,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Remove the specified Pag-IBIG contribution schedule.
     */
    public function destroy($id)
    {
        try {
            DeletePagibigScheduleHandler::execute((int) $id);
            return response()->json([
                'message' => 'Pag-IBIG contribution schedule deleted successfully.',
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
            $voluntaryEe = (float) $request->input('voluntary_ee', 0);
            $year = (int) $request->input('year', 2026);
            $result = ComputePagibigContributionAction::execute($salary, $voluntaryEe, $year);

            return response()->json(['data' => $result]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
