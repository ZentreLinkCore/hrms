<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use App\Models\PayrollBonusRun;
use App\Models\PayrollBonusRunDetail;
use App\Models\PayrollEntry;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\TransLog;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Exception;

class ProcessSpecialPayHandler extends Handler
{
    public static function execute($params = [])
    {
        $empIds = $params['emp_ids'] ?? [];
        $periodParams = $params['period'] ?? [];

        if (empty($empIds)) {
            throw new Exception("No employees specified for special pay processing.");
        }

        // Resolve pay period
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($periodParams);
        if (!$cutoff_period || empty($cutoff_period['id'])) {
            throw new Exception("Target pay period not found.");
        }

        $periodId = $cutoff_period['id'];
        $payPeriod = PayPeriod::find($periodId);
        if (!$payPeriod) {
            throw new Exception("Target pay period not found in database.");
        }

        if ($payPeriod->tk_process_status != 1) {
            throw new Exception("Timekeeping for this period is not yet closed. Special pay cannot be processed.");
        }

        if ($payPeriod->pay_process_status == 1) {
            throw new Exception("This pay period's payroll is already closed and locked.");
        }

        $statutory_enabled = !empty($periodParams['statutory_enabled']) || !empty($params['statutory_enabled']);

        // Fetch accounts
        $employees = AccountDetailVW::whereIn('empid', $empIds)
            ->where('status', 1)
            ->get();

        $employeeIds = $employees->pluck('id')->toArray();

        // Fetch payroll_entry items if table exists
        $entriesByAccount = collect();
        if (Schema::hasTable('payroll_entry')) {
            $entriesByAccount = PayrollEntry::where('idpayperiod', $periodId)
                ->whereIn('idacct', $employeeIds)
                ->get()
                ->groupBy('idacct');
        }

        $accountJobs = DB::table('accountjob')
            ->whereIn('idacct', $employeeIds)
            ->get()
            ->keyBy('idacct');

        $firstEntry = $entriesByAccount->flatten()->first();

        // Resolve or create payroll_bonus_run header for kind='special'
        $bonusRun = PayrollBonusRun::firstOrCreate(
            ['idpayperiod' => $periodId, 'kind' => 'special'],
            [
                'idtranstype' => $firstEntry?->idtranstype,
                'name' => 'Special Pay Run',
                'mode' => 'separate',
                'total_amount' => 0.00,
                'headcount' => 0,
                'status' => 1,
                'created_by' => $params['idacct'] ?? null,
            ]
        );

        $processed = 0;

        DB::transaction(function () use ($employees, $entriesByAccount, $accountJobs, $bonusRun, $periodId, $cutoff_period, $statutory_enabled, $params, &$processed) {
            foreach ($employees as $employee) {
                $empEntries = $entriesByAccount->get($employee->id, collect());
                $job = $accountJobs->get($employee->id);

                $gross_pay = 0.00;
                $special_deductions = 0.00;
                $breakdownItems = [];

                foreach ($empEntries as $entry) {
                    $amount = (float) $entry->amount;
                    if ($entry->kind === 'earning') {
                        $gross_pay += $amount;
                    } else {
                        $special_deductions += $amount;
                    }

                    $breakdownItems[] = [
                        'id' => $entry->id,
                        'description' => $entry->description,
                        'kind' => $entry->kind,
                        'source' => $entry->source,
                        'amount' => $amount,
                        'taxable' => (bool) $entry->taxable,
                    ];
                }

                // Calculate statutory deductions if contribution-bearing toggle enabled
                $sss = 0.00;
                $philhealth = 0.00;
                $pagibig = 0.00;

                if ($statutory_enabled && $job) {
                    $periodType = (int) ($cutoff_period['period_type'] ?? 1);
                    $sss_periods = json_decode($job->sss_period_type, true) ?? [];
                    if (in_array($periodType, $sss_periods) || in_array((string)$periodType, $sss_periods)) {
                        $sss = round((float) ($job->sss_amount ?? 0), 2);
                    }
                    $philhealth_periods = json_decode($job->philhealth_period_type, true) ?? [];
                    if (in_array($periodType, $philhealth_periods) || in_array((string)$periodType, $philhealth_periods)) {
                        $philhealth = round((float) ($job->philhealth_amount ?? 0), 2);
                    }
                    $ibig_periods = json_decode($job->ibig_period_type, true) ?? [];
                    if (in_array($periodType, $ibig_periods) || in_array((string)$periodType, $ibig_periods)) {
                        $pagibig = round((float) ($job->ibig_amount ?? 0), 2);
                    }
                }

                $statutory_total = round($sss + $philhealth + $pagibig, 2);
                $total_deductions = round($special_deductions + $statutory_total, 2);
                $gross_pay = round($gross_pay, 2);
                $net_pay = round($gross_pay - $total_deductions, 2);

                // Save employee detail ONLY into payroll_bonus_run_detail
                PayrollBonusRunDetail::updateOrCreate(
                    ['idbonusrun' => $bonusRun->id, 'idacct' => $employee->id],
                    [
                        'idpayperiod' => $periodId,
                        'idtranstype' => $empEntries->first()?->idtranstype,
                        'gross_amount' => $gross_pay,
                        'taxable_amount' => $gross_pay,
                        'tax_amount' => 0.00,
                        'net_amount' => $net_pay,
                        'status' => 1,
                    ]
                );

                // Update entry status to processed
                if ($empEntries->isNotEmpty()) {
                    PayrollEntry::whereIn('id', $empEntries->pluck('id'))->update(['status' => 2]);
                }

                $processed++;
            }

            // Update bonus run header totals
            if ($processed > 0) {
                $bonusRun->headcount = PayrollBonusRunDetail::where('idbonusrun', $bonusRun->id)->count();
                $bonusRun->total_amount = PayrollBonusRunDetail::where('idbonusrun', $bonusRun->id)->sum('net_amount');
                $bonusRun->save();
            }
        });

        // Audit Trail
        if ($processed > 0) {
            try {
                $action = "Processed special pay run #{$bonusRun->id} — {$processed} employee(s)";
                TransLog::logAction($action, [], [
                    'idbonusrun' => $bonusRun->id,
                    'idpayperiod' => $periodId,
                    'kind' => 'special',
                    'processed' => $processed,
                    'total_amount' => (float) $bonusRun->total_amount,
                ], 'Payroll Processing', null, 0);
            } catch (Exception $e) {
                Log::warning('[SPECIAL-PAY-PROCESS] Audit log (translog) failed', ['error' => $e->getMessage()]);
            }
        }

        return [
            'idpayrun' => $bonusRun->id,
            'processed' => $processed,
            'total_gross' => (float) $bonusRun->total_amount,
            'total_net' => (float) $bonusRun->total_amount,
        ];
    }
}
