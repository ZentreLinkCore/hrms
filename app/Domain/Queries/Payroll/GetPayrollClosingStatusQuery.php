<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Models\ThirteenthMonthPeriod;
use Carbon\Carbon;

class GetPayrollClosingStatusQuery extends Query
{
    public static function execute($params = [])
    {
        // 1. Resolve parameters
        if (empty($params['from']) && empty($params['to'])
            && !empty($params['period_key']) && str_contains($params['period_key'], '_')) {
            [$params['from'], $params['to']] = explode('_', $params['period_key']);
        }

        $cycle = $params['cycle'] ?? 'regular';

        if ($cycle === '13th') {
            $year = date('Y');
            if (!empty($params['from'])) {
                $year = Carbon::parse($params['from'])->year;
            } elseif (!empty($params['year'])) {
                $year = (int)$params['year'];
            }

            $payPeriod = ThirteenthMonthPeriod::where('year', $year)->first();
            if (!$payPeriod) {
                return [
                    'status' => 'Open',
                    'tk_status' => 'Closed',
                    'totalEmployees' => 0,
                    'processedCount' => 0,
                    'pendingCount' => 0,
                    'exceptionsCount' => 0,
                    'totalGross' => 0,
                    'totalNet' => 0,
                    'period' => null
                ];
            }

            $activeCount = AccountDetailVW::where('status', 1)->count();
            $run = PayrollRun::where('idpayperiod', $payPeriod->id)
                ->where('cycle', '13th')
                ->first();

            $processedCount = $run ? $run->headcount : 0;
            $payProcessStatus = (int) $payPeriod->pay_process_status;

            return [
                'status' => $payProcessStatus == 1 ? 'Closed' : 'Open',
                'tk_status' => 'Closed',
                'totalEmployees' => $activeCount,
                'processedCount' => $processedCount,
                'pendingCount' => max(0, $activeCount - $processedCount),
                'exceptionsCount' => 0,
                'totalGross' => $run ? (float) $run->total_gross : 0.00,
                'totalNet' => $run ? (float) $run->total_net : 0.00,
                'period' => [
                    'id' => $payPeriod->id,
                    'period_start' => $payPeriod->period_start,
                    'period_end' => $payPeriod->period_end,
                    'tk_process_status' => 1,
                    'pay_process_status' => $payProcessStatus,
                ]
            ];
        }

        // 2. Handle cutoff period resolution
        $cutoff = HandlePayPeriodQuery::handlePeriod($params);
        if (!is_array($cutoff) || empty($cutoff['id'])) {
            return [
                'status' => 'Open',
                'tk_status' => 'Open',
                'totalEmployees' => 0,
                'processedCount' => 0,
                'pendingCount' => 0,
                'exceptionsCount' => 0,
                'totalGross' => 0,
                'totalNet' => 0,
                'period' => null
            ];
        }

        $periodId = $cutoff['id'];

        // 3. Retrieve actual database columns for gating
        $payPeriod = PayPeriod::find($periodId);
        $payProcessStatus = $payPeriod ? (int) $payPeriod->pay_process_status : 0;
        $tkProcessStatus = $payPeriod ? (int) $payPeriod->tk_process_status : 0;

        // Add support for UI review simulation
        if (isset($params['tk_open']) && ($params['tk_open'] === 'true' || $params['tk_open'] === true)) {
            $tkProcessStatus = 0;
        }

        // 4. Count active roster employees
        $activeCount = AccountDetailVW::where('status', 1)->count();

        // 5. Query active regular payroll run & details
        $run = PayrollRun::where('idpayperiod', $periodId)
            ->where('cycle', 'regular')
            ->first();

        $processedCount = 0;
        if ($run) {
            $processedCount = PayrollRunDetail::where('idpayrun', $run->id)->count();
        }

        // 6. Gather exceptions count
        $exceptionsCount = count(GetPayrollExceptionsQuery::execute($params));

        return [
            'status' => $payProcessStatus == 1 ? 'Closed' : 'Open',
            'tk_status' => $tkProcessStatus == 1 ? 'Closed' : 'Open',
            'totalEmployees' => $activeCount,
            'processedCount' => $processedCount,
            'pendingCount' => max(0, $activeCount - $processedCount),
            'exceptionsCount' => $exceptionsCount,
            'totalGross' => $run ? (float) $run->total_gross : 0.00,
            'totalNet' => $run ? (float) $run->total_net : 0.00,
            'period' => [
                'id' => $cutoff['id'],
                'period_start' => $cutoff['period_start'],
                'period_end' => $cutoff['period_end'],
                'tk_process_status' => $tkProcessStatus,
                'pay_process_status' => $payProcessStatus,
            ]
        ];
    }
}
