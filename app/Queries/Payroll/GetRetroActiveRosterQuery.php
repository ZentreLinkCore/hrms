<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\SalaryHistory;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\DB;

class GetRetroActiveRosterQuery extends Query
{
    /**
     * Fetch the retro-active payroll roster for the current or selected period.
     * Shows employees with historical salary rate adjustments effective prior to this period.
     *
     * @param array $params { idperiod?, from?, to?, department?, status?, adjustment_type?, search? }
     */
    public static function execute($params = [])
    {
        // 1. Resolve period details
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if (!$cutoff_period || empty($cutoff_period['id'])) {
            return [
                'period' => null,
                'gates' => ['tk_closed' => false, 'pay_processed' => false],
                'employees' => [],
                'count' => 0
            ];
        }

        $periodId = $cutoff_period['id'];
        $activePeriod = PayPeriod::find($periodId);
        if (!$activePeriod) {
            return [
                'period' => null,
                'gates' => ['tk_closed' => false, 'pay_processed' => false],
                'employees' => [],
                'count' => 0
            ];
        }

        $periodStart = $activePeriod->period_start;
        $pay_processed = (int) $activePeriod->pay_process_status === 1;
        $tk_closed = (int) $activePeriod->tk_process_status === 1;

        // 2. Fetch active employees
        $activeEmployees = AccountDetailVW::leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.status',
                'vw_accounts_details.salary',
                'vw_accounts_details.daysmonth',
                'employee_status.type as employee_type'
            )
            ->where('vw_accounts_details.status', 1)
            ->get();

        $employeeIds = $activeEmployees->pluck('id')->toArray();

        // 3. Fetch current retro cycle run and details
        $run = PayrollRun::where('idpayperiod', $periodId)
            ->where('cycle', 'retro')
            ->first();

        $currentRunDetails = collect();
        if ($run) {
            $currentRunDetails = PayrollRunDetail::where('idpayrun', $run->id)
                ->whereIn('idacct', $employeeIds)
                ->get()
                ->keyBy('idacct');
        }

        $list = [];

