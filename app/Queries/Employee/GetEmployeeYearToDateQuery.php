<?php

namespace App\Queries\Employee;

use App\Queries\Query;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use App\Models\YtdDetail;
use Exception;
use Illuminate\Support\Facades\DB;

class GetEmployeeYearToDateQuery extends Query
{
    /**
     * Retrieve employee Year-to-Date payroll statistics and monthly records.
     *
     * @param array $params { idacct: int, year?: int|string }
     * @return array
     * @throws Exception
     */
    public static function execute($params = []): array
    {
        if (empty($params['idacct'])) {
            throw new Exception("Missing account ID.");
        }

        $idacct = (int) $params['idacct'];
        $year = isset($params['year']) ? (int) $params['year'] : (int) date('Y');

        // 1. Fetch regular cycle payroll run details for the employee in the specified year
        $details = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run_detail.idacct', $idacct)
            ->where('payroll_period.year_end', $year)
            ->select(
                'payroll_run_detail.*',
                'payroll_period.period_start',
                'payroll_period.period_end',
                'payroll_period.paydate',
                'payroll_period.pay_process_status',
                'payroll_run.cycle'
            )
            ->orderBy('payroll_period.period_start', 'asc')
            ->get();

        // 2. Fetch 13th month payroll runs if any
        $thirteenthMonthDetails = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_annual_period', 'payroll_run.idpayperiod', '=', 'payroll_annual_period.id')
            ->where('payroll_run_detail.idacct', $idacct)
            ->where('payroll_run.cycle', '13th')
            ->where('payroll_annual_period.year', $year)
            ->select('payroll_run_detail.*')
            ->get();

        // 3. Fetch previous employer details from ytd_details if present
        $ytdDetail = YtdDetail::where('idacct', $idacct)
            ->where('year', $year)
            ->first();

        // 4. Group details by month
        $monthsMap = [];
        $monthsNames = [
            0 => 'January', 1 => 'February', 2 => 'March', 3 => 'April',
            4 => 'May', 5 => 'June', 6 => 'July', 7 => 'August',
            8 => 'September', 9 => 'October', 10 => 'November', 11 => 'December'
        ];

        foreach ($details as $detail) {
            $monthIndex = (int) date('n', strtotime($detail->period_start)) - 1;
            $monthName = $monthsNames[$monthIndex] ?? date('F', strtotime($detail->period_start));

            if (!isset($monthsMap[$monthIndex])) {
                $monthsMap[$monthIndex] = [
                    'id' => $detail->id,
                    'month' => $monthName,
                    'monthIndex' => $monthIndex,
                    'periodLabel' => date('M j', strtotime($detail->period_start)) . ' - ' . date('M j, Y', strtotime($detail->period_end)),
                    'dateRange' => date('M j', strtotime($detail->period_start)) . ' - ' . date('M j', strtotime($detail->period_end)),
                    'gross' => 0.0,
                    'basic' => 0.0,
                    'allowances' => 0.0,
                    'bonuses' => 0.0,
                    'otPay' => 0.0,
                    'nightDiffPay' => 0.0,
                    'holidayPay' => 0.0,
                    'leavePay' => 0.0,
                    'deductions' => 0.0,
                    'tax' => 0.0,
                    'sss' => 0.0,
                    'philhealth' => 0.0,
                    'pagibig' => 0.0,
                    'loans' => 0.0,
                    'otherDeductions' => 0.0,
                    'net' => 0.0,
                    'status' => (int) $detail->pay_process_status === 1 ? 'Processed' : 'Draft',
                ];
            } else {
                // Combine multi-cycle / semi-monthly runs in the same month
                $monthsMap[$monthIndex]['periodLabel'] = $monthsMap[$monthIndex]['dateRange'] . ', ' . date('M j', strtotime($detail->period_start)) . ' - ' . date('M j, Y', strtotime($detail->period_end));
            }

            $monthsMap[$monthIndex]['gross'] += (float) $detail->gross_pay;
            $monthsMap[$monthIndex]['basic'] += (float) $detail->basic_pay;
            $monthsMap[$monthIndex]['allowances'] += (float) ($detail->adjustments ?? 0);
            $monthsMap[$monthIndex]['otPay'] += (float) ($detail->ot_pay ?? 0);
            $monthsMap[$monthIndex]['nightDiffPay'] += (float) ($detail->night_diff_pay ?? 0);
            $monthsMap[$monthIndex]['holidayPay'] += (float) ($detail->holiday_pay ?? 0);
            $monthsMap[$monthIndex]['leavePay'] += (float) ($detail->leave_pay ?? 0);
            $monthsMap[$monthIndex]['deductions'] += (float) $detail->total_deductions;
            $monthsMap[$monthIndex]['tax'] += (float) $detail->withholding_tax;
            $monthsMap[$monthIndex]['sss'] += (float) $detail->sss;
            $monthsMap[$monthIndex]['philhealth'] += (float) $detail->philhealth;
            $monthsMap[$monthIndex]['pagibig'] += (float) $detail->pagibig;
            $monthsMap[$monthIndex]['loans'] += (float) $detail->loans;
            $monthsMap[$monthIndex]['otherDeductions'] += (float) ($detail->other_deductions ?? 0);
            $monthsMap[$monthIndex]['net'] += (float) $detail->net_pay;
        }

        // Add 13th month pay to December (monthIndex 11) or appropriate month
        $thirteenthMonthTotal = (float) $thirteenthMonthDetails->sum('net_pay');
        if ($thirteenthMonthTotal > 0) {
            $decIndex = 11;
            if (!isset($monthsMap[$decIndex])) {
                $monthsMap[$decIndex] = [
                    'id' => 13,
                    'month' => 'December',
                    'monthIndex' => $decIndex,
                    'periodLabel' => "13th Month Pay, {$year}",
                    'dateRange' => "Dec 01 - Dec 31",
                    'gross' => 0.0,
                    'basic' => 0.0,
                    'allowances' => 0.0,
                    'bonuses' => 0.0,
                    'otPay' => 0.0,
                    'nightDiffPay' => 0.0,
                    'holidayPay' => 0.0,
                    'leavePay' => 0.0,
                    'deductions' => 0.0,
                    'tax' => 0.0,
                    'sss' => 0.0,
                    'philhealth' => 0.0,
                    'pagibig' => 0.0,
                    'loans' => 0.0,
                    'otherDeductions' => 0.0,
                    'net' => 0.0,
                    'status' => 'Processed',
                ];
            }
            $monthsMap[$decIndex]['gross'] += $thirteenthMonthTotal;
            $monthsMap[$decIndex]['bonuses'] += $thirteenthMonthTotal;
            $monthsMap[$decIndex]['net'] += $thirteenthMonthTotal;
        }

        ksort($monthsMap);
        $monthlyRecords = array_values($monthsMap);

        // 5. Aggregate Summary Values
        $totalGross = (float) array_sum(array_column($monthlyRecords, 'gross'));
        $totalBasic = (float) array_sum(array_column($monthlyRecords, 'basic'));
        $totalAllowances = (float) array_sum(array_column($monthlyRecords, 'allowances'));
        $totalBonuses = (float) array_sum(array_column($monthlyRecords, 'bonuses'));
        $totalOtHoliday = (float) (array_sum(array_column($monthlyRecords, 'otPay')) + array_sum(array_column($monthlyRecords, 'holidayPay')) + array_sum(array_column($monthlyRecords, 'nightDiffPay')));
        
        $totalTax = (float) array_sum(array_column($monthlyRecords, 'tax'));
        $totalSss = (float) array_sum(array_column($monthlyRecords, 'sss'));
        $totalPhilhealth = (float) array_sum(array_column($monthlyRecords, 'philhealth'));
        $totalPagibig = (float) array_sum(array_column($monthlyRecords, 'pagibig'));
        $totalLoans = (float) array_sum(array_column($monthlyRecords, 'loans'));
        $totalOtherDeductions = (float) array_sum(array_column($monthlyRecords, 'otherDeductions'));
        $totalDeductions = (float) array_sum(array_column($monthlyRecords, 'deductions'));
        $totalNet = (float) array_sum(array_column($monthlyRecords, 'net'));

        // If previous employer information exists in ytd_details, augment summary
        if ($ytdDetail) {
            $totalGross += (float) ($ytdDetail->prev_gross_amount ?? 0);
            $totalTax += (float) ($ytdDetail->prev_wtax ?? 0);
        }

        // 6. Build Breakdown lists
        $earningsBreakdown = [];
        if ($totalGross > 0) {
            if ($totalBasic > 0) {
                $earningsBreakdown[] = [
                    'label' => 'Basic Salary',
                    'amount' => round($totalBasic, 2),
                    'percentage' => round(($totalBasic / $totalGross) * 100, 1),
                    'category' => 'earning',
                    'icon' => 'mdi-cash'
                ];
            }
            if ($thirteenthMonthTotal > 0) {
                $earningsBreakdown[] = [
                    'label' => '13th Month Pay',
                    'amount' => round($thirteenthMonthTotal, 2),
                    'percentage' => round(($thirteenthMonthTotal / $totalGross) * 100, 1),
                    'category' => 'earning',
                    'icon' => 'mdi-gift-outline'
                ];
            }
            if ($totalAllowances > 0) {
                $earningsBreakdown[] = [
                    'label' => 'Allowances & De Minimis',
                    'amount' => round($totalAllowances, 2),
                    'percentage' => round(($totalAllowances / $totalGross) * 100, 1),
                    'category' => 'earning',
                    'icon' => 'mdi-food'
                ];
            }
            if ($totalOtHoliday > 0) {
                $earningsBreakdown[] = [
                    'label' => 'Overtime & Holiday Pay',
                    'amount' => round($totalOtHoliday, 2),
                    'percentage' => round(($totalOtHoliday / $totalGross) * 100, 1),
                    'category' => 'earning',
                    'icon' => 'mdi-clock-fast'
                ];
            }
            $remainingBonuses = $totalBonuses - $thirteenthMonthTotal;
            if ($remainingBonuses > 0) {
                $earningsBreakdown[] = [
                    'label' => 'Performance Bonuses',
                    'amount' => round($remainingBonuses, 2),
                    'percentage' => round(($remainingBonuses / $totalGross) * 100, 1),
                    'category' => 'earning',
                    'icon' => 'mdi-star-circle-outline'
                ];
            }
        }

        $deductionsBreakdown = [];
        if ($totalDeductions > 0) {
            if ($totalTax > 0) {
                $deductionsBreakdown[] = [
                    'label' => 'Withholding Tax (BIR)',
                    'amount' => round($totalTax, 2),
                    'percentage' => round(($totalTax / $totalDeductions) * 100, 1),
                    'category' => 'deduction',
                    'icon' => 'mdi-file-percent-outline'
                ];
            }
            if ($totalSss > 0) {
                $deductionsBreakdown[] = [
                    'label' => 'SSS Contribution',
                    'amount' => round($totalSss, 2),
                    'percentage' => round(($totalSss / $totalDeductions) * 100, 1),
                    'category' => 'statutory',
                    'icon' => 'mdi-shield-account'
                ];
            }
            if ($totalPhilhealth > 0) {
                $deductionsBreakdown[] = [
                    'label' => 'PhilHealth (PHIC)',
                    'amount' => round($totalPhilhealth, 2),
                    'percentage' => round(($totalPhilhealth / $totalDeductions) * 100, 1),
                    'category' => 'statutory',
                    'icon' => 'mdi-hospital-box'
                ];
            }
            if ($totalPagibig > 0) {
                $deductionsBreakdown[] = [
                    'label' => 'Pag-IBIG (HDMF)',
                    'amount' => round($totalPagibig, 2),
                    'percentage' => round(($totalPagibig / $totalDeductions) * 100, 1),
                    'category' => 'statutory',
                    'icon' => 'mdi-home-heart'
                ];
            }
            if ($totalLoans > 0) {
                $deductionsBreakdown[] = [
                    'label' => 'Company Loans',
                    'amount' => round($totalLoans, 2),
                    'percentage' => round(($totalLoans / $totalDeductions) * 100, 1),
                    'category' => 'deduction',
                    'icon' => 'mdi-handshake'
                ];
            }
            if ($totalOtherDeductions > 0) {
                $deductionsBreakdown[] = [
                    'label' => 'Other Deductions',
                    'amount' => round($totalOtherDeductions, 2),
                    'percentage' => round(($totalOtherDeductions / $totalDeductions) * 100, 1),
                    'category' => 'deduction',
                    'icon' => 'mdi-minus-circle-outline'
                ];
            }
        }

        return [
            'year' => (string) $year,
            'summary' => [
                'gross' => round($totalGross, 2),
                'deductions' => round($totalDeductions, 2),
                'net' => round($totalNet, 2),
                'taxes' => round($totalTax, 2),
                'sss' => round($totalSss, 2),
                'philhealth' => round($totalPhilhealth, 2),
                'pagibig' => round($totalPagibig, 2),
                'loans' => round($totalLoans, 2),
                'otherDeductions' => round($totalOtherDeductions, 2),
                'basicPay' => round($totalBasic, 2),
                'allowances' => round($totalAllowances, 2),
                'bonuses' => round($totalBonuses, 2),
                'nonTaxable' => round($totalAllowances + ($ytdDetail->nontaxincome ?? 0), 2),
                'thirteenthMonth' => round($thirteenthMonthTotal, 2)
            ],
            'monthly' => $monthlyRecords,
            'earningsBreakdown' => $earningsBreakdown,
            'deductionsBreakdown' => $deductionsBreakdown,
        ];
    }
}
