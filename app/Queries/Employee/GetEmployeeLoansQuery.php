<?php

namespace App\Queries\Employee;

use App\Queries\Query;
use App\Models\PayrollLoan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GetEmployeeLoansQuery extends Query
{
    public static function execute($params = [])
    {
        $userId = $params['idacct'] ?? Auth::id();

        // Fetch loans for the authenticated employee with relations
        $loans = PayrollLoan::query()
            ->with(['loanType', 'schedule'])
            ->where('idacct', $userId)
            ->orderBy('id', 'desc')
            ->get();

        // Fetch active master loan types joined with transactiontype.rate
        $loanTypes = DB::table('loantype as lt')
            ->leftJoin('transactiontype as tt', 'tt.id', '=', 'lt.idtrans')
            ->select('lt.id', 'lt.code', 'lt.desc', 'lt.type', 'tt.rate')
            ->where('lt.status', 1)
            ->get()
            ->map(function ($lt) {
                $numericRate = isset($lt->rate) ? (float)$lt->rate : 2.0;
                $decimalRate = $numericRate > 1 ? ($numericRate / 100) : $numericRate;

                return [
                    'id'    => $lt->id,
                    'code'  => $lt->code,
                    'name'  => $lt->desc,
                    'type'  => (int) $lt->type,
                    'rate'  => $decimalRate,
                ];
            })
            ->values()
            ->toArray();

        // Fetch unclosed/open pay periods (status = 0) from payroll_period table
        $openPeriodsQuery = DB::table('payroll_period')
            ->select('id', 'period', 'period_start', 'period_end', 'paydate', 'status')
            ->where('status', 0)
            ->orderBy('paydate', 'asc')
            ->get();

        // Fallback to all periods if no status=0 rows are found yet
        if ($openPeriodsQuery->isEmpty()) {
            $openPeriodsQuery = DB::table('payroll_period')
                ->select('id', 'period', 'period_start', 'period_end', 'paydate', 'status')
                ->orderBy('paydate', 'desc')
                ->limit(10)
                ->get();
        }

        $openPayPeriods = $openPeriodsQuery->map(function ($pp) {
            $paydateFormatted = $pp->paydate ? date('M d, Y', strtotime($pp->paydate)) : ($pp->period_start ? date('M d, Y', strtotime($pp->period_start)) : '');
            $label = $paydateFormatted ?: "Pay Period #{$pp->id}";

            return [
                'id'           => $pp->id,
                'value'        => $pp->id, // Integer payroll_period.id
                'label'        => $label,
                'paydate'      => $pp->paydate,
                'period_start' => $pp->period_start,
                'period_end'   => $pp->period_end,
            ];
        })
        ->values()
        ->toArray();

        // Map Eloquent records to the exact contract expected by the frontend
        $mappedData = $loans->map(function ($loan) {
            $paidAmount = $loan->schedule
                ? $loan->schedule->where('paid', 1)->sum('due_amount')
                : max(0, $loan->principal - $loan->balance);

            $refNo = $loan->reference_no ?: ('LN-2026-' . sprintf('%04d', $loan->id));
            $loanTypeName = $loan->loanType ? $loan->loanType->desc : ($loan->remarks ? explode(' - ', $loan->remarks)[0] : 'Salary Loan');

            // Base start_date label on payroll_period.paydate
            $startPeriodDate = 'N/A';
            if ($loan->start_period) {
                $pp = DB::table('payroll_period')->where('id', $loan->start_period)->first();
                if ($pp && $pp->paydate) {
                    $startPeriodDate = date('M d, Y', strtotime($pp->paydate));
                } elseif ($pp && $pp->period_start) {
                    $startPeriodDate = date('M d, Y', strtotime($pp->period_start));
                } else {
                    $startPeriodDate = (string) $loan->start_period;
                }
            }

            return [
                'id'                => $refNo,
                'db_id'             => $loan->id,
                'idloantype'        => $loan->idloantype,
                'loan_type'         => $loanTypeName,
                'amount_requested'  => (float) $loan->principal,
                'tenure'            => (int) $loan->term_count,
                'interest_rate'     => 2.0, // Standard flat rate
                'monthly_deduction' => (float) $loan->amort_amount,
                'start_date'        => $startPeriodDate,
                'reason'            => $loan->remarks ?: 'Company loan application',
                'status'            => (int) $loan->status, // 0=Pending, 1=Approved, 2=Rejected, 3=Fully Paid
                'created_at'        => $loan->created_at ? $loan->created_at->format('Y-m-d') : date('Y-m-d'),
                'documents'         => [], // Supporting verification documents array
                'paid_amount'       => (float) $paidAmount,
            ];
        });

        return [
            'data'             => $mappedData->toArray(),
            'loan_types'       => $loanTypes,
            'open_pay_periods' => $openPayPeriods,
        ];
    }
}
