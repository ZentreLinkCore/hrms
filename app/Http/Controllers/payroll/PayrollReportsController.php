<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Domain\Queries\Payroll\GetPayrollSummaryQuery;
use App\Domain\Queries\Payroll\GetPayrollRegisterQuery;
use App\Domain\Queries\Payroll\GetPayslipRosterQuery;
use App\Domain\Queries\Payroll\GetEmployeePayslipQuery;
use App\Domain\Queries\Payroll\GetThirteenthMonthProRateQuery;
use App\Domain\Handlers\Payroll\ReleasePayslipsHandler;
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

    public function payrollRegister(Request $request)
    {
        try {
            $data = GetPayrollRegisterQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function payslipRoster(Request $request)
    {
        try {
            $data = GetPayslipRosterQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function payslip(Request $request)
    {
        try {
            $data = GetEmployeePayslipQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function releasePayslips(Request $request)
    {
        try {
            $params = $request->all();
            $params['officer_id'] = auth()->id();
            $data = ReleasePayslipsHandler::execute($params);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function thirteenthMonthProRate(Request $request)
    {
        try {
            $data = GetThirteenthMonthProRateQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
