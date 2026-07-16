<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Models\PayrollRunDetail;
use App\Models\PayrollRun;
use App\Models\PayPeriod;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;

class GetPayslipRosterQuery extends Query
{
    public static function execute($params = [])
    {
        // 1. Resolve payroll period
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if ($cutoff_period instanceof \Illuminate\Http\JsonResponse || !$cutoff_period || empty($cutoff_period['id'])) {
            return [
                'period' => [
                    'id' => 0,
                    'period_start' => $params['from'] ?? '',
                    'period_end' => $params['to'] ?? '',
                    'pay_process_status' => 0
                ],
                'employees' => [],
                'count' => 0
            ];
        }

        $periodId = $cutoff_period['id'];
        $cycle = $params['cycle'] ?? 'regular';
        $payPeriodRecord = PayPeriod::find($periodId);

        // Release-readiness differs by cycle: regular follows the period lock;
        // final is period-independent, "releasable" once its run is processed.
        if ($cycle === 'final') {
            $finalRun = PayrollRun::where('idpayperiod', $periodId)->where('cycle', 'final')->first();
            $cutoff_period['pay_process_status'] = ($finalRun && !empty($finalRun->processed_at)) ? 1 : 0;
        } else {
            $cutoff_period['pay_process_status'] = $payPeriodRecord ? (int)$payPeriodRecord->pay_process_status : 0;
        }

        // 2. Query payroll run details joined to vw_accounts_details, scoped to the cycle's run
        $query = PayrollRunDetail::query()
            ->join('vw_accounts_details', 'payroll_run_detail.idacct', '=', 'vw_accounts_details.id')
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->where('payroll_run.cycle', $cycle)
            ->where('payroll_run_detail.idpayperiod', $periodId);

        // 3. Apply search filter
        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.position', 'like', "%{$search}%");
            });
        }

        // 4. Apply department filter
        if (!empty($params['department'])) {
            $query->where('vw_accounts_details.unit', $params['department']);
        }

        // 5. Select fields matching the RosterEmployee contract
        $details = $query->select(
            'payroll_run_detail.id as payslip_id',
            'payroll_run_detail.idacct',
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'vw_accounts_details.position',
            'vw_accounts_details.unit as unit',
            'payroll_run_detail.net_pay',
            'payroll_run_detail.released_at'
        )->get();

        $employees = $details->map(function ($row) {
            return [
                'payslip_id' => (string)$row->payslip_id,
                'idacct' => (int)$row->idacct,
                'empid' => $row->empid,
                'fullname' => $row->fullname,
                'position' => $row->position ?? 'N/A',
                'unit' => $row->unit ?? 'General',
                'employee_type' => 'Regular',
                'net_pay' => (float)$row->net_pay,
                'released' => !empty($row->released_at),
            ];
        })->toArray();

        return [
            'period' => $cutoff_period,
            'employees' => $employees,
            'count' => count($employees)
        ];
    }
}
