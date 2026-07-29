<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Queries\Payroll\GetSssContributionTableQuery;
use App\Actions\Payroll\LookupSssContributionAction;
use App\Handlers\Payroll\SaveSssBracketHandler;
use App\Handlers\Payroll\DeleteSssBracketHandler;
use Illuminate\Http\Request;
use Exception;

class SssContributionController extends Controller
{
    /**
     * Display a listing of SSS contribution brackets with pagination & stats.
     */
    public function index(Request $request)
    {
        try {
            $data = GetSssContributionTableQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Store a newly created SSS contribution bracket.
     */
    public function store(Request $request)
    {
        try {
            $bracket = SaveSssBracketHandler::execute($request->all());
            return response()->json([
                'message' => 'SSS contribution bracket saved successfully.',
                'data' => $bracket,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Update the specified SSS contribution bracket.
     */
    public function update(Request $request, $id)
    {
        try {
            $params = array_merge($request->all(), ['id' => (int) $id]);
            $bracket = SaveSssBracketHandler::execute($params);
            return response()->json([
                'message' => 'SSS contribution bracket updated successfully.',
                'data' => $bracket,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Remove the specified SSS contribution bracket.
     */
    public function destroy($id)
    {
        try {
            DeleteSssBracketHandler::execute((int) $id);
            return response()->json([
                'message' => 'SSS contribution bracket deleted successfully.',
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Interactive lookup for a given monthly salary & statutory year.
     */
    public function lookup(Request $request)
    {
        try {
            $salary = (float) $request->input('salary', 0);
            $year = (int) $request->input('year', 2026);
            $result = LookupSssContributionAction::execute($salary, $year);

            return response()->json(['data' => $result]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
