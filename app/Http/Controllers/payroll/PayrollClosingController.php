<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Domain\Queries\Payroll\GetPayrollClosingStatusQuery;
use App\Domain\Queries\Payroll\GetPayrollClosingPeriodsQuery;
use App\Domain\Queries\Payroll\GetPayrollExceptionsQuery;
use App\Domain\Queries\Payroll\GetPayrollLockHistoryQuery;
use App\Domain\Handlers\Payroll\LockPayrollPeriodHandler;
use App\Domain\Handlers\Payroll\UnlockPayrollPeriodHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class PayrollClosingController extends Controller
{
    /**
     * Get closing status of the resolved period
     */
    public function status(Request $request)
    {
        try {
            $data = GetPayrollClosingStatusQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Fetch list of periods for year selection
     */
    public function periods(Request $request)
    {
        try {
            $data = GetPayrollClosingPeriodsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Fetch list of pre-close exceptions
     */
    public function exceptions(Request $request)
    {
        try {
            $data = GetPayrollExceptionsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Fetch payroll period locking and unlocking history audit logs
     */
    public function lockHistory(Request $request)
    {
        try {
            $data = GetPayrollLockHistoryQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Lock the resolved payroll period
     */
    public function lockPeriod(Request $request)
    {
        try {
            $params = $request->all();
            $params['user_id'] = Auth::id();

            $result = LockPayrollPeriodHandler::execute($params);
            return response()->json(['success' => $result]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Unlock the resolved payroll period
     */
    public function unlockPeriod(Request $request)
    {
        try {
            $params = $request->all();
            $params['user_id'] = Auth::id();

            $result = UnlockPayrollPeriodHandler::execute($params);
            return response()->json(['success' => $result]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
