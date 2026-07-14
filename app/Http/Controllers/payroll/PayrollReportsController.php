<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Domain\Queries\Payroll\GetPayrollSummaryQuery;
use Illuminate\Http\Request;
use Exception;

class PayrollReportsController extends Controller
{
    public function payrollSummary(Request $request)
    {
        try {
            $data = GetPayrollSummaryQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
