<?php

namespace App\Domain\Handlers\Payroll;

use App\Domain\Handlers\Handler;
use App\Models\PayrollLoan;
use App\Models\PayrollLoanSchedule;
use Exception;
use Illuminate\Support\Facades\DB;

class SaveLoanHandler extends Handler
{
    /**
     * Issue a new employee loan.
     *
     * Required params:
     *   - idacct       : int    — employee account ID
     *   - idloantype   : int    — loan type ID
     *   - principal    : float  — total loan amount (sets initial balance)
     *   - term_count   : int    — number of amortizations
     *   - amort_amount : float  — per-period deduction
     *   - start_period : int    — first payroll_period.id to deduct
     *
     * Optional params:
     *   - reference_no : string
     *   - remarks      : string
     *   - created_by   : int
     *
     * @param array $params
     * @return PayrollLoan
     * @throws Exception
     */
    public static function execute($params = [])
    {
        // ── Validate required fields ─────────────────────────────────────
        foreach (['idacct', 'idloantype', 'principal', 'term_count', 'amort_amount', 'start_period'] as $field) {
            if (empty($params[$field]) && $params[$field] !== 0) {
                throw new Exception("Field '{$field}' is required.");
            }
        }

        $principal   = (float)$params['principal'];
        $termCount   = (int)$params['term_count'];
        $amortAmount = (float)$params['amort_amount'];

        if ($principal <= 0) throw new Exception('Principal must be greater than zero.');
        if ($termCount <= 0) throw new Exception('Term count must be greater than zero.');
        if ($amortAmount <= 0) throw new Exception('Amortization amount must be greater than zero.');

        return DB::transaction(function () use ($params, $principal, $termCount, $amortAmount) {
            // 1. Create the loan record; balance starts = principal
            $loan = PayrollLoan::create([
                'idacct'       => (int)$params['idacct'],
                'idloantype'   => (int)$params['idloantype'],
                'reference_no' => $params['reference_no'] ?? null,
                'principal'    => $principal,
                'term_count'   => $termCount,
                'amort_amount' => $amortAmount,
                'balance'      => $principal,
                'start_period' => (int)$params['start_period'],
                'status'       => 'active',
                'remarks'      => $params['remarks'] ?? null,
                'created_by'   => $params['created_by'] ?? null,
            ]);

            // 2. Seed amortization schedule (seq 1..term_count)
            $scheduleRows = [];
            for ($seq = 1; $seq <= $termCount; $seq++) {
                // Last instalment = min(amort_amount, remaining) to handle rounding
                $remaining = $principal - ($amortAmount * ($seq - 1));
                $due = ($seq === $termCount)
                    ? round(min($amortAmount, $remaining), 2)
                    : round($amortAmount, 2);

                $scheduleRows[] = [
                    'idloan'         => $loan->id,
                    'seq'            => $seq,
                    'idpayperiod'    => null,
                    'due_amount'     => $due,
                    'paid'           => 0,
                    'idpayrollentry' => null,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
            }

            PayrollLoanSchedule::insert($scheduleRows);

            return $loan;
        });
    }
}
