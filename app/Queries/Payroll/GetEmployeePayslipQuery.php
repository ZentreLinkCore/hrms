<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollRunDetail;
use App\Models\AccountDetailVW;
use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Exception;

class GetEmployeePayslipQuery extends Query
{
    public static function execute($params = [])
    {
        $query = PayrollRunDetail::with(['payrollRun.payPeriod']);

        // Cycle scope for period-based lookups (id lookups are already unique).
        $cycle = $params['cycle'] ?? 'regular';
        $scopeCycle = fn ($q) => $q->whereHas('payrollRun', fn ($r) => $r->where('cycle', $cycle));

        if (!empty($params['id'])) {
            $query->where('id', $params['id']);
        } elseif (!empty($params['empid']) && !empty($params['period_id'])) {
            $query->where('idpayperiod', $params['period_id'])
                  ->whereIn('idacct', function ($sub) use ($params) {
                      $sub->select('id')->from('accounts')->where('empid', $params['empid']);
                  });
            $scopeCycle($query);
        } elseif (!empty($params['period_id']) && !empty($params['idacct'])) {
            $query->where('idpayperiod', $params['period_id'])
                  ->where('idacct', $params['idacct']);
            $scopeCycle($query);
        } else {
            throw new Exception("Missing payslip parameters.");
        }

        $detail = $query->first();

        if (!$detail) {
            throw new Exception("No payslip available for this period.");
        }

        // Security check if requested from employee portal
        if (!empty($params['auth_idacct']) && $detail->idacct != $params['auth_idacct']) {
            throw new Exception("Unauthorized access to this payslip.");
        }

        // Load employee detail view
        $employeeInfo = AccountDetailVW::find($detail->idacct);
        if (!$employeeInfo) {
            throw new Exception("Employee details not found.");
        }

        // Load company info (ID = 1, with fallback)
        $companyInfo = Company::find(1);

        // Calculate YTD totals for the calendar year of this period
        $year = date('Y', strtotime($detail->payrollRun->payPeriod->period_start));
        $ytd = PayrollRunDetail::join('payroll_period', 'payroll_run_detail.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run_detail.idacct', $detail->idacct)
            ->whereYear('payroll_period.period_start', $year)
            ->selectRaw('SUM(gross_pay) as gross, SUM(total_deductions) as deductions, SUM(net_pay) as net')
            ->first();

        // Build earnings (filtering only non-zero values)
        $earnings = [];
        if ((float)$detail->basic_pay > 0) {
            $earnings[] = ['label' => 'Basic Salary', 'amount' => (float)$detail->basic_pay];
        }
        if ((float)$detail->ot_pay > 0) {
            $earnings[] = ['label' => 'Overtime Pay', 'amount' => (float)$detail->ot_pay];
        }
        if ((float)$detail->night_diff_pay > 0) {
            $earnings[] = ['label' => 'Night Differential', 'amount' => (float)$detail->night_diff_pay];
        }
        if ((float)$detail->holiday_pay > 0) {
            $earnings[] = ['label' => 'Holiday Pay', 'amount' => (float)$detail->holiday_pay];
        }
        // Leave earnings — itemized per leave type from the timesheet snapshot.
        // Unpaid types (e.g. LWOP) carry days but no pay, so they never appear as earnings.
        $leaveRows = DB::table('timesheet_summary_leaves')
            ->where('idpayperiod', $detail->idpayperiod)
            ->where('idacct', $detail->idacct)
            ->get();

        $leaveDaysByAlias = [];
        $leaveLabelByAlias = [];
        foreach ($leaveRows as $lr) {
            $alias = $lr->leave_alias ?: ($lr->leave_type ?: 'LEAVE');
            $leaveDaysByAlias[$alias] = ($leaveDaysByAlias[$alias] ?? 0) + (float)$lr->days;
            if (!isset($leaveLabelByAlias[$alias])) {
                $leaveLabelByAlias[$alias] = $lr->leave_type ?: $alias;
            }
        }

        if (!empty($leaveDaysByAlias)) {
            $dailyRate = (float)$detail->daily_rate;
            foreach ($leaveDaysByAlias as $alias => $days) {
                $days = round($days, 2);
                if (self::isUnpaidLeave($alias, $leaveLabelByAlias[$alias])) {
                    continue;
                }
                $amount = round($days * $dailyRate, 2);
                if ($amount > 0) {
                    $earnings[] = [
                        'label' => $leaveLabelByAlias[$alias],
                        'sub' => rtrim(rtrim(number_format($days, 2), '0'), '.') . ' day(s) @ ' . number_format($dailyRate, 2),
                        'amount' => $amount,
                    ];
                }
            }
        } elseif ((float)$detail->leave_pay > 0) {
            // Fallback: aggregate leave pay when no per-type snapshot exists
            $earnings[] = ['label' => 'Leave Pay', 'amount' => (float)$detail->leave_pay];
        }

        $retroAmount = (float)$detail->retro;
        if ($retroAmount == 0 && isset($detail->payrollRun) && in_array($detail->payrollRun->cycle, ['retro', 'retro_active'])) {
            $retroAmount = (float)$detail->gross_pay;
        }

        if ($retroAmount > 0) {
            $earnings[] = ['label' => 'Retro Pay', 'sub' => 'Salary adjustment differential', 'amount' => $retroAmount];
        }

        $specialEarningsTotal = 0.00;
        $specialEarnings = [];
        if (!empty($detail->breakdown_json['special_items'])) {
            foreach ($detail->breakdown_json['special_items'] as $item) {
                if (($item['kind'] ?? 'earning') === 'earning' && (float)($item['amount'] ?? 0) > 0) {
                    $amt = (float) $item['amount'];
                    $specialEarningsTotal += $amt;
                    $label = !empty($item['transtype_name']) ? $item['transtype_name'] : ($item['description'] ?? 'Earning');
                    $specialEarnings[] = [
                        'label'  => $label,
                        'sub'    => 'Special Pay / Earning',
                        'amount' => $amt,
                    ];
                }
            }
        }

        $netAdjustments = max(0, round((float)$detail->adjustments - $specialEarningsTotal, 2));
        if ($netAdjustments > 0) {
            $earnings[] = ['label' => 'Adjustments / Backpay', 'sub' => 'Late approved adjustments', 'amount' => $netAdjustments];
        }

        foreach ($specialEarnings as $se) {
            $earnings[] = $se;
        }

        // Build deductions (filtering only non-zero values)
        $deductions = [];
        if (abs((float)$detail->late_deduction) > 0) {
            $deductions[] = ['label' => 'Late Deduction', 'sub' => 'Tardiness penalty', 'amount' => abs((float)$detail->late_deduction)];
        }
        if (abs((float)$detail->undertime_deduction) > 0) {
            $deductions[] = ['label' => 'Undertime Deduction', 'sub' => 'Early out penalty', 'amount' => abs((float)$detail->undertime_deduction)];
        }
        if (abs((float)$detail->absent_deduction) > 0) {
            $deductions[] = ['label' => 'Absent Deduction', 'sub' => 'Unexcused absences', 'amount' => abs((float)$detail->absent_deduction)];
        }
        if ((float)$detail->sss > 0) {
            $deductions[] = ['label' => 'SSS Contribution', 'sub' => 'Social Security System', 'amount' => (float)$detail->sss];
        }
        if ((float)$detail->philhealth > 0) {
            $deductions[] = ['label' => 'PhilHealth', 'sub' => 'Philippine Health Insurance', 'amount' => (float)$detail->philhealth];
        }
        if ((float)$detail->pagibig > 0) {
            $deductions[] = ['label' => 'Pag-IBIG Fund', 'sub' => 'HDMF Contribution', 'amount' => (float)$detail->pagibig];
        }
        if ((float)$detail->withholding_tax > 0) {
            $deductions[] = ['label' => 'Withholding Tax', 'sub' => 'BIR tax deduction', 'amount' => (float)$detail->withholding_tax];
        }
        if ($retroAmount > 0) {
            $retroTax = floor(($retroAmount * 0.10) * 100) / 100;
            if ($retroTax > 0) {
                $deductions[] = ['label' => 'Retro Withholding Tax (10%)', 'sub' => '10% tax on retro pay', 'amount' => $retroTax];
            }
        }
        // Special item deductions (or generic fallback)
        $specialDeductionsTotal = 0.00;
        $specialDeductions = [];
        $hasItemizedLoanDeductions = false;

        if (!empty($detail->breakdown_json['special_items'])) {
            foreach ($detail->breakdown_json['special_items'] as $item) {
                if (($item['kind'] ?? '') === 'deduction' && (float)($item['amount'] ?? 0) > 0) {
                    $amt = (float) $item['amount'];
                    $label = !empty($item['transtype_name']) ? $item['transtype_name'] : ($item['description'] ?? 'Other Deduction');
                    $source = $item['source'] ?? '';
                    $isLoanItem = ($source === 'loan') || str_starts_with($label, 'LOAN-') || str_contains(strtoupper($label), 'LOAN');

                    if ($isLoanItem) {
                        $hasItemizedLoanDeductions = true;
                    } else {
                        $specialDeductionsTotal += $amt;
                    }

                    $specialDeductions[] = [
                        'label'  => $label,
                        'sub'    => $isLoanItem ? 'Loan Amortization' : 'Special Pay / Deduction',
                        'amount' => $amt,
                    ];
                }
            }
        }

        // Only add generic summary 'Loans' line if no itemized loan entries were found in breakdown_json
        if (!$hasItemizedLoanDeductions && (float)$detail->loans > 0) {
            $deductions[] = ['label' => 'Loans', 'sub' => 'SSS/PAG-IBIG active loans', 'amount' => (float)$detail->loans];
        }

        foreach ($specialDeductions as $sd) {
            $deductions[] = $sd;
        }

        $netOtherDeductions = max(0, round((float)$detail->other_deductions - $specialDeductionsTotal, 2));
        if ($netOtherDeductions > 0) {
            $deductions[] = ['label' => 'Other Deductions', 'sub' => 'Miscellaneous deductions', 'amount' => $netOtherDeductions];
        }

        // Attendance stats
        $attendance = [
            'reg_hrs' => 88, // default fallback
            'ot_hrs' => (float)$detail->ot_pay > 0 ? 8 : 0,
            'leave_days' => (float)$detail->leave_pay > 0 ? 1 : 0,
            'lates_mins' => (float)$detail->late_deduction > 0 ? 15 : 0,
            'undertime_mins' => (float)$detail->undertime_deduction > 0 ? 10 : 0,
            'absent_days' => (float)$detail->absent_deduction > 0 ? 1 : 0,
        ];

        // Hydrate from breakdown_json if available
        if (!empty($detail->breakdown_json)) {
            $json = $detail->breakdown_json;
            if (isset($json['reg_hrs'])) $attendance['reg_hrs'] = (float)$json['reg_hrs'];
            if (isset($json['ot_hrs'])) $attendance['ot_hrs'] = (float)$json['ot_hrs'];
            if (isset($json['leave_days'])) $attendance['leave_days'] = (float)$json['leave_days'];
            if (isset($json['lates_mins'])) $attendance['lates_mins'] = (float)$json['lates_mins'];
            if (isset($json['undertime_mins'])) $attendance['undertime_mins'] = (float)$json['undertime_mins'];
            if (isset($json['absent_days'])) $attendance['absent_days'] = (float)$json['absent_days'];
        }

        // Signatories
        $processedBy = 'HR / Payroll Officer';
        if ($detail->payrollRun && $detail->payrollRun->processed_by) {
            $officer = AccountDetailVW::find($detail->payrollRun->processed_by);
            if ($officer) {
                $processedBy = $officer->fullname;
            }
        }

        return [
            'period' => [
                'id' => $detail->idpayperiod,
                'year' => $year,
                'label' => date('F Y', strtotime($detail->payrollRun->payPeriod->period_start)),
                'coverage' => date('M j', strtotime($detail->payrollRun->payPeriod->period_start)) . ' – ' . date('M j, Y', strtotime($detail->payrollRun->payPeriod->period_end)),
                'date_issued' => date('F j, Y', strtotime($detail->payrollRun->payPeriod->paydate)),
                'gross' => (float)$detail->gross_pay,
                'deductions' => (float)$detail->total_deductions,
                'net' => (float)$detail->net_pay,
                'status' => !empty($detail->released_at) ? 'released' : 'pending',
                'earnings' => $earnings,
                'deduction_items' => $deductions,
                'summary' => $attendance
            ],
            'employee' => [
                'empid' => $employeeInfo->empid,
                'fullname' => $employeeInfo->fullname,
                'fname' => $employeeInfo->fname,
                'lname' => $employeeInfo->lname,
                'position' => $employeeInfo->position ?? 'N/A',
                'unit' => $employeeInfo->unit ?? 'General',
                'employee_type' => $employeeInfo->access_type ?? 'Regular',
                'tin' => $employeeInfo->tin_no ?? 'N/A',
                'bank_name' => 'BDO Unibank', // fallback
                'bank_account' => $employeeInfo->bank_acc_no ?? 'N/A',
                'daily_rate' => (float)$detail->daily_rate
            ],
            'company' => [
                'name' => $companyInfo?->companyname ?? 'ZentreLink Corp.',
                'address' => trim(implode(' ', array_filter([$companyInfo?->addr_bldg, $companyInfo?->addr_street, $companyInfo?->addr_brgy, $companyInfo?->addr_city, $companyInfo?->addr_prov, $companyInfo?->addr_code]))) ?: '123 Ayala Avenue, Makati City 1226',
                'tin' => $companyInfo?->idbir ?? '000-123-456-000'
            ],
            'signatories' => [
                ['name' => $processedBy, 'role' => 'Prepared By'],
                ['name' => 'Chief Operations Officer', 'role' => 'Approved By']
            ],
            'ytd' => [
                'gross' => (float)$ytd->gross,
                'deductions' => (float)$ytd->deductions,
                'net' => (float)$ytd->net
            ]
        ];
    }

    /**
     * Determine whether a leave type is unpaid (days recorded, but no pay).
     * Matches known unpaid aliases and any type labelled "without pay".
     */
    private static function isUnpaidLeave($alias, $label)
    {
        $unpaidAliases = ['LWOP', 'AWOL', 'WOP'];
        if (in_array(strtoupper((string) $alias), $unpaidAliases, true)) {
            return true;
        }
        return str_contains(strtolower((string) $label), 'without pay');
    }
}