        foreach ($activeEmployees as $employee) {
            // Find salary histories effective before this processing period
            $histories = SalaryHistory::where('idacct', $employee->id)
                ->where('effective_date', '<', $periodStart)
                ->orderBy('effective_date', 'asc')
                ->get();

            if ($histories->isEmpty()) {
                continue; // Not eligible if no history adjustments prior to current period
            }

            $earliestEffectiveDate = $histories->first()->effective_date;

            // Retrieve regular payroll details actually paid in the raise window
            $pastRegularDetails = PayrollRunDetail::select('payroll_run_detail.*', 'pp.period_start', 'pp.period_end')
                ->join('payroll_run as pr', 'payroll_run_detail.idpayrun', '=', 'pr.id')
                ->join('payroll_period as pp', 'payroll_run_detail.idpayperiod', '=', 'pp.id')
                ->where('payroll_run_detail.idacct', $employee->id)
                ->where('pr.cycle', 'regular')
                ->where('pp.period_start', '>=', $earliestEffectiveDate)
                ->where('pp.period_start', '<', $periodStart)
                ->orderBy('pp.period_start', 'asc')
                ->get();

            if ($pastRegularDetails->isEmpty()) {
                continue; // No regular cutoffs paid during raise window, so no retro pay owed yet
            }

            // Retrieve already retro-paid periods to prevent double-paying
            $alreadyRetroPaidPeriodIds = PayrollRunDetail::join('payroll_run as pr', 'payroll_run_detail.idpayrun', '=', 'pr.id')
                ->where('payroll_run_detail.idacct', $employee->id)
                ->where('pr.cycle', 'retro')
                ->where('pr.idpayperiod', '!=', $periodId) // Exclude current run so we can reprocess
                ->pluck('payroll_run_detail.idpayperiod')
                ->toArray();

            $breakdown = [];
            foreach ($pastRegularDetails as $detail) {
                if (in_array($detail->idpayperiod, $alreadyRetroPaidPeriodIds)) {
                    continue; // Skip already paid
                }

                // Find the latest salary adjustment effective for this cutoff
                $applicableHistory = $histories->filter(fn($h) => $h->effective_date <= $detail->period_start)->last();
                if (!$applicableHistory) {
                    continue;
                }

                $newSalary = (float) $applicableHistory->amount;
                $oldSalary = (float) $detail->salary;

                if ($newSalary <= $oldSalary) {
                    continue; // No raise relative to what was paid
                }

                $daysMonth = (float) ($detail->daysmonth ?? $employee->daysmonth ?? 26.0833);
                $oldDailyRate = (float) $detail->daily_rate;
                $newDailyRate = round($newSalary / $daysMonth, 4);
                $rateDiff = round($newDailyRate - $oldDailyRate, 4);

                $workedDays = (float) $detail->worked_hrs / 8;
                $leaveDays = (float) $detail->leave_days;
                $daysPaid = $workedDays + $leaveDays;

                $amountOwed = round($rateDiff * $daysPaid, 2);

                if ($amountOwed > 0) {
                    $breakdown[] = [
                        'period_name' => "{$detail->period_start} to {$detail->period_end}",
                        'days_paid' => $daysPaid,
                        'old_daily_rate' => $oldDailyRate,
                        'new_daily_rate' => $newDailyRate,
                        'daily_rate_diff' => $rateDiff,
                        'amount_owed' => $amountOwed,
                        'idpayperiod' => $detail->idpayperiod
                    ];
                }
            }

            if (empty($breakdown)) {
                continue; // All periods in window already retro-paid or no raises active
            }

            $calculatedGross = array_sum(array_column($breakdown, 'amount_owed'));
            $calculatedTax = round($calculatedGross * 0.10, 2);
            $calculatedNet = round($calculatedGross - $calculatedTax, 2);

            // Check if processed under the current period run
            $detail = $currentRunDetails->get($employee->id);

            if ($pay_processed) {
                $payroll_status = 'Closed';
            } elseif ($detail) {
                $payroll_status = 'Processed';
            } else {
                $payroll_status = 'Pending';
            }

            $retro_amount = $detail ? (float) $detail->basic_pay : null;
            $withholding_tax = $detail ? (float) $detail->withholding_tax : null;
            $net_pay = $detail ? (float) $detail->net_pay : null;
            $last_processed = $detail ? optional($detail->updated_at)->format('Y-m-d H:i:s') : null;
            $breakdown_data = $detail ? ($detail->breakdown_json ?? $breakdown) : $breakdown;

            // Resolve old rate/new rate for UI displays
            $latestHistory = $histories->last();
            $newRate = (float) $latestHistory->amount;

            $prevHistory = SalaryHistory::where('idacct', $employee->id)
                ->where('effective_date', '<', $latestHistory->effective_date)
                ->orderBy('effective_date', 'desc')
                ->first();

            $oldRate = $prevHistory ? (float) $prevHistory->amount : (float) $employee->salary;
            $adjustmentType = $latestHistory->adjustmentType ? $latestHistory->adjustmentType->name : 'Adjustment';

            $list[] = [
                'empid' => $employee->empid,
                'fullname' => $employee->fullname,
                'position' => $employee->position ?? 'N/A',
                'unit' => $employee->unit ?? 'General',
                'employee_type' => $employee->employee_type ?? 'Regular',
                'status' => (int) $employee->status,
                'profile' => null,

                'adjustment_type' => $adjustmentType,
                'effective_date' => $latestHistory->effective_date,
                'old_rate' => $oldRate,
                'new_rate' => $newRate,
                'affected_periods_count' => count($breakdown),

                'retro_amount' => $retro_amount,
                'withholding_tax' => $withholding_tax,
                'net_pay' => $net_pay,

                'payroll_status' => $payroll_status,
                'last_processed' => $last_processed,
                'breakdown' => $breakdown_data,
            ];
        }

        // Apply filters
        if (!empty($params['search'])) {
            $s = strtolower($params['search']);
            $list = array_values(array_filter($list, function ($e) use ($s) {
                return str_contains(strtolower($e['fullname']), $s) || str_contains(strtolower($e['empid']), $s);
            }));
        }

        if (!empty($params['department'])) {
            $dept = $params['department'];
            $list = array_values(array_filter($list, fn($e) => $e['unit'] === $dept));
        }

        if (!empty($params['status'])) {
            $status = $params['status'];
            $list = array_values(array_filter($list, fn($e) => $e['payroll_status'] === $status));
        }

        if (!empty($params['adjustment_type'])) {
            $type = $params['adjustment_type'];
            $list = array_values(array_filter($list, fn($e) => $e['adjustment_type'] === $type));
        }

        return [
            'period' => [
                'id' => $periodId,
                'period_start' => $activePeriod->period_start,
                'period_end' => $activePeriod->period_end,
                'tk_process_status' => (int) $activePeriod->tk_process_status,
                'pay_process_status' => (int) $activePeriod->pay_process_status,
            ],
            'gates' => [
                'tk_closed' => $tk_closed,
                'pay_processed' => $pay_processed,
            ],
            'employees' => $list,
            'count' => count($list),
        ];
    }
}
