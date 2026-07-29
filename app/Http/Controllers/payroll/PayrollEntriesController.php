<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Queries\Payroll\GetLoansQuery;
use App\Queries\Payroll\GetLoanLedgerQuery;
use App\Queries\Payroll\GetBonusRunsQuery;
use App\Queries\Payroll\GetBonusCandidatesQuery;
use App\Handlers\Payroll\SaveLoanHandler;
use App\Handlers\Payroll\UpdateLoanHandler;
use App\Handlers\Payroll\GenerateLoanAmortizationsHandler;
use App\Handlers\Payroll\SaveBonusRunHandler;
use App\Handlers\Payroll\DeleteBonusRunHandler;
use App\Queries\Payroll\GetServiceChargesQuery;
use App\Queries\Payroll\GetServiceChargeEligibleQuery;
use App\Queries\Payroll\GetServiceChargeDetailQuery;
use App\Handlers\Payroll\DistributeServiceChargeHandler;
use App\Handlers\Payroll\DeleteServiceChargeHandler;
use App\Queries\Payroll\GetBatchEntriesQuery;
use App\Queries\Payroll\GetRecurringEntriesQuery;
use App\Handlers\Payroll\ImportPayrollBatchHandler;
use App\Handlers\Payroll\CommitPayrollBatchHandler;
use App\Handlers\Payroll\DeletePayrollBatchHandler;
use App\Handlers\Payroll\SaveRecurringEntryHandler;
use App\Handlers\Payroll\DeleteRecurringEntryHandler;
use App\Handlers\Payroll\GenerateRecurringEntriesHandler;
use App\Models\PayPeriod;
use App\Models\TransactionTypes;
use App\Models\TransactionClass;
use App\Models\PayrollLoan;
use App\Models\PayrollRecurringEntry;
use App\Models\AccountDetailVW;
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

            $loan->schedule()->delete();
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
                'idperiod'   => $request->input('idperiod'),
                'preview'    => (bool)$request->input('preview', false),
                'created_by' => $request->user()?->id,
            ]);
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    // ─────────────────────────────────────────────────────────────────────
    //  BONUS / SPECIAL PAY
    // ─────────────────────────────────────────────────────────────────────

    /**
     * GET api/payroll/bonus-special
     * Paginated list of bonus runs with period + transaction type resolved.
     */
    public function bonusIndex(Request $request)
    {
        try {
            $data = GetBonusRunsQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * GET api/payroll/bonus-special/candidates
     * Active employees available for bonus assignment.
     * Supports ?search= and ?department= filters.
     */
    public function bonusCandidates(Request $request)
    {
        try {
            $data = GetBonusCandidatesQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * POST api/payroll/bonus-special
     * Create a new bonus run with employee entries.
     */
    public function bonusStore(Request $request)
    {
        try {
            $run = SaveBonusRunHandler::execute(
                array_merge($request->all(), ['created_by' => Auth::id()])
            );
            return response()->json([
                'message' => 'Bonus run created successfully.',
                'id'      => $run->id,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * PUT api/payroll/bonus-special/{id}
     * Update an existing bonus run and its employee entries.
     * Also used to post a draft run (pass status=1).
     */
    public function bonusUpdate(Request $request, int $id)
    {
        try {
            $run = SaveBonusRunHandler::execute(
                array_merge($request->all(), ['id' => $id])
            );
            return response()->json([
                'message' => 'Bonus run updated successfully.',
                'data'    => [
                    'id'           => $run->id,
                    'total_amount' => (float)$run->total_amount,
                    'headcount'    => (int)$run->headcount,
                    'status'       => (int)$run->status,
                ],
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * DELETE api/payroll/bonus-special/{id}
     * Delete a Draft bonus run and cascade-delete its payroll_entry rows.
     * Blocks deletion of Posted runs.
     */
    public function bonusDestroy(int $id)
    {
        try {
            DeleteBonusRunHandler::execute($id);
            return response()->json(['message' => 'Bonus run deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * GET api/payroll/bonus-special/{id}
     * Single bonus run detail with its employee entries.
     */
    public function bonusShow(int $id)
    {
        try {
            $data = GetBonusRunsQuery::detail($id);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    // ─────────────────────────────────────────────────────────────────────
    //  SERVICE CHARGES
    // ─────────────────────────────────────────────────────────────────────

    /**
     * GET api/payroll/service-charges
     * Paginated list of service-charge pools with period + transaction type resolved.
     */
    public function scIndex(Request $request)
    {
        try {
            $data = GetServiceChargesQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * POST api/payroll/service-charges/preview
     * Eligible employees (accountjob.sc_stat = 1) with worked hours + default points.
     * No write — the per-employee share is computed for preview only.
     */
    public function scPreview(Request $request)
    {
        try {
            $data = GetServiceChargeEligibleQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * POST api/payroll/service-charges/distribute
     * Create the pool header and one earning payroll_entry per eligible employee.
     */
    public function scDistribute(Request $request)
    {
        try {
            $pool = DistributeServiceChargeHandler::execute(
                array_merge($request->all(), ['created_by' => Auth::id()])
            );
            return response()->json([
                'message' => 'Service charge distributed successfully.',
                'id'      => $pool->id,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * GET api/payroll/service-charges/{id}
     * Per-employee breakdown (transaction details) for a distributed pool.
     */
    public function scShow(int $id)
    {
        try {
            $data = GetServiceChargeDetailQuery::execute($id);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * DELETE api/payroll/service-charges/{id}
     * Delete a service-charge pool and cascade-remove its payroll_entry rows + shares.
     */
    public function scDestroy(int $id)
    {
        try {
            DeleteServiceChargeHandler::execute($id);
            return response()->json(['message' => 'Service charge pool deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    // ─────────────────────────────────────────────────────────────────────
    //  BATCH ENTRIES
    // ─────────────────────────────────────────────────────────────────────

    /**
     * GET api/payroll/batch-entries
     * Paginated list of payroll entry batch header records.
     */
    public function batchIndex(Request $request)
    {
        try {
            $data = GetBatchEntriesQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * GET api/payroll/batch-entries/pay-periods
     * Pay periods dropdown options list.
     */
    public function batchPayPeriods()
    {
        try {
            $query = PayPeriod::orderBy('id', 'asc');

            // Filter open periods (pay_process_status != 1 AND status != 1)
            $openQuery = clone $query;
            $openPeriods = $openQuery->where(function ($q) {
                $q->where('pay_process_status', '!=', 1)
                  ->orWhereNull('pay_process_status');
            })->where(function ($q) {
                $q->where('status', '!=', 1)
                  ->orWhereNull('status');
            })->get();

            // Target open periods; fallback to all if no open periods exist
            $targetList = $openPeriods->isNotEmpty() ? $openPeriods : $query->get();

            $periods = $targetList->map(function ($p) {
                $isClosed = (int)$p->pay_process_status === 1 || (int)$p->status === 1;
                $periodName = null;
                if (!empty($p->period_start) && !empty($p->period_end)) {
                    $periodName = date('M d, Y', strtotime($p->period_start)) . ' - ' . date('M d, Y', strtotime($p->period_end));
                } elseif (!empty($p->period)) {
                    $periodName = 'Period ' . $p->period;
                }
                return [
                    'id'                 => (int)$p->id,
                    'period_name'        => $periodName ?? ('Pay Period #' . $p->id),
                    'period_start'       => (string)$p->period_start,
                    'period_end'         => (string)$p->period_end,
                    'is_closed'          => $isClosed,
                    'pay_process_status' => $isClosed ? 1 : 0,
                ];
            });

            return response()->json($periods->values());
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * GET api/payroll/batch-entries/transaction-types
     * Active transaction types dropdown options.
     */
    public function batchTransactionTypes()
    {
        try {
            $classes = TransactionClass::all()->keyBy('id');
            $types = TransactionTypes::where('status', 1)->get()->map(function ($t) use ($classes) {
                $tclass = $classes->get($t->idclass);
                $rawClassType = strtolower(trim((string)($tclass->transtype ?? '')));
                $rawClassDesc = strtolower(trim((string)($tclass->desc ?? '')));
                $rawEntryType = strtolower(trim((string)($t->entrytype ?? '')));
                $rawCode      = strtolower(trim((string)($t->code ?? '')));
                $rawDesc      = strtolower(trim((string)($t->desc ?? '')));

                $deductionKeywords = [
                    'deduct', 'absent', 'absence', 'late', 'tardy', 'undertime',
                    'penalty', 'loan', 'fine', 'sss', 'philhealth', 'pagibig',
                    'pag-ibig', 'wht', 'withholding', 'tax', 'fee', 'charge'
                ];

                $isDeduction = in_array($rawClassType, ['deduction', 'deductions', 'd', '2'])
                    || in_array($rawEntryType, ['deduction', 'deductions', 'd', '2']);

                if (!$isDeduction) {
                    foreach ($deductionKeywords as $kw) {
                        if (
                            str_contains($rawClassType, $kw) ||
                            str_contains($rawClassDesc, $kw) ||
                            str_contains($rawEntryType, $kw) ||
                            str_contains($rawCode, $kw) ||
                            str_contains($rawDesc, $kw)
                        ) {
                            $isDeduction = true;
                            break;
                        }
                    }
                }

                $kind = $isDeduction ? 'deduction' : 'earning';
                $taxable = true;
                if (isset($t->istax)) {
                    $taxable = (bool)$t->istax;
                } elseif ($tclass && isset($tclass->istax)) {
                    $taxable = (bool)$tclass->istax;
                }
                return [
                    'id'      => (int)$t->id,
                    'name'    => $t->desc,
                    'code'    => $t->code,
                    'kind'    => $kind,
                    'taxable' => $taxable,
                ];
            });
            return response()->json($types);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * GET api/payroll/batch-entries/{id}
     * Single batch header detail with all its payroll_entry rows.
     */
    public function batchShow(int $id)
    {
        try {
            $data = GetBatchEntriesQuery::detail($id);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * POST api/payroll/batch-entries/upload
     * Upload structured Excel file to validate and generate preview.
     */
    public function batchUpload(Request $request)
    {
        try {
            $result = ImportPayrollBatchHandler::execute([
                'idpayperiod' => $request->input('idpayperiod'),
                'file'        => $request->file('file'),
            ]);
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * POST api/payroll/batch-entries/commit
     * Commit valid previewed rows into canonical payroll_entry records.
     */
    public function batchCommit(Request $request)
    {
        try {
            $batch = CommitPayrollBatchHandler::execute(
                array_merge($request->all(), ['created_by' => Auth::id()])
            );
            return response()->json($batch);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * DELETE api/payroll/batch-entries/{id}
     * Delete a batch header and its created payroll_entry records.
     */
    public function batchDestroy(int $id)
    {
        try {
            DeletePayrollBatchHandler::execute($id);
            return response()->json(['message' => 'Batch deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    // ─────────────────────────────────────────────────────────────────────
    //  RECURRING ENTRIES
    // ─────────────────────────────────────────────────────────────────────

    /**
     * GET api/payroll/recurring-entries
     * Paginated recurring entry templates with employee + transaction item resolved.
     */
    public function recurringIndex(Request $request)
    {
        try {
            $data = GetRecurringEntriesQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * POST api/payroll/recurring-entries
     * Create a new recurring entry template.
     */
    public function recurringStore(Request $request)
    {
        try {
            $result = SaveRecurringEntryHandler::execute(array_merge(
                $request->all(),
                ['created_by' => Auth::id()]
            ));

            $isMultiple = is_array($result);
            $firstId    = $isMultiple ? ($result[0]->id ?? null) : ($result->id ?? null);

            return response()->json([
                'message' => $isMultiple
                    ? count($result) . ' recurring entry templates created successfully.'
                    : 'Recurring entry template created successfully.',
                'id'      => $firstId,
                'data'    => $result,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * PUT api/payroll/recurring-entries/{id}
     * Update an existing recurring entry template or toggle active status.
     */
    public function recurringUpdate(Request $request, int $id)
    {
        try {
            if ($request->has('active') && count($request->all()) <= 2) {
                $entry = DeleteRecurringEntryHandler::toggleActive($id, (int)$request->input('active'));
            } else {
                $entry = SaveRecurringEntryHandler::execute(array_merge(
                    $request->all(),
                    ['id' => $id]
                ));
            }
            return response()->json([
                'message' => 'Recurring entry template updated successfully.',
                'data'    => $entry,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * DELETE api/payroll/recurring-entries/{id}
     * Delete a recurring entry template.
     */
    public function recurringDestroy(int $id)
    {
        try {
            DeleteRecurringEntryHandler::execute($id);
            return response()->json(['message' => 'Recurring entry template deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * POST api/payroll/recurring-entries/generate
     * Materialize active recurring entry templates for a pay period.
     */
    public function recurringGenerate(Request $request)
    {
        try {
            $result = GenerateRecurringEntriesHandler::execute(array_merge(
                $request->all(),
                ['created_by' => Auth::id()]
            ));
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * GET api/payroll/recurring-entries/employees
     * Active employees list for dropdown selection.
     */
    public function recurringEmployees()
    {
        try {
            $employees = AccountDetailVW::where('status', 1)
                ->select(['id', 'empid', 'fname', 'lname', 'unit'])
                ->orderBy('fname')
                ->orderBy('lname')
                ->get()
                ->map(function ($emp) {
                    return [
                        'id'         => (int)$emp->id,
                        'empid'      => $emp->empid,
                        'full_name'  => trim("{$emp->fname} {$emp->lname}"),
                        'department' => $emp->unit ?? 'General',
                    ];
                });

            return response()->json($employees);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
