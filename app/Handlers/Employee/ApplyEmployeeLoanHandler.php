<?php

namespace App\Handlers\Employee;

use App\Handlers\Handler;
use App\Models\PayrollLoan;
use App\Models\LoanTypes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class ApplyEmployeeLoanHandler extends Handler
{
    public static function execute($params = [])
    {
        $userId = $params['idacct'] ?? Auth::id();

        if (!$userId) {
            throw new Exception("Unauthenticated user session.");
        }

        // Validate basic required inputs
        $loanTypeName = $params['loan_type'] ?? 'Salary Loan';
        $amount = (float) ($params['amount_requested'] ?? 0);
        $tenure = (int) ($params['tenure'] ?? 12);
        $startDate = $params['start_date'] ?? date('Y-m-d');
        $reason = $params['reason'] ?? '';

        if ($amount <= 0) {
            throw new Exception("Requested loan amount must be greater than zero.");
        }

        if ($tenure <= 0) {
            throw new Exception("Loan tenure months must be specified.");
        }

        // Resolve LoanType ID from database or default to first active
        $loanTypeRecord = null;
        if (!empty($params['idloantype'])) {
            $loanTypeRecord = LoanTypes::find($params['idloantype']);
        }
        if (!$loanTypeRecord && !empty($loanTypeName)) {
            $loanTypeRecord = LoanTypes::where('desc', 'LIKE', "%{$loanTypeName}%")
                ->orWhere('code', $loanTypeName)
                ->first();
        }
        $loanTypeId = $loanTypeRecord ? $loanTypeRecord->id : 1;
        $finalLoanTypeName = $loanTypeRecord ? $loanTypeRecord->desc : $loanTypeName;

        // Fetch interest rate from transactiontype.rate column
        $rawRate = 2.0;
        if ($loanTypeRecord && $loanTypeRecord->idtrans) {
            $transType = DB::table('transactiontype')->where('id', $loanTypeRecord->idtrans)->first();
            if ($transType && isset($transType->rate)) {
                $rawRate = (float) $transType->rate;
            }
        }
        $interestRate = $rawRate > 1 ? ($rawRate / 100) : $rawRate;

        // Resolve start_period integer ID for payroll_period FK column
        $rawStartPeriod = $params['start_period'] ?? $params['start_date'] ?? null;
        $startPeriodId = 1;
        if (is_numeric($rawStartPeriod) && (int) $rawStartPeriod > 0) {
            $startPeriodId = (int) $rawStartPeriod;
        } else if (!empty($rawStartPeriod)) {
            $pp = DB::table('payroll_period')
                ->where('period_start', $rawStartPeriod)
                ->orWhere('paydate', $rawStartPeriod)
                ->first();
            if ($pp) {
                $startPeriodId = $pp->id;
            }
        }

        // Calculate monthly amortization: (Principal + Interest) / Tenure
        $totalInterest = $amount * $interestRate * ($tenure / 12);
        $totalRepayment = $amount + $totalInterest;
        $monthlyAmortization = round($totalRepayment / $tenure, 2);

        return DB::transaction(function () use ($userId, $loanTypeId, $finalLoanTypeName, $amount, $tenure, $monthlyAmortization, $startPeriodId, $startDate, $reason, $params) {
            $referenceNo = 'LN-2026-' . sprintf('%04d', rand(1000, 9999));

            $loan = PayrollLoan::create([
                'idacct'       => $userId,
                'idloantype'   => $loanTypeId,
                'reference_no' => $referenceNo,
                'principal'    => $amount,
                'term_count'   => $tenure,
                'amort_amount' => $monthlyAmortization,
                'balance'      => $amount,
                'start_period' => $startPeriodId,
                'status'       => 0, // 0 = Pending Review
                'remarks'      => $reason,
                'created_by'   => $userId,
            ]);

            $docNames = [];
            if (!empty($params['documents']) && is_array($params['documents'])) {
                foreach ($params['documents'] as $doc) {
                    if (is_array($doc) && isset($doc['name'])) {
                        $docNames[] = $doc['name'];
                    } elseif (is_string($doc)) {
                        $docNames[] = $doc;
                    }
                }
            }

            return [
                'success' => true,
                'message' => 'Your loan application has been submitted successfully and is pending review.',
                'data'    => [
                    'id'                => $referenceNo,
                    'db_id'             => $loan->id,
                    'idloantype'        => $loanTypeId,
                    'loan_type'         => $finalLoanTypeName,
                    'amount_requested'  => $amount,
                    'tenure'            => $tenure,
                    'interest_rate'     => 2.0,
                    'monthly_deduction' => $monthlyAmortization,
                    'start_date'        => $startDate,
                    'reason'            => $reason,
                    'status'            => 0,
                    'created_at'        => date('Y-m-d'),
                    'documents'         => $docNames,
                    'paid_amount'       => 0,
                ],
            ];
        });
    }
}
