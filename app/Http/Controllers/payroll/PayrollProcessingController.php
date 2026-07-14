<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Domain\Queries\Payroll\GetPayrollProcessingRosterQuery;
use App\Domain\Handlers\Payroll\ProcessPayrollHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class PayrollProcessingController extends Controller
{
    /**
     * Fetch active payroll processing roster line items for cutoff period
     */
    public function roster(Request $request)
    {
        try {
            $data = GetPayrollProcessingRosterQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Trigger payroll calculation for selected employees
     */
    public function process(Request $request)
    {
        try {
            $empIds = $request->input('emp_ids', []);
            if (empty($empIds)) {
                throw new Exception("No employees selected to process.");
            }

            $result = ProcessPayrollHandler::execute([
                'emp_ids' => $empIds,
                'period' => $request->all(),
                'idacct' => Auth::id()
            ]);

            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
