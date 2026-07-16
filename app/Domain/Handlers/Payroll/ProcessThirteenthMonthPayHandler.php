<?php

namespace App\Domain\Handlers\Payroll;

use App\Domain\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\ThirteenthMonthPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Exception;

class ProcessThirteenthMonthPayHandler extends Handler
{
    /**
     * Calculate and persist 13th-month pay allocations for selected active employees.
     *
     * Computes:
     *   Gross = (Σ regular basic salaries earned this calendar year) ÷ 12
     *   Tax on Excess = max(0, Gross - 90,000 BIR Limit) * 12%
     *   Net = Gross - Tax on Excess
     *
     * Persisted to:
     *   payroll_run (cycle='13th')
     *   payroll_run_detail (with basic_pay = gross, withholding_tax = tax, net_pay = net)
     *
     * @param array $params { emp_ids: string[], year: int, idacct: int }
     */
    public static function execute($params = [])
    {
        $empIds = $params['emp_ids'] ?? [];
        $year = isset($params['year']) ? (int) $params['year'] : (int) date('Y');
        $processedBy = $params['idacct'] ?? null;

        if (empty($empIds)) {
            throw new Exception('No employees selected for 13th month pay processing.');
        }

        Log::info('[13TH-MONTH-PAY-PROCESS] Start', ['requested' => count($empIds), 'year' => $year]);

        // 1. Resolve or create a dedicated 13th Month pay period to anchor this run
        $payPeriod = ThirteenthMonthPeriod::firstOrCreate(
            ['year' => $year],
            [
                'period_start' => "{$year}-01-01",
                'period_end' => "{$year}-12-31",
                'paydate' => "{$year}-12-15",
                'pay_process_status' => 0,
                'status' => 1
            ]
        );

        // Gate: period must not be locked
        if ((int) $payPeriod->pay_process_status === 1) {
            throw new Exception("Payroll is already closed and locked for the year {$year}.");
        }

        // 2. Load employees
        $employees = AccountDetailVW::whereIn('empid', $empIds)->get();
        $employeeDbIds = $employees->pluck('id')->toArray();

        // 3. Load accountjobs
        $accountJobs = DB::table('accountjob')
            ->whereIn('idacct', $employeeDbIds)
            ->get()
            ->keyBy('idacct');

        // 4. Fetch regular basic salaries earned by each employee across this year
        $yearBasicSums = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run.cycle', 'regular')
            ->where('payroll_period.year_end', $year)
            ->whereIn('payroll_run_detail.idacct', $employeeDbIds)
            ->groupBy('payroll_run_detail.idacct')
            ->select('payroll_run_detail.idacct', DB::raw('SUM(payroll_run_detail.basic_pay) as total_basic'))
            ->get()
            ->keyBy('idacct');

        // 5. Resolve or create the 13th-month payroll_run header
        $run = PayrollRun::firstOrCreate(
            ['idpayperiod' => $payPeriod->id, 'cycle' => '13th'],
            [
                'status' => 0,
                'headcount' => 0,
                'total_gross' => 0.00,
                'total_net' => 0.00,
                'processed_by' => $processedBy,
                'processed_at' => now()
            ]
        );

        $processed = 0;

        DB::transaction(function () use (
            $employees,
            $accountJobs,
            $yearBasicSums,
            $run,
            $payPeriod,
            $year,
            &$processed
        ) {
            foreach ($employees as $employee) {
                $job = $accountJobs->get($employee->id);
                $basicSum = $yearBasicSums->get($employee->id);

                $salary = $job ? (float) $job->salary : 0.00;
                $daysMonth = ($job && !empty($job->daysmonth)) ? (float) $job->daysmonth : 26.0833;
                $dailyRate = $salary > 0 && $daysMonth > 0 ? round($salary / $daysMonth, 4) : 0.00;
                $hourlyRate = round($dailyRate / 8, 4);

                $hire_date = $job ? $job->hdate : null;

                // Calculate months worked in this year
                $months_worked = 12;
                if ($hire_date) {
                    $hireDate = Carbon::parse($hire_date);
                    if ($hireDate->year === $year) {
                        $months_worked = 12 - $hireDate->month + 1;
                        if ($hireDate->day > 15) {
                            $months_worked -= 0.5;
                        }
                    } elseif ($hireDate->year > $year) {
                        $months_worked = 0;
                    }
                }

                // Total basic earned YTD
                $total_basic = $basicSum ? (float) $basicSum->total_basic : 0.00;
                if ($total_basic <= 0 && $salary > 0 && $months_worked > 0) {
                    $total_basic = $salary * $months_worked;
                }

                // Compute gross 13th month: total_basic_ytd / 12
                $gross = round($total_basic / 12, 2);

                // Compute tax on excess over statutory limit (₱90,000)
                $taxThreshold = 90000.00;
                $excess = max(0.00, $gross - $taxThreshold);
                $tax = round($excess * 0.12, 2);

                $net = round($gross - $tax, 2);

                // Write calculation breakdown detail
                $breakdown = [
                    'total_basic_ytd' => $total_basic,
                    'months_worked' => max(0, $months_worked),
                    'gross' => $gross,
                    'tax' => $tax,
                    'net' => $net
                ];

                PayrollRunDetail::updateOrCreate(
                    ['idpayrun' => $run->id, 'idacct' => $employee->id],
                    [
                        'idpayperiod' => $payPeriod->id,
                        'salary' => $salary,
                        'daily_rate' => $dailyRate,
                        'hourly_rate' => $hourlyRate,
                        'worked_hrs' => 0.00,
                        'late_hrs' => 0.00,
                        'ut_hrs' => 0.00,
                        'absent_days' => 0.00,
                        'leave_days' => 0.00,

                        // 13th month earnings
                        'basic_pay' => $gross,
                        'gross_pay' => $gross,
                        'thirteenth_month_prorated' => $gross, // also write to specific column

                        // Deductions
                        'withholding_tax' => $tax,
                        'total_deductions' => $tax,

                        // Summary
                        'net_pay' => $net,
                        'breakdown_json' => $breakdown
                    ]
                );

                $processed++;
            }

            // Update payroll_run totals
            $totals = PayrollRunDetail::where('idpayrun', $run->id)
                ->select(
                    DB::raw('COUNT(id) as headcount'),
                    DB::raw('SUM(gross_pay) as total_gross'),
                    DB::raw('SUM(net_pay) as total_net')
                )
                ->first();

            $run->update([
                'headcount' => $totals->headcount ?? 0,
                'total_gross' => $totals->total_gross ?? 0.00,
                'total_net' => $totals->total_net ?? 0.00
            ]);
        });

        Log::info('[13TH-MONTH-PAY-PROCESS] Complete', [
            'processed' => $processed,
            'run_id' => $run->id,
            'total_gross' => $run->total_gross,
            'total_net' => $run->total_net
        ]);

        return [
            'success' => true,
            'processed_count' => $processed,
            'idpayrun' => $run->id,
            'total_gross' => (float) $run->total_gross,
            'total_net' => (float) $run->total_net,
            'message' => "Successfully processed 13th month calculations for {$processed} employee(s)."
        ];
    }
}
