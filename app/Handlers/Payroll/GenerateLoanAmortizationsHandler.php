<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PayrollLoan;
use App\Models\PayrollLoanSchedule;
use App\Models\PayrollEntry;
use App\Models\PayPeriod;
use Exception;
use Illuminate\Support\Facades\DB;

class GenerateLoanAmortizationsHandler extends Handler
{
    /**
     * Generate deduction entries for all active loans for a given payroll period.
     *
     * Rules (spec §4 + §6 + §7.1):
     *   - Only processes loans with status = 'active'.
     *   - Only processes loans whose start_period <= $idperiod.
     *   - Deduction = min(amort_amount, balance) so balance lands exactly at 0.
     *   - Decrements payroll_loan.balance after each deduction.
     *   - Posts a deduction PayrollEntry (source='loan', source_ref=loan.id).
     *   - Marks the schedule row paid, sets idpayperiod, and links idpayrollentry.
     *   - Sets loan status = 'paid' when balance <= 0.
     *   - **Idempotent**: skips any loan already processed for this period.
     *   - **Blocks** if payroll_period.pay_process_status = 1 (period closed/locked).
     *
     * Returns preview when $params['preview'] = true (does not write).
     *
     * @param array $params  Requires: idperiod (int). Optional: preview (bool), created_by (int).
     * @return array
     */
    public static function execute($params = [])
    {
        $idperiod  = $params['idperiod'] ?? null;
        $preview   = (bool)($params['preview'] ?? false);
        $createdBy = $params['created_by'] ?? null;

        if (!$idperiod) throw new Exception('idperiod is required.');

        // ── Gate: block for closed periods ───────────────────────────────
        $payPeriod = PayPeriod::find($idperiod);
        if (!$payPeriod) throw new Exception('Pay period not found.');

        if ($payPeriod->pay_process_status == 1) {
            throw new Exception('Period is closed/locked. Generate is blocked for locked periods.');
        }

        // ── Gather eligible active loans ──────────────────────────────────
        $loans = PayrollLoan::with(['account:id,empid,fname,lname', 'loanType:id,code,desc,idtrans'])
            ->where('status', 'active')
            ->where('start_period', '<=', $idperiod)
            ->get();

        $previewItems = [];
        $totalAmount  = 0;
        $processedCount = 0;

        foreach ($loans as $loan) {
            // ── Idempotency check: skip if already deducted this period ───
            $alreadyProcessed = PayrollLoanSchedule::where('idloan', $loan->id)
                ->where('idpayperiod', $idperiod)
                ->where('paid', 1)
                ->exists()
                || PayrollEntry::where('idpayperiod', $idperiod)
                    ->where('source', 'loan')
                    ->where('source_ref', $loan->id)
                    ->where('idacct', $loan->idacct)
                    ->exists();

            if ($alreadyProcessed) continue;

            // ── Find the next unpaid schedule row ─────────────────────────
            $nextRow = PayrollLoanSchedule::where('idloan', $loan->id)
                ->where('paid', 0)
                ->orderBy('seq')
                ->first();

            if (!$nextRow) continue; // all rows paid already (edge case)

            $deductionAmount = min((float)$nextRow->due_amount, (float)$loan->balance);
            $deductionAmount = round($deductionAmount, 2);

            $previewItems[] = [
                'idloan'         => $loan->id,
                'empid'          => $loan->account->empid ?? '',
                'fullname'       => trim(($loan->account->fname ?? '') . ' ' . ($loan->account->lname ?? '')),
                'loan_type_name' => $loan->loanType->desc ?? '',
                'amort_amount'   => $deductionAmount,
                'balance'        => (float)$loan->balance,
            ];
            $totalAmount += $deductionAmount;

            // ── If not a preview, write the deductions ────────────────────
            if (!$preview) {
                DB::transaction(function () use ($loan, $nextRow, $deductionAmount, $idperiod, $createdBy) {
                    // Create PayrollEntry record for the loan amortization deduction (§7.1)
                    $desc = ($loan->loanType->desc ?? 'Loan Amortization') . ($loan->reference_no ? " ({$loan->reference_no})" : '');
                    $entry = PayrollEntry::create([
                        'idacct'      => $loan->idacct,
                        'idpayperiod' => $idperiod,
                        'description' => $desc,
                        'kind'        => 'deduction',
                        'source'      => 'loan',
                        'source_ref'  => $loan->id,
                        'idtranstype' => $loan->loanType->idtrans ?? null,
                        'amount'      => $deductionAmount,
                        'taxable'     => false,
                        'remarks'     => $loan->reference_no,
                        'status'      => 1, // 1 = Posted / Pending payroll processing
                        'created_by'  => $createdBy,
                    ]);

                    // Mark schedule row as paid and link entry
                    $nextRow->update([
                        'paid'           => 1,
                        'idpayperiod'    => $idperiod,
                        'due_amount'     => $deductionAmount, // final instalment may differ
                        'idpayrollentry' => $entry->id,
                    ]);

                    // Decrement loan balance
                    $newBalance = round((float)$loan->balance - $deductionAmount, 2);

                    $statusUpdate = ['balance' => $newBalance];
                    if ($newBalance <= 0) {
                        $statusUpdate['status']  = 'paid';
                        $statusUpdate['balance'] = 0; // clamp to exactly 0
                    }

                    $loan->update($statusUpdate);
                });

                $processedCount++;
            }
        }

        if ($preview) {
            return [
                'items'        => $previewItems,
                'total_amount' => round($totalAmount, 2),
            ];
        }

        return [
            'message' => "Amortizations generated successfully.",
            'count'   => $processedCount,
        ];
    }
}
