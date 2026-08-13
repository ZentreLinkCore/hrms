<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Queries\Employee\GetCompensationDetailsQuery;
use App\Queries\Employee\GetBenefitClaimsQuery;
use App\Handlers\Employee\SubmitBenefitClaimHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class CompensationBenefitsController extends Controller
{
    /**
     * GET /api/employee/compensation-benefits
     * Fetch compensation overview: salary, allowances, statutory contributions, HMO, insurance.
     */
    public function index(Request $request)
    {
        try {
            $params = $request->all();
            $params['idacct'] = Auth::id();
            $data = GetCompensationDetailsQuery::execute($params);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * GET /api/employee/compensation-benefits/claims
     * Fetch paginated benefit/reimbursement claims for the authenticated employee.
     */
    public function getClaims(Request $request)
    {
        try {
            $params = $request->all();
            $params['idacct'] = Auth::id();
            $data = GetBenefitClaimsQuery::execute($params);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * POST /api/employee/compensation-benefits/claims
     * Submit a new benefit reimbursement claim (supports file upload via multipart/form-data).
     */
    public function submitClaim(Request $request)
    {
        try {
            $params                 = $request->all();
            $params['idacct']       = Auth::id();
            $params['receipt_file'] = $request->file('receipt'); // UploadedFile or null
            $result = SubmitBenefitClaimHandler::execute($params);
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
