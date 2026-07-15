<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Domain\Queries\Payroll\GetEmployeePayslipListQuery;
use App\Domain\Queries\Payroll\GetEmployeePayslipQuery;
use Illuminate\Http\Request;
use Exception;

class EmployeePayslipController extends Controller
{
    public function index(Request $request)
    {
        try {
            $params = $request->all();
            $params['idacct'] = auth()->id();
            $data = GetEmployeePayslipListQuery::execute($params);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function payslipDetail(Request $request)
    {
        try {
            $params = $request->all();
            $params['auth_idacct'] = auth()->id();
            $data = GetEmployeePayslipQuery::execute($params);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
