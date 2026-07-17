<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Domain\Queries\Payroll\GetLoansQuery;
use App\Domain\Queries\Payroll\GetLoanLedgerQuery;
use App\Domain\Handlers\Payroll\SaveLoanHandler;
use App\Domain\Handlers\Payroll\UpdateLoanHandler;
use App\Domain\Handlers\Payroll\GenerateLoanAmortizationsHandler;
use App\Models\PayrollLoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class PayrollEntriesController extends Controller
{
    // ─────────────────────────────────────────────────────────────────────
    //  LOANS
    // ─────────────────────────────────────────────────────────────────────

    /**
     * GET api/payroll/loans
     * Paginated loans list with employee + loan type resolved.
     */
    public function loanIndex(Request $request)
    {
        try {
            $data = GetLoansQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * POST api/payroll/loans
     * Issue a new employee loan (creates payroll_loan + seeds schedule).
     */
    public function loanStore(Request $request)
    {
        try {
            $loan = SaveLoanHandler::execute(array_merge(
                $request->all(),
                ['created_by' => Auth::id()]
            ));
            return response()->json([
                'message' => 'Loan issued successfully.',
                'id'      => $loan->id,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * PUT api/payroll/loans/{id}
     * Edit or suspend a loan.
     */
    public function loanUpdate(Request $request, int $id)
    {
        try {
            $loan = UpdateLoanHandler::execute(
                array_merge($request->all(), ['id' => $id])
            );
            return response()->json([
                'message' => 'Loan updated successfully.',
                'data'    => $loan,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * DELETE api/payroll/loans/{id}
     * Soft-deletes a loan. Blocks if any schedule rows are already paid
     * (posted entries would be orphaned).
     */
    public function loanDestroy(int $id)
    {
        try {
            $loan = PayrollLoan::findOrFail($id);

            // Safety guard: don't delete loans that have paid schedule rows
            $paidCount = $loan->schedule()->where('paid', 1)->count();
            if ($paidCount > 0) {
                throw new Exception(
                    "Cannot delete: {$paidCount} amortization(s) have already been posted. Suspend the loan instead."
                );
            }

            $loan->delete();

            return response()->json(['message' => 'Loan deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * GET api/payroll/loans/{id}/ledger
     * Full amortization schedule for a single loan with running balance + period labels.
     */
    public function loanLedger(int $id)
    {
        try {
            $data = GetLoanLedgerQuery::execute(['id' => $id]);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * POST api/payroll/loans/generate
     * Generate amortization deductions for a payroll period.
     * Pass ?preview=1 (or body preview=true) to return a preview without writing.
     */
    public function loanGenerate(Request $request)
    {
        try {
            $result = GenerateLoanAmortizationsHandler::execute([
                'idperiod' => $request->input('idperiod'),
                'preview'  => (bool)$request->input('preview', false),
            ]);
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
