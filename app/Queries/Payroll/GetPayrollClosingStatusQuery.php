<?php

namespace App\Queries\Payroll;

use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\ThirteenthMonthPeriod;
use App\Models\YearEndPeriod;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Queries\Query;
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
            $pendingCount = max(0, $activeCount - $processedCount);
            $totalGross = $run ? (float) $run->total_gross : 0.00;
            $totalNet = $run ? (float) $run->total_net : 0.00;

            return [
                'status' => $payProcessStatus === 1 ? 'Closed' : ($processedCount > 0 ? 'Processed' : 'Open'),
                'tk_status' => 'Closed',
                'totalEmployees' => $activeCount,
                'processedCount' => $processedCount,
                'pendingCount' => $pendingCount,
                'exceptionsCount' => 0,
                'totalGross' => $totalGross,
                'totalNet' => $totalNet,
                'period' => [
                    'id' => $payPeriod->id,
                    'year' => $payPeriod->year,
                    'period_start' => $payPeriod->period_start,
                    'period_end' => $payPeriod->period_end,
                    'paydate' => $payPeriod->paydate,
                    'pay_process_status' => $payProcessStatus,
                    'tk_process_status' => 1
                ]
            ];
        }

        if ($cycle === 'year_end') {
            $year = date('Y');
            if (!empty($params['from'])) {
                $year = Carbon::parse($params['from'])->year;
            } elseif (!empty($params['year'])) {
                $year = (int)$params['year'];
            }

            $payPeriod = YearEndPeriod::where('year', $year)->first();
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
                ->where('cycle', 'year_end')
                ->first();

            $processedCount = 0;
            $totalGross = 0;
            $totalNet = 0;

            if ($run) {
                $processedCount = PayrollRunDetail::where('idpayrun', $run->id)->count();
                $totalGross = (float) $run->total_gross;
                $totalNet = (float) $run->total_net;
            }

            $pendingCount = max(0, $activeCount - $processedCount);
            $payProcessStatus = (int) $payPeriod->pay_process_status;

            return [
                'status' => $payProcessStatus === 1 ? 'Closed' : ($processedCount > 0 ? 'Processed' : 'Open'),
                'tk_status' => 'Closed',
                'totalEmployees' => $activeCount,
                'processedCount' => $processedCount,
                'pendingCount' => $pendingCount,
                'exceptionsCount' => 0,
                'totalGross' => $totalGross,
                'totalNet' => $totalNet,
                'period' => [
                    'id' => $payPeriod->id,
                    'year' => $payPeriod->year,
                    'period_start' => $payPeriod->period_start,
                    'period_end' => $payPeriod->period_end,
                    'paydate' => $payPeriod->paydate,
                    'pay_process_status' => $payProcessStatus,
                    'tk_process_status' => 1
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
        $payStatus = $payPeriod ? (int) $payPeriod->status : 0;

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

        // 6. Gather exceptions count & pending retro count
        $exceptionsCount = count(GetPayrollExceptionsQuery::execute($params));

        $isSeparateMode = \App\Support\PayrollPolicy::get('retro_pay_mode', 'separate') !== 'merged';
        $pendingRetroCount = 0;
        if ($isSeparateMode && $payPeriod) {
            $retroRun = PayrollRun::where('idpayperiod', $periodId)->where('cycle', 'retro')->first();
            $retroProcessedIds = $retroRun ? PayrollRunDetail::where('idpayrun', $retroRun->id)->pluck('idacct')->toArray() : [];
            
            $activeAccountIds = AccountDetailVW::where('status', 1)->pluck('id');
            $employeesWithRaise = \App\Models\SalaryHistory::whereIn('idacct', $activeAccountIds)
                ->where('status', 1)
                ->where('effective_date', '<=', $payPeriod->period_end)
                ->pluck('idacct')
                ->unique();
                
            $pendingRetroCount = $employeesWithRaise->reject(fn($id) => in_array($id, $retroProcessedIds))->count();
        }

        return [
            'status' => $payStatus == 1 ? 'Closed' : 'Open',
            'tk_status' => $tkProcessStatus == 1 ? 'Closed' : 'Open',
            'totalEmployees' => $activeCount,
            'processedCount' => $processedCount,
            'pendingCount' => max(0, $activeCount - $processedCount),
            'pendingRetroCount' => $pendingRetroCount,
            'exceptionsCount' => $exceptionsCount,
            'totalGross' => $run ? (float) $run->total_gross : 0.00,
            'totalNet' => $run ? (float) $run->total_net : 0.00,
            'period' => [
                'id' => $cutoff['id'],
                'period_start' => $cutoff['period_start'],
                'period_end' => $cutoff['period_end'],
                'tk_process_status' => $tkProcessStatus,
                'pay_process_status' => $payProcessStatus,
                'status' => $payStatus
            ]
        ];
    }
}
