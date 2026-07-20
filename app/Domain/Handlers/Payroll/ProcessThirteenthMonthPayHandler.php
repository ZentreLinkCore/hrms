<?php

namespace App\Domain\Handlers\Payroll;

use App\Domain\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\ThirteenthMonthPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use Illuminate\Support\Facades\Auth;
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
     *   Basic Rate         = current monthly salary × 12 (full annual rate)
     *   Pro Rate           = Σ regular basic salaries actually earned this calendar year
     *   Absent Amount      = Σ regular-cycle absent_deduction this calendar year
     *   Undertime Amount   = Σ regular-cycle undertime_deduction this calendar year
     *   Late Amount        = Σ regular-cycle late_deduction this calendar year
     *   Retro              = HR-entered manual adjustment (params.retro[empid], default 0)
     *   Total Annual Salary = Pro Rate + Retro - Absent Amount - Undertime Amount - Late Amount
     *   Gross Amount       = Total Annual Salary ÷ 12
     *   Non-Taxable        = min(Gross Amount, 90,000 BIR Limit)
     *   Taxable            = max(0, Gross Amount - 90,000 BIR Limit)
     *   Withholding Tax    = Taxable * 12%
     *   Net Pay            = Gross Amount - Withholding Tax
     *
     * Persisted to:
     *   payroll_run (cycle='13th')
     *   payroll_run_detail (basic_pay/gross_pay = gross amount, absent_deduction = absent amount,
     *     undertime_deduction = undertime amount, late_deduction = late amount,
     *     adjustments = retro, withholding_tax/total_deductions = tax, net_pay = net)
     *
     * @param array $params { emp_ids: string[], year: int, idacct: int, retro: array<string,float> }
     */
    public static function execute($params = [])
    {
        $empIds = $params['emp_ids'] ?? [];
        $year = isset($params['year']) ? (int) $params['year'] : (int) date('Y');
        $processedBy = $params['idacct'] ?? Auth::id();
        $retroInput = $params['retro'] ?? [];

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

        // 4b. Fetch regular-cycle attendance deductions (absent, undertime, late) earned by each employee across this year
        $yearDeductionSums = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run.cycle', 'regular')
            ->where('payroll_period.year_end', $year)
            ->whereIn('payroll_run_detail.idacct', $employeeDbIds)
            ->groupBy('payroll_run_detail.idacct')
            ->select(
                'payroll_run_detail.idacct',
                DB::raw('SUM(payroll_run_detail.absent_deduction) as total_absent'),
                DB::raw('SUM(payroll_run_detail.undertime_deduction) as total_undertime'),
                DB::raw('SUM(payroll_run_detail.late_deduction) as total_late')
            )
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
            $yearDeductionSums,
            $retroInput,
            $run,
            $payPeriod,
            $year,
            $processedBy,
            &$processed
        ) {
            foreach ($employees as $employee) {
                $job = $accountJobs->get($employee->id);
                $basicSum = $yearBasicSums->get($employee->id);
                $deductionSum = $yearDeductionSums->get($employee->id);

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

                // Total basic earned YTD (Pro Rate)
                $total_basic = $basicSum ? (float) $basicSum->total_basic : 0.00;
                if ($total_basic <= 0 && $salary > 0 && $months_worked > 0) {
                    $total_basic = $salary * $months_worked;
                }

                // Annual Rate group
                $basic_rate = round($salary * 12, 2);
                $pro_rate = $total_basic;

                // Adjustment / Deductions group
                $absent_amount = $deductionSum ? (float) $deductionSum->total_absent : 0.00;
                $undertime_amount = $deductionSum ? (float) $deductionSum->total_undertime : 0.00;
                $late_amount = $deductionSum ? (float) $deductionSum->total_late : 0.00;
                $retro = (float) ($retroInput[$employee->empid] ?? 0.00);
                $total_annual_salary = round($pro_rate + $retro - $absent_amount - $undertime_amount - $late_amount, 2);

                // 13th Month Net Pay group
                $gross = round($total_annual_salary / 12, 2);

                $taxThreshold = 90000.00;
                $non_taxable = min($gross, $taxThreshold);
                $taxable = max(0.00, $gross - $taxThreshold);
                $tax = round($taxable * 0.12, 2);

                $net = round($gross - $tax, 2);

                // Write calculation breakdown detail
                $breakdown = [
                    'basic_rate' => $basic_rate,
                    'pro_rate' => $pro_rate,
                    'retro' => $retro,
                    'absent_amount' => $absent_amount,
                    'undertime_amount' => $undertime_amount,
                    'late_amount' => $late_amount,
                    'total_annual_salary' => $total_annual_salary,
                    'months_worked' => max(0, $months_worked),
                    'non_taxable' => $non_taxable,
                    'taxable' => $taxable,
                    'gross_amount' => $gross,
                    'withholding_tax' => $tax,
                    'net_pay' => $net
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

                        // Deductions / Adjustments
                        'absent_deduction' => $absent_amount,
                        'undertime_deduction' => $undertime_amount,
                        'late_deduction' => $late_amount,
                        'adjustments' => $retro,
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
