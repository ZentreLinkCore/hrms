<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Actions\Payroll\ComputeDailyRateAction;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Queries\Payroll\GetRetroActiveRosterQuery;
use Illuminate\Support\Facades\DB;
use Exception;

class ProcessRetroPayHandler extends Handler
{
    /**
     * Process retroactive pay calculations for selected employees and save run detail rows.
     *
     * @param array $params { emp_ids: array, period: array, idacct: int }
     * @throws Exception
     */
    public static function execute($params = [])
    {
        $empIds = $params['emp_ids'] ?? [];
        $periodParams = $params['period'] ?? [];
        $userId = $params['idacct'] ?? null;

        if (empty($empIds)) {
            throw new Exception("No employees specified for processing.");
        }

        // Map parameters for HandlePayPeriodQuery
        if (isset($periodParams['id']) && !isset($periodParams['idperiod'])) {
            $periodParams['idperiod'] = $periodParams['id'];
        }
        if (isset($periodParams['period_start']) && !isset($periodParams['from'])) {
            $periodParams['from'] = $periodParams['period_start'];
        }
        if (isset($periodParams['period_end']) && !isset($periodParams['to'])) {
            $periodParams['to'] = $periodParams['period_end'];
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

        // Gate checks
        if ($payPeriod->tk_process_status != 1) {
            throw new Exception("Timekeeping for this period is not yet closed. Retro-active payroll cannot be processed.");
        }

        if ($payPeriod->pay_process_status == 1) {
            throw new Exception("This pay period's payroll is already closed and locked.");
        }

        return DB::transaction(function () use ($empIds, $periodId, $userId, $periodParams) {
            // Find or create payroll run header for retro cycle
            $run = PayrollRun::firstOrCreate(
                ['idpayperiod' => $periodId, 'cycle' => 'retro'],
                [
                    'status' => 0,
                    'headcount' => 0,
                    'total_gross' => 0.00,
                    'total_net' => 0.00,
                    'processed_by' => $userId,
                    'processed_at' => now()
                ]
            );

            // Execute roster query to get calculated breakdowns for all eligible employees in the system
            $roster = GetRetroActiveRosterQuery::execute($periodParams);
            $employeesRoster = collect($roster['employees'])->keyBy('empid');

            $processedCount = 0;
            $processedEmpIds = [];

            foreach ($empIds as $empid) {
                $employeeData = $employeesRoster->get($empid);
                if (!$employeeData) {
                    continue; // Skip if not found or not eligible
                }

                // Resolve account ID
                $account = DB::table('vw_accounts_details')->where('empid', $empid)->first();
                if (!$account) {
                    continue;
                }

                // Calculate fresh totals
                $gross = array_sum(array_column($employeeData['breakdown'], 'amount_owed'));
                $tax = round($gross * 0.10, 2);
                $net = round($gross - $tax, 2);

                // Resolve daily + hourly rate from the single source of truth.
                // hourly_rate is NOT-NULL with no default, so it must be provided.
                $rates = ComputeDailyRateAction::execute((float) ($account->salary ?? 0), $account->daysmonth ?? null);

                // Upsert payroll run detail
                PayrollRunDetail::updateOrCreate(
                    [
                        'idpayrun' => $run->id,
                        'idacct' => $account->id,
                    ],
                    [
                        'idpayperiod' => $periodId,
                        'salary' => $employeeData['new_rate'],
                        'daily_rate' => $rates['daily'],
                        'hourly_rate' => $rates['hourly'],
                        'basic_pay' => $gross, // Store retro_amount in basic_pay
                        'gross_pay' => $gross, // Store retro_amount in gross_pay
                        'withholding_tax' => $tax,
                        'net_pay' => $net,
                        'total_deductions' => $tax,
                        'breakdown_json' => $employeeData['breakdown'],
                        'released_at' => null,
                        'released_by' => null,
                    ]
                );

                $processedEmpIds[] = (string) $empid;
                $processedCount++;
            }

            // Update PayrollRun sums
            $allDetails = PayrollRunDetail::where('idpayrun', $run->id)->get();
            $run->update([
                'headcount' => $allDetails->count(),
                'total_gross' => $allDetails->sum('gross_pay'),
                'total_net' => $allDetails->sum('net_pay'),
                'processed_by' => $userId,
                'processed_at' => now(),
            ]);

            // Re-calculate regular cycle run for these employees with apply_retro = true
            // so gross_pay, withholding_tax, total_deductions, and net_pay are updated in regular cycle
            if (!empty($processedEmpIds)) {
                $regularPeriodParams = $periodParams;
                $regularPeriodParams['apply_retro'] = true;
                ProcessPayrollHandler::execute([
                    'emp_ids' => $processedEmpIds,
                    'period'  => $regularPeriodParams,
                    'idacct'  => $userId,
                ]);
            }

            return [
                'success' => true,
                'processed' => $processedCount,
                'total_gross' => (float) $run->total_gross,
                'total_net' => (float) $run->total_net,
                'message' => "Retro active pay processed successfully for {$processedCount} employees."
            ];
        });
    }
}
