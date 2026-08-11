<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Queries\Employee\GetEmployeeLoansQuery;
use App\Handlers\Employee\ApplyEmployeeLoanHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class EmployeeLoansController extends Controller
{
    /**
     * GET /api/employee/loans
     * Fetch list of loan applications for the authenticated employee.
     */
    public function index(Request $request)
    {
        try {
            $params = $request->all();
            $params['idacct'] = Auth::id();
            $response = GetEmployeeLoansQuery::execute($params);
            return response()->json($response);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * POST /api/employee/loans
     * Submit a new loan application.
     */
    public function store(Request $request)
    {
        try {
            $params = $request->all();
            $params['idacct'] = Auth::id();
            $result = ApplyEmployeeLoanHandler::execute($params);
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
