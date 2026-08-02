<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Queries\Payroll\GetPayrollDashboardQuery;
use Illuminate\Http\Request;
use Exception;

class PayrollDashboardController extends Controller
{
    public function getSummary(Request $request)
    {
        try {
            $data = GetPayrollDashboardQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
