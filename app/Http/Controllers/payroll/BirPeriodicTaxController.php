<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Queries\Payroll\GetBirPeriodicTaxTableQuery;
use App\Handlers\Payroll\SaveBirPeriodicTaxBracketHandler;
use App\Handlers\Payroll\DeleteBirPeriodicTaxBracketHandler;
use App\Actions\Payroll\ComputeWithholdingTaxAction;
use App\Models\BirPeriodicTaxTable;
use Illuminate\Http\Request;
use Exception;

class BirPeriodicTaxController extends Controller
{
    /**
     * Display a listing of BIR periodic tax brackets filtered by frequency & status.
     */
    public function index(Request $request)
    {
        try {
            $items = GetBirPeriodicTaxTableQuery::execute($request->all());
            return response()->json([
                'data'   => $items,
                'total'  => count($items),
                'status' => 'success',
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Store a newly created BIR periodic tax bracket.
     */
    public function store(Request $request)
    {
        try {
            $bracket = SaveBirPeriodicTaxBracketHandler::execute($request->all());
            return response()->json([
                'message' => 'BIR tax bracket created successfully.',
                'data'    => $bracket,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Display the specified BIR periodic tax bracket.
     */
    public function show($id)
    {
        try {
            $bracket = BirPeriodicTaxTable::findOrFail($id);
            return response()->json(['data' => $bracket]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    /**
     * Update the specified BIR periodic tax bracket.
     */
    public function update(Request $request, $id)
    {
        try {
            $params = array_merge($request->all(), ['id' => (int) $id]);
            $bracket = SaveBirPeriodicTaxBracketHandler::execute($params);
            return response()->json([
                'message' => 'BIR tax bracket updated successfully.',
                'data'    => $bracket,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Remove the specified BIR periodic tax bracket.
     */
    public function destroy($id)
    {
        try {
            DeleteBirPeriodicTaxBracketHandler::execute((int) $id);
            return response()->json([
                'message' => 'BIR tax bracket deleted successfully.',
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Interactive tax calculation sandbox lookup.
     */
    public function lookup(Request $request)
    {
        try {
            $frequency = $request->input('payroll_frequency', 'SEMI_MONTHLY');
            $taxableCompensation = (float) $request->input('taxable_compensation', 0);
            $asOfDate = $request->input('effective_date');

            $result = ComputeWithholdingTaxAction::lookup($frequency, $taxableCompensation, $asOfDate);

            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
