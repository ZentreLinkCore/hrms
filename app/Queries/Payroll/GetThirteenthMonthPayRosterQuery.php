<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\ThirteenthMonthPeriod;
use App\Handlers\HandleGlobal;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GetThirteenthMonthPayRosterQuery extends Query
{
    public static function execute($params = [])
    {
        $year = isset($params['year']) ? (int) $params['year'] : (int) date('Y');

        $payGroups = HandleGlobal::getFilterPayGroup();
        $departments = collect(HandleGlobal::getFilterUnits())->pluck('text')->filter()->values()->all();
        $employeeTypes = collect(HandleGlobal::getFilterEmployeeStatus())->pluck('text')->filter()->values()->all();

        // 1. Resolve or create a dedicated 13th Month pay period for the year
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

        // Gates: 13th Month processing has no timekeeping dependencies (always closed)
        // and payroll must not be already locked (pay_process_status = 1)
        $tk_closed = true;
        $pay_processed = (int) $payPeriod->pay_process_status === 1;

        $idpaygrp = $params['idpaygrp'] ?? null;

        // 2. Fetch active employees under selected pay group
        $activeEmployeesQuery = AccountDetailVW::leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.profile',
                'vw_accounts_details.status',
                'employee_status.type as employee_type'
            )
            ->where('vw_accounts_details.status', 1);

        if (!empty($idpaygrp)) {
            $activeEmployeesQuery->where('vw_accounts_details.idpaygrp', $idpaygrp);
        }

        $activeEmployees = $activeEmployeesQuery->get();

        $employeeDbIds = $activeEmployees->pluck('id')->toArray();

        // 3. Fetch accountjobs (for hire date & rates)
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

        // 5. Fetch processed 13th month run detail for this year
        $thirteenthRun = PayrollRun::where('idpayperiod', $payPeriod->id)
            ->where('cycle', '13th')
            ->first();

        $processedDetails = collect();
        if ($thirteenthRun) {
            $processedDetails = PayrollRunDetail::where('idpayrun', $thirteenthRun->id)
                ->whereIn('idacct', $employeeDbIds)
                ->get()
                ->keyBy('idacct');
        }

        $list = [];
        foreach ($activeEmployees as $employee) {
            $job = $accountJobs->get($employee->id);
            $basicSum = $yearBasicSums->get($employee->id);
            $deductionSum = $yearDeductionSums->get($employee->id);
            $detail = $processedDetails->get($employee->id);

            $hire_date = $job ? $job->hdate : null;
            $salary = $job ? (float) $job->salary : 0.00;
            $daysMonth = ($job && !empty($job->daysmonth)) ? (float) $job->daysmonth : 26.0833;
            $daily_rate = $salary > 0 && $daysMonth > 0 ? round($salary / $daysMonth, 4) : null;

            // Calculate months worked in this year
            $months_worked = 12;
            if ($hire_date) {
                $hireDate = Carbon::parse($hire_date);
                if ($hireDate->year === $year) {
                    // Hired mid-year: months worked from hire date to December 31
                    $months_worked = 12 - $hireDate->month + 1;
                    if ($hireDate->day > 15) {
                        $months_worked -= 0.5; // subtract half month if hired in second half
                    }
                } elseif ($hireDate->year > $year) {
                    $months_worked = 0; // Not yet hired in this year
                }
            }

            // Total basic earned YTD (Pro Rate)
            $total_basic = $basicSum ? (float) $basicSum->total_basic : 0.00;
            if ($total_basic <= 0 && $salary > 0 && $months_worked > 0) {
                // Fallback: estimate basic salary based on salary * months worked
                $total_basic = $salary * $months_worked;
            }

            // Status gating
            if ($pay_processed) {
                $payroll_status = 'Closed';
            } elseif (!$daily_rate) {
                $payroll_status = 'No Rate';
            } elseif ($total_basic <= 0) {
                $payroll_status = 'No Timesheet';
            } elseif ($detail) {
                $payroll_status = 'Processed';
            } else {
                $payroll_status = 'Pending';
            }

            // Annual Rate group
            $basic_rate = round($salary * 12, 2);
            $pro_rate = $total_basic;

            // Pull persisted values once processed, otherwise keep 13th month fields null until process runs
            $absent_amount = $deductionSum ? (float) $deductionSum->total_absent : 0.00;
            $undertime_amount = $deductionSum ? (float) $deductionSum->total_undertime : 0.00;
            $late_amount = $deductionSum ? (float) $deductionSum->total_late : 0.00;

            if ($detail) {
                $retro = (float) $detail->adjustments;
                $total_annual_salary = round($pro_rate + $retro - $absent_amount - $undertime_amount - $late_amount, 2);
                $gross_amount = (float) $detail->basic_pay;
                $tax_on_excess = (float) $detail->withholding_tax;
                $net_pay = (float) $detail->net_pay;
                $taxThreshold = 90000.00;
                $non_taxable = round(min($gross_amount, $taxThreshold), 2);
                $taxable = round(max(0.00, $gross_amount - $taxThreshold), 2);
                $last_processed = optional($detail->updated_at)->format('Y-m-d H:i:s');
                $breakdown_json = $detail->breakdown_json ?? null;
            } else {
                $retro = null;
                $total_annual_salary = null;
                $gross_amount = null;
                $tax_on_excess = null;
                $net_pay = null;
                $non_taxable = null;
                $taxable = null;
                $last_processed = null;
                $breakdown_json = null;
            }

            $list[] = [
                'empid' => $employee->empid,
                'fullname' => $employee->fullname,
                'position' => $employee->position ?? 'Staff',
                'unit' => $employee->unit ?? 'General',
                'profile' => $employee->profile ?? null,
                'employee_type' => $employee->employee_type ?? 'Regular',
                'status' => (int) $employee->status,

                // 13th month details
                'salary' => round($salary, 2),
                'daily_rate' => $daily_rate ? round($daily_rate, 2) : null,
                'hire_date' => $hire_date,
                'months_worked' => max(0, $months_worked),
                'total_basic_ytd' => round($total_basic, 2),

                // Annual Rate
                'basic_rate' => $basic_rate,
                'pro_rate' => round($pro_rate, 2),

                // Adjustment
                'retro' => $retro !== null ? round($retro, 2) : null,

                // Deductions
                'absent_amount' => round($absent_amount, 2),
                'undertime_amount' => round($undertime_amount, 2),
                'late_amount' => round($late_amount, 2),

                // 13th Month Pay
                'total_annual_salary' => $total_annual_salary !== null ? round($total_annual_salary, 2) : null,
                'non_taxable' => $non_taxable,
                'taxable' => $taxable,

                // 13th Month Net Pay
                'gross_amount' => $gross_amount,
                'thirteenth_month_pay' => $gross_amount,
                'tax_on_excess' => $tax_on_excess,
                'net_pay' => $net_pay,

                'payroll_status' => $payroll_status,
                'last_processed' => $last_processed,
                'breakdown_json' => $breakdown_json
            ];
        }

        return [
            'period' => [
                'year' => $year,
                'tk_process_status' => $tk_closed ? 1 : 0,
                'pay_process_status' => $pay_processed ? 1 : 0
            ],
            'gates' => [
                'tk_closed' => $tk_closed,
                'pay_processed' => $pay_processed
            ],
            'pay_groups' => $payGroups,
            'departments' => $departments,
            'employee_types' => $employeeTypes,
            'employees' => $list,
            'count' => count($list)
        ];
    }
}
