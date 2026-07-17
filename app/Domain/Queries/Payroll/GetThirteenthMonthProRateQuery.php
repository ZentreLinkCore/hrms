<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayrollRunDetail;
use App\Models\PayrollRun;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GetThirteenthMonthProRateQuery extends Query
{
    public static function execute($params = [])
    {
        $year = isset($params['year']) ? (int) $params['year'] : (int) date('Y');

        // 1. Fetch active employees
        $activeEmployees = AccountDetailVW::query()
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.unit',
                'vw_accounts_details.status'
            )
            ->where('vw_accounts_details.status', 1)
            ->get();

        $employeeDbIds = $activeEmployees->pluck('id')->toArray();

        // 2. Fetch accountjobs (for hire date & salary)
        $accountJobs = DB::table('accountjob')
            ->whereIn('idacct', $employeeDbIds)
            ->get()
            ->keyBy('idacct');

        // 3. Fetch regular basic salaries and deductions earned by each employee across this year
        $runDetails = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run.cycle', 'regular')
            ->where('payroll_period.year_end', $year)
            ->whereIn('payroll_run_detail.idacct', $employeeDbIds)
            ->select(
                'payroll_run_detail.idacct',
                'payroll_period.period_start',
                'payroll_run_detail.basic_pay',
                'payroll_run_detail.absent_deduction',
                'payroll_run_detail.undertime_deduction',
                'payroll_run_detail.late_deduction'
            )
            ->get();

        // 4. Group details by acct ID and month of the period_start in PHP
        $monthlyDetails = [];
        foreach ($runDetails as $detail) {
            $acctId = $detail->idacct;
            $month = Carbon::parse($detail->period_start)->month;

            if (!isset($monthlyDetails[$acctId])) {
                $monthlyDetails[$acctId] = [];
            }
            if (!isset($monthlyDetails[$acctId][$month])) {
                $monthlyDetails[$acctId][$month] = [
                    'basic_pay' => 0.00,
                    'deductions' => 0.00
                ];
            }

            $monthlyDetails[$acctId][$month]['basic_pay'] += (float) $detail->basic_pay;
            $monthlyDetails[$acctId][$month]['deductions'] += (float) ($detail->absent_deduction + $detail->undertime_deduction + $detail->late_deduction);
        }

        // 5. Gather unique years list for filter switcher
        $yearsList = DB::table('payroll_period')
            ->distinct()
            ->orderByDesc('year_end')
            ->pluck('year_end')
            ->map(fn($y) => (int) $y)
            ->toArray();

        if (empty($yearsList)) {
            $yearsList = [$year];
        }

        // 6. Build the monthly pro-rate roster list
        $list = [];
        $total_basic = 0.00;
        $total_add = 0.00;
        $total_less = 0.00;
        $total_net = 0.00;

        foreach ($activeEmployees as $employee) {
            $acctId = $employee->id;
            $job = $accountJobs->get($acctId);

            $hire_date = $job ? $job->hdate : null;
            $salary = $job ? (float) $job->salary : 0.00;

            $months = [];
            $emp_total_net = 0.00;

            $hasData = isset($monthlyDetails[$acctId]);

            for ($m = 1; $m <= 12; $m++) {
                if ($hasData) {
                    $basic = isset($monthlyDetails[$acctId][$m]) ? $monthlyDetails[$acctId][$m]['basic_pay'] : 0.00;
                    $less = isset($monthlyDetails[$acctId][$m]) ? $monthlyDetails[$acctId][$m]['deductions'] : 0.00;
                    $add = 0.00;

                    $net = max(0.00, $basic + $add - $less);
                    $pro_rate = round($net / 12, 2);

                    $months[$m] = [
                        'basic_salary' => round($basic, 2),
                        'add' => round($add, 2),
                        'less' => round($less, 2),
                        'pro_rate' => $pro_rate
                    ];

                    $total_basic += $basic;
                    $total_less += $less;
                    $emp_total_net += $pro_rate;
                } else {
                    // Fallback to salary proration based on hdate
                    $isHiredInMonthM = false;
                    $isHiredBeforeMonthM = false;

                    if ($hire_date) {
                        $hireDate = Carbon::parse($hire_date);
                        if ($hireDate->year < $year) {
                            $isHiredBeforeMonthM = true;
                        } elseif ($hireDate->year === $year) {
                            if ($m > $hireDate->month) {
                                $isHiredBeforeMonthM = true;
                            } elseif ($m === $hireDate->month) {
                                $isHiredInMonthM = true;
                            }
                        }
                    } else {
                        $isHiredBeforeMonthM = true; // assume active/hired
                    }

                    $basic = 0.00;
                    $less = 0.00;
                    $add = 0.00;

                    if ($isHiredBeforeMonthM) {
                        $basic = $salary;
                    } elseif ($isHiredInMonthM) {
                        $hireDate = Carbon::parse($hire_date);
                        $basic = ($hireDate->day > 15) ? ($salary / 2) : $salary;
                    }

                    $net = max(0.00, $basic + $add - $less);
                    $pro_rate = round($net / 12, 2);

                    $months[$m] = [
                        'basic_salary' => round($basic, 2),
                        'add' => round($add, 2),
                        'less' => round($less, 2),
                        'pro_rate' => $pro_rate
                    ];

                    $total_basic += $basic;
                    $total_less += $less;
                    $emp_total_net += $pro_rate;
                }
            }

            $total_net += $emp_total_net;

            $list[] = [
                'empid' => $employee->empid,
                'fullname' => $employee->fullname,
                'unit' => $employee->unit ?? 'General',
                'hire_date' => $hire_date,
                'status' => 'Active',
                'months' => $months,
                'total_net' => round($emp_total_net, 2)
            ];
        }

        return [
            'year' => $year,
            'years' => $yearsList,
            'employees' => $list,
            'totals' => [
                'headcount' => count($list),
                'total_basic' => round($total_basic, 2),
                'total_add' => round($total_add, 2),
                'total_less' => round($total_less, 2),
                'total_net' => round($total_net, 2)
            ],
            'count' => count($list)
        ];
    }
}
