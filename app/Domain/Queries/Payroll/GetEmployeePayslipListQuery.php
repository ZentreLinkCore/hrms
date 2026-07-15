<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Models\PayrollRunDetail;
use Exception;

class GetEmployeePayslipListQuery extends Query
{
    public static function execute($params = [])
    {
        if (empty($params['idacct'])) {
            throw new Exception("Missing account ID.");
        }

        $year = $params['year'] ?? date('Y');

        // Query payroll_run_detail for the given user, joined to payroll_period and payroll_run
        $details = PayrollRunDetail::join('payroll_period', 'payroll_run_detail.idpayperiod', '=', 'payroll_period.id')
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->where('payroll_run_detail.idacct', $params['idacct'])
            ->whereYear('payroll_period.period_start', $year)
            ->whereNotNull('payroll_run_detail.released_at') // only visible if released
            ->select(
                'payroll_run_detail.id as payslip_id',
                'payroll_run_detail.idpayperiod',
                'payroll_period.period_start',
                'payroll_period.period_end',
                'payroll_period.paydate',
                'payroll_run.cycle',
                'payroll_run_detail.gross_pay',
                'payroll_run_detail.total_deductions',
                'payroll_run_detail.net_pay',
                'payroll_run_detail.released_at'
            )
            ->orderBy('payroll_period.period_start', 'desc')
            ->get();

        $periods = $details->map(function ($row) {
            $coverage = date('M j', strtotime($row->period_start)) . ' – ' . date('M j, Y', strtotime($row->period_end));
            return [
                'id' => (string)$row->payslip_id,
                'year' => date('Y', strtotime($row->period_start)),
                'label' => date('F Y', strtotime($row->period_start)),
                'coverage' => $coverage,
                'date_issued' => date('M j, Y', strtotime($row->paydate)),
                'gross' => (float)$row->gross_pay,
                'deductions' => (float)$row->total_deductions,
                'net' => (float)$row->net_pay,
                'status' => 'released',
                'earnings' => [],
                'deduction_items' => []
            ];
        })->toArray();

        return $periods;
    }
}
