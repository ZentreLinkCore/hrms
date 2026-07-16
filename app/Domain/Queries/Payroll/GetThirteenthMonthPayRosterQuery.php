<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\ThirteenthMonthPeriod;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GetThirteenthMonthPayRosterQuery extends Query
{
    public static function execute($params = [])
    {
        $year = isset($params['year']) ? (int) $params['year'] : (int) date('Y');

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

        // 2. Fetch active employees
        $activeEmployees = AccountDetailVW::leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.status',
                'employee_status.type as employee_type'
            )
            ->where('vw_accounts_details.status', 1)
            ->get();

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

            // Total basic earned YTD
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

            // Extract calculations if processed, otherwise null (pending)
            $thirteenth_month_pay = $detail ? (float) $detail->basic_pay : null;
            $tax_on_excess = $detail ? (float) $detail->withholding_tax : null;
            $net_pay = $detail ? (float) $detail->net_pay : null;
            $last_processed = $detail ? optional($detail->updated_at)->format('Y-m-d H:i:s') : null;
            $breakdown_json = $detail?->breakdown_json ?? null;

            $list[] = [
                'empid' => $employee->empid,
                'fullname' => $employee->fullname,
                'position' => $employee->position ?? 'N/A',
                'unit' => $employee->unit ?? 'General',
                'employee_type' => $employee->employee_type ?? 'Regular',
                'status' => (int) $employee->status,
                'profile' => null,

                // 13th month details
                'hire_date' => $hire_date,
                'months_worked' => max(0, $months_worked),
                'total_basic_ytd' => round($total_basic, 2),
                'thirteenth_month_pay' => $thirteenth_month_pay,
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
            'employees' => $list,
            'count' => count($list)
        ];
    }
}
