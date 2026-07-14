<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use Exception;

class GetPayrollSummaryQuery extends Query
{
    public static function execute($params = [])
    {
        // 1. Resolve payroll period
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if (!$cutoff_period || empty($cutoff_period['id'])) {
            return [
                'period' => $cutoff_period,
                'run' => null,
                'employees' => [],
                'totals' => self::zeroTotals(),
                'count' => 0
            ];
        }

        $periodId = $cutoff_period['id'];

        // 2. Find the payroll run
        $cycle = $params['cycle'] ?? 'regular';
        $run = PayrollRun::where('idpayperiod', $periodId)
            ->where('cycle', $cycle)
            ->first();

        if (!$run) {
            return [
                'period' => $cutoff_period,
                'run' => null,
                'employees' => [],
                'totals' => self::zeroTotals(),
                'count' => 0
            ];
        }

        // 3. Fetch payroll run details joined to vw_accounts_details
        $details = PayrollRunDetail::where('payroll_run_detail.idpayrun', $run->id)
            ->join('vw_accounts_details', 'payroll_run_detail.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->select(
                'payroll_run_detail.*',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.status as employee_status',
                'employee_status.type as employee_type'
            )
            ->get();

        $rows = [];
        $total_gross = 0;
        $total_deductions = 0;
        $total_net = 0;
        $sss = 0;
        $philhealth = 0;
        $pagibig = 0;
        $withholding_tax = 0;
        $loans = 0;

        foreach ($details as $detail) {
            $gross = (float) $detail->gross_pay;
            $deductions = (float) $detail->total_deductions;
            $net = (float) $detail->net_pay;
            
            $total_gross += $gross;
            $total_deductions += $deductions;
            $total_net += $net;
            
            $sss += (float) $detail->sss;
            $philhealth += (float) $detail->philhealth;
            $pagibig += (float) $detail->pagibig;
            $withholding_tax += (float) $detail->withholding_tax;
            $loans += (float) $detail->loans;

            $rows[] = [
                'empid' => $detail->empid,
                'fullname' => $detail->fullname,
                'position' => $detail->position ?? 'N/A',
                'unit' => $detail->unit ?? 'General',
                'employee_type' => $detail->employee_type ?? 'Regular',
                'daily_rate' => round((float) $detail->daily_rate, 2),
                'basic_pay' => round((float) $detail->basic_pay, 2),
                'ot_pay' => round((float) $detail->ot_pay, 2),
                'night_diff_pay' => round((float) $detail->night_diff_pay, 2),
                'holiday_pay' => round((float) $detail->holiday_pay, 2),
                'leave_pay' => round((float) $detail->leave_pay, 2),
                'adjustments' => round((float) $detail->adjustments, 2),
                'gross_pay' => round($gross, 2),
                'late_deduction' => round((float) $detail->late_deduction, 2),
                'undertime_deduction' => round((float) $detail->undertime_deduction, 2),
                'absent_deduction' => round((float) $detail->absent_deduction, 2),
                'sss' => round((float) $detail->sss, 2),
                'philhealth' => round((float) $detail->philhealth, 2),
                'pagibig' => round((float) $detail->pagibig, 2),
                'withholding_tax' => round((float) $detail->withholding_tax, 2),
                'loans' => round((float) $detail->loans, 2),
                'other_deductions' => round((float) $detail->other_deductions, 2),
                'total_deductions' => round($deductions, 2),
                'net_pay' => round($net, 2),
                'breakdown_json' => $detail->breakdown_json,
                'last_processed' => $detail->updated_at ? $detail->updated_at->format('Y-m-d H:i:s') : null,
            ];
        }

        $totals = [
            'headcount' => count($rows),
            'total_gross' => round($total_gross, 2),
            'total_deductions' => round($total_deductions, 2),
            'total_net' => round($total_net, 2),
            'sss' => round($sss, 2),
            'philhealth' => round($philhealth, 2),
            'pagibig' => round($pagibig, 2),
            'withholding_tax' => round($withholding_tax, 2),
            'loans' => round($loans, 2),
        ];

        return [
            'period' => $cutoff_period,
            'run' => [
                'id' => $run->id,
                'cycle' => $run->cycle,
                'status' => $run->status == 1 ? 'final' : 'draft',
            ],
            'employees' => $rows,
            'totals' => $totals,
            'count' => count($rows),
        ];
    }

    private static function zeroTotals()
    {
        return [
            'headcount' => 0,
            'total_gross' => 0.00,
            'total_deductions' => 0.00,
            'total_net' => 0.00,
            'sss' => 0.00,
            'philhealth' => 0.00,
            'pagibig' => 0.00,
            'withholding_tax' => 0.00,
            'loans' => 0.00,
        ];
    }
}
