<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use App\Models\PayrollBonusRun;
use App\Models\PayrollBonusRunDetail;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\PayrollEntry;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GetSpecialPayRosterQuery extends Query
{
    /**
     * Fetch special pay roster for the given pay period.
     * Special pay aggregates special payroll entries (bonus, incentive, allowance, manual correction).
     *
     * @param array $params { idperiod?, from?, to?, department?, status?, entry_source?, search?, statutory_enabled? }
     */
    public static function execute($params = [])
    {
        // 1. Resolve cutoff period
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if (!$cutoff_period || empty($cutoff_period['id'])) {
            return [
                'period' => [
                    'id' => 0,
                    'period_start' => $params['from'] ?? '',
                    'period_end' => $params['to'] ?? '',
                    'pay_process_status' => 0
                ],
                'gates' => ['tk_closed' => false, 'pay_processed' => false, 'statutory_enabled' => false],
                'employees' => [],
                'count' => 0
            ];
        }

        $periodId = $cutoff_period['id'];
        $payPeriod = PayPeriod::find($periodId);
        $tk_closed = $payPeriod && (int) $payPeriod->tk_process_status === 1;
        $pay_processed = $payPeriod && (int) $payPeriod->pay_process_status === 1;
        $statutory_enabled = !empty($params['statutory_enabled']);

        if (!$tk_closed) {
            return [
                'period' => $cutoff_period,
                'gates' => [
                    'tk_closed' => false,
                    'pay_processed' => $pay_processed,
                    'statutory_enabled' => $statutory_enabled
                ],
                'employees' => [],
                'count' => 0
            ];
        }

        // 2. Fetch active employees
        $activeEmployees = AccountDetailVW::leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.status'
            )
            ->where('vw_accounts_details.status', 1)
            ->get();

        $employeeIds = $activeEmployees->pluck('id')->toArray();

        // 3. Fetch special payroll entries if table exists
        $entriesByAccount = collect();
        if (Schema::hasTable('payroll_entry')) {
            $entriesByAccount = PayrollEntry::where('idpayperiod', $periodId)
                ->whereIn('idacct', $employeeIds)
                ->get()
                ->groupBy('idacct');
        }

        // 4. Fetch special bonus run header and details (from dedicated bonus tables)
        $bonusRun = PayrollBonusRun::where('idpayperiod', $periodId)
            ->where('kind', 'special')
            ->first();

        $bonusDetails = collect();
        if ($bonusRun) {
            $bonusDetails = PayrollBonusRunDetail::where('idbonusrun', $bonusRun->id)
                ->whereIn('idacct', $employeeIds)
                ->get()
                ->keyBy('idacct');
        }

        // Fallback for older runs if any exists in payroll_run
        if ($bonusDetails->isEmpty()) {
            $run = PayrollRun::where('idpayperiod', $periodId)
                ->where('cycle', 'special')
                ->first();
            if ($run) {
                $bonusDetails = PayrollRunDetail::where('idpayrun', $run->id)
                    ->whereIn('idacct', $employeeIds)
                    ->get()
                    ->keyBy('idacct');
            }
        }

        // 5. Fetch accountjobs (for statutory calculations if enabled)
        $accountJobs = DB::table('accountjob')
            ->whereIn('idacct', $employeeIds)
            ->get()
            ->keyBy('idacct');

        $list = [];

        foreach ($activeEmployees as $employee) {
            $empEntries = $entriesByAccount->get($employee->id, collect());
            $detail = $bonusDetails->get($employee->id);
            $job = $accountJobs->get($employee->id);

            // Filter items
            $specialItems = $empEntries->map(function ($item) {
                return [
                    'id' => $item->id,
                    'description' => $item->description,
                    'kind' => $item->kind,
                    'amount' => (float) $item->amount,
                    'source' => $item->source,
                    'taxable' => (bool) $item->taxable,
                ];
            })->values()->toArray();

            $itemsCount = count($specialItems);

            // Skip employees with no special items and no existing special run detail
            if ($itemsCount === 0 && !$detail) {
                continue;
            }

            $primarySource = !empty($specialItems) ? ucfirst($specialItems[0]['source']) : 'Manual';

            // Calculate amounts
            $calcEarnings = 0.00;
            $calcSpecialDeductions = 0.00;
            foreach ($specialItems as $it) {
                if ($it['kind'] === 'earning') {
                    $calcEarnings += $it['amount'];
                } else {
                    $calcSpecialDeductions += $it['amount'];
                }
            }

            // Statutory deductions (if contribution-bearing toggle enabled)
            $statutoryDeductions = 0.00;
            if ($statutory_enabled && $job) {
                $periodType = (int) ($cutoff_period['period_type'] ?? 1);
                $sss_periods = json_decode($job->sss_period_type, true) ?? [];
                if (in_array($periodType, $sss_periods) || in_array((string)$periodType, $sss_periods)) {
                    $statutoryDeductions += (float) ($job->sss_amount ?? 0);
                }
                $philhealth_periods = json_decode($job->philhealth_period_type, true) ?? [];
                if (in_array($periodType, $philhealth_periods) || in_array((string)$periodType, $philhealth_periods)) {
                    $statutoryDeductions += (float) ($job->philhealth_amount ?? 0);
                }
                $ibig_periods = json_decode($job->ibig_period_type, true) ?? [];
                if (in_array($periodType, $ibig_periods) || in_array((string)$periodType, $ibig_periods)) {
                    $statutoryDeductions += (float) ($job->ibig_amount ?? 0);
                }
            }

            $gross_pay = $detail ? (float) ($detail->gross_amount ?? $detail->gross_pay ?? 0.00) : ($itemsCount > 0 ? round($calcEarnings, 2) : null);
            $special_deductions = round($calcSpecialDeductions, 2);
            $net_pay = $detail ? (float) ($detail->net_amount ?? $detail->net_pay ?? 0.00) : ($gross_pay !== null ? round($gross_pay - ($special_deductions + $statutoryDeductions), 2) : null);
            $total_deductions = $detail ? round($gross_pay - $net_pay, 2) : ($itemsCount > 0 ? round($special_deductions + $statutoryDeductions, 2) : null);

            // Determine status
            if ($pay_processed) {
                $payroll_status = 'Closed';
            } elseif ($detail) {
                $payroll_status = 'Processed';
            } elseif ($itemsCount > 0) {
                $payroll_status = 'Pending';
            } else {
                $payroll_status = 'No Items';
            }

            $list[] = [
                'empid' => $employee->empid,
                'fullname' => $employee->fullname,
                'profile' => null,
                'position' => $employee->position ?? 'N/A',
                'unit' => $employee->unit ?? 'General',
                'entry_source' => $primarySource,
                'special_items_count' => $itemsCount,
                'special_items' => $specialItems,
                'gross_pay' => $gross_pay,
                'statutory_deductions' => round($statutoryDeductions, 2),
                'special_deductions' => $special_deductions,
                'total_deductions' => $total_deductions,
                'net_pay' => $net_pay,
                'payroll_status' => $payroll_status,
                'contribution_bearing' => $statutory_enabled,
            ];
        }

        return [
            'period' => $cutoff_period,
            'gates' => [
                'tk_closed' => $tk_closed,
                'pay_processed' => $pay_processed,
                'statutory_enabled' => $statutory_enabled,
            ],
            'employees' => $list,
            'count' => count($list),
        ];
    }
}
