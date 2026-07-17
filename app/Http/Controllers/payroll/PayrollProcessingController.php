<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Domain\Queries\Payroll\GetPayrollProcessingRosterQuery;
use App\Domain\Queries\Payroll\GetFinalPayRosterQuery;
use App\Domain\Queries\Payroll\GetThirteenthMonthPayRosterQuery;
use App\Domain\Queries\Payroll\GetYearEndRosterQuery;
use App\Domain\Handlers\Payroll\ProcessPayrollHandler;
use App\Domain\Handlers\Payroll\ProcessFinalPayHandler;
use App\Domain\Handlers\Payroll\ProcessThirteenthMonthPayHandler;
use App\Domain\Handlers\Payroll\ProcessYearEndHandler;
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

    /**
     * Fetch final-pay roster — separated employees with clearance status and
     * any already-computed final-pay components from payroll_run (cycle='final').
     */
    public function finalPayRoster(Request $request)
    {
        try {
            $data = GetFinalPayRosterQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Trigger final pay computation for selected separated employees.
     * Assembles: last salary + 13th pro-rate + leave conversion + accountabilities.
     */
    public function processFinalPay(Request $request)
    {
        try {
            $empIds = $request->input('emp_ids', []);
            if (empty($empIds)) {
                throw new Exception('No employees selected for final pay processing.');
            }

            $result = ProcessFinalPayHandler::execute([
                'emp_ids' => $empIds,
                'period'  => $request->all(),
                'idacct'  => Auth::id(),
            ]);

            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Fetch active payroll processing roster for 13th month pay
     */
    public function thirteenthMonthRoster(Request $request)
    {
        try {
            $data = GetThirteenthMonthPayRosterQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Trigger 13th-month payroll calculation for selected employees
     */
    public function processThirteenthMonth(Request $request)
    {
        try {
            $empIds = $request->input('emp_ids', []);
            if (empty($empIds)) {
                throw new Exception("No employees selected to process.");
            }

            $result = ProcessThirteenthMonthPayHandler::execute([
                'emp_ids' => $empIds,
                'year' => $request->input('year'),
                'idacct' => Auth::id(),
                'retro' => $request->input('retro', [])
            ]);

            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get available payroll period years dynamically
     */
    public function years()
    {
        try {
            $years = \App\Models\PayPeriod::distinct()
                ->whereNotNull('year_end')
                ->orderBy('year_end', 'desc')
                ->pluck('year_end');
            
            if ($years->isEmpty()) {
                $years = collect([date('Y')]);
            }
            return response()->json(['years' => $years]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    // -------------------------------------------------------------------------
    // Year End (cycle='year_end') — annual tax annualization
    // -------------------------------------------------------------------------

    /**
     * Fetch the year-end annualization roster for a given calendar year.
     * Returns YTD aggregates, BIR annual tax, and refund/collectible adjustment.
     */
    public function yearEndRoster(Request $request)
    {
        try {
            $data = GetYearEndRosterQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Trigger year-end tax annualization calculation for selected employees.
     * Persists to payroll_run (cycle='year_end') + payroll_run_detail.
     */
    public function processYearEnd(Request $request)
    {
        try {
            $empIds = $request->input('emp_ids', []);
            if (empty($empIds)) {
                throw new Exception('No employees selected for year-end processing.');
            }

            $result = ProcessYearEndHandler::execute([
                'emp_ids' => $empIds,
                'year'    => $request->input('year'),
                'idacct'  => Auth::id(),
            ]);

            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get distinct calendar years available for year-end processing.
     * Reuses the payroll_period.year_end column (same as 13th month).
     */
    public function yearEndYears()
    {
        try {
            $years = \App\Models\PayPeriod::distinct()
                ->whereNotNull('year_end')
                ->orderBy('year_end', 'desc')
                ->pluck('year_end');

            if ($years->isEmpty()) {
                $years = collect([date('Y')]);
            }
            return response()->json(['years' => $years]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
