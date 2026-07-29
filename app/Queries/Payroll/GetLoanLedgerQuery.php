<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollLoan;
use App\Models\PayrollLoanSchedule;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetLoanLedgerQuery extends Query
{
    /**
     * Return the loan header + full amortization schedule with running balance
     * and period labels.
     *
     * @param int   $loanId
     * @return array{ loan: array, schedule: array }
     */
    public static function execute($params = [])
    {
        $loanId = $params['id'] ?? null;

        if (!$loanId) {
            throw new \Exception('Loan ID is required.');
        }

        $loan = PayrollLoan::query()
            ->with(['loanType:id,code,desc,priority', 'account:id,empid,fname,lname'])
            ->leftJoin('accounts', 'accounts.id', '=', 'payroll_loan.idacct')
            ->leftJoin('loantype', 'loantype.id', '=', 'payroll_loan.idloantype')
            ->select([
                'payroll_loan.*',
                'accounts.empid',
                'accounts.fname',
                'accounts.lname',
                'loantype.desc as loan_type_name',
                'loantype.code as loan_type_code',
            ])
            ->selectSub(
                DB::table('payroll_loan_schedule')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('payroll_loan_schedule.idloan', 'payroll_loan.id')
                    ->where('payroll_loan_schedule.paid', 1),
                'paid_terms'
            )
            ->where('payroll_loan.id', $loanId)
            ->firstOrFail();

        // Build running balance from schedule rows
        $scheduleRows = PayrollLoanSchedule::where('idloan', $loan->id)
            ->orderBy('seq')
            ->get();

        $runningBalance = (float)$loan->principal;
        $schedule = $scheduleRows->map(function ($row) use (&$runningBalance, &$loan) {
            $runningBalance -= (float)$row->due_amount;

            // Resolve period label and fine-grained amortization status
            $periodLabel = '—';
            $statusLabel = 'Pending';
            $statusKey   = 'pending';

            if ($row->idpayperiod) {
                $period = PayPeriod::find($row->idpayperiod);
                if ($period) {
                    $periodLabel = "{$period->period_start} to {$period->period_end}";
                    if ($period->pay_process_status == 1 && (int)$row->paid === 1) {
                        $statusLabel = 'Paid';
                        $statusKey   = 'paid';
                    } else {
                        $statusLabel = 'For Processing';
                        $statusKey   = 'for_processing';
                    }
                } else {
                    $statusLabel = (int)$row->paid === 1 ? 'Paid' : 'For Processing';
                    $statusKey   = (int)$row->paid === 1 ? 'paid' : 'for_processing';
                }
            }

            return [
                'id'              => $row->id,
                'idloan'          => $row->idloan,
                'seq'             => $row->seq,
                'idpayperiod'     => $row->idpayperiod,
                'due_amount'      => (float)$row->due_amount,
                'paid'            => (int)$row->paid === 1 ? 1 : 0,
                'idpayrollentry'  => $row->idpayrollentry,
                'period_label'    => $periodLabel,
                'status_label'    => $statusLabel,
                'status_key'      => $statusKey,
                'running_balance' => round($runningBalance, 2),
            ];
        })->values()->toArray();

        return [
            'loan' => [
                'id'            => $loan->id,
                'idacct'        => $loan->idacct,
                'idloantype'    => $loan->idloantype,
                'reference_no'  => $loan->reference_no,
                'principal'     => (float)$loan->principal,
                'term_count'    => (int)$loan->term_count,
                'amort_amount'  => (float)$loan->amort_amount,
                'balance'       => (float)$loan->balance,
                'start_period'  => $loan->start_period,
                'status'        => $loan->status,
                'remarks'       => $loan->remarks,
                'paid_terms'    => (int)$loan->paid_terms,
                'employee' => [
                    'empid'    => $loan->empid,
                    'fullname' => trim("{$loan->fname} {$loan->lname}"),
                ],
                'loan_type' => [
                    'id'   => $loan->idloantype,
                    'name' => $loan->loan_type_name,
                    'code' => $loan->loan_type_code,
                ],
            ],
            'schedule' => $schedule,
        ];
    }
}
