<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\ThirteenthMonthPeriod;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * GetThirteenthMonthDetailsQuery
 *
 * Assembles the 13th Month Pay Prooflist report.
 * Computes annual rate basis, retro adjustments, attendance deductions,
 * BIR tax-exempt allocations (₱90k threshold), withholding tax on excess,
 * and net 13th-month disbursement per employee.
 *
 * Response contract matches Gate 1 frontend:
 *  { period, summary, records, count }
 *
 * GET /api/payroll/payroll-reports/13th-month-details
 * Params: year, search, department, status, page, per_page
 */
class GetThirteenthMonthDetailsQuery extends Query
{
    public static function execute($params = []): array
    {
        $year       = !empty($params['year']) ? (int) $params['year'] : (int) date('Y');
        $idpaygrp   = trim((string) ($params['idpaygrp']   ?? $params['pay_group'] ?? ''));
        $search     = strtolower(trim((string) ($params['search']     ?? '')));
        $department = trim((string) ($params['department']  ?? ''));
        $status     = trim((string) ($params['status']      ?? ''));
        $perPage    = max(1, (int) ($params['per_page'] ?? 10));
        $page       = max(1, (int) ($params['page']     ?? 1));

        // 1. Fetch raw roster calculation data from GetThirteenthMonthPayRosterQuery
        $rosterData = GetThirteenthMonthPayRosterQuery::execute([
            'year'     => $year,
            'idpaygrp' => $idpaygrp,
        ]);

        $periodInfo = [
            'year'         => (string) $year,
            'year_label'   => "{$year} Calendar Year",
            'status'       => ($rosterData['gates']['pay_processed'] ?? false) ? 'Finalized' : 'Processing',
            'process_date' => "{$year}-11-30",
        ];

        $rawEmployees = collect($rosterData['employees'] ?? []);

        // 2. Filter records to show processed 13th Month Pay data if available, or all eligible employees for prooflist
        $processedRecords = $rawEmployees->filter(function ($emp) {
            return !empty($emp['last_processed'])
                || strtolower((string) ($emp['payroll_status'] ?? '')) === 'processed'
                || $emp['gross_amount'] !== null;
        });

        if ($processedRecords->isNotEmpty()) {
            $rawEmployees = $processedRecords;
        }

        if (!empty($search)) {
            $rawEmployees = $rawEmployees->filter(function ($emp) use ($search) {
                return str_contains(strtolower((string) ($emp['fullname'] ?? '')), $search)
                    || str_contains(strtolower((string) ($emp['empid']    ?? '')), $search)
                    || str_contains(strtolower((string) ($emp['unit']     ?? '')), $search)
                    || str_contains(strtolower((string) ($emp['position'] ?? '')), $search);
            });
        }

        if (!empty($department)) {
            $rawEmployees = $rawEmployees->filter(function ($emp) use ($department) {
                return strtolower((string) ($emp['unit'] ?? '')) === strtolower($department);
            });
        }

        if (!empty($status)) {
            $rawEmployees = $rawEmployees->filter(function ($emp) use ($status) {
                return strtolower((string) ($emp['payroll_status'] ?? '')) === strtolower($status);
            });
        }

        // 3. Format records to match Gate-1 frontend interface contract
        $formattedRecords = $rawEmployees->map(function ($emp, $idx) {
            $basicRate  = (float) ($emp['basic_rate'] ?? 0);
            $proRate    = (float) ($emp['pro_rate']   ?? $emp['total_basic_ytd'] ?? 0);
            $retro      = (float) ($emp['retro']      ?? 0);

            $absentAmt    = (float) ($emp['absent_amount']    ?? 0);
            $undertimeAmt = (float) ($emp['undertime_amount'] ?? 0);
            $lateAmt      = (float) ($emp['late_amount']      ?? 0);

            $totalAnnualSalary = (float) ($emp['total_annual_salary'] ?? ($proRate + $retro - $absentAmt - $undertimeAmt - $lateAmt));
            $gross13th = (float) ($emp['gross_amount'] ?? $emp['thirteenth_month_pay'] ?? round($totalAnnualSalary / 12, 2));

            $taxThreshold = 90000.00;
            $nonTaxable   = (float) ($emp['non_taxable'] ?? min($gross13th, $taxThreshold));
            $taxable      = (float) ($emp['taxable']     ?? max(0.00, $gross13th - $taxThreshold));
            $taxOnExcess  = (float) ($emp['tax_on_excess'] ?? ($taxable > 0 ? round($taxable * 0.12, 2) : 0.00));
            $netPay       = (float) ($emp['net_pay']       ?? round($gross13th - $taxOnExcess, 2));

            $statusLabel  = $emp['payroll_status'] ?? 'Processed';
            if ($statusLabel === 'No Rate' || $statusLabel === 'No Timesheet') {
                $statusLabel = 'Pending';
            }

            return [
                'id'                  => (int) ($idx + 101),
                'empid'               => (string) ($emp['empid'] ?? "EMP-{$idx}"),
                'fullname'            => (string) ($emp['fullname'] ?? 'Employee'),
                'department'          => (string) ($emp['unit'] ?? 'General Operations'),
                'position'            => (string) ($emp['position'] ?? 'Staff'),
                'profile'             => $emp['profile'] ?? null,
                'hire_date'           => $emp['hire_date'] ?? '—',
                'basic_rate'          => round($basicRate, 2),
                'pro_rate'            => round($proRate, 2),
                'total_basic_ytd'     => round((float) ($emp['total_basic_ytd'] ?? $proRate), 2),
                'retro'               => round($retro, 2),
                'absent_amount'       => round($absentAmt, 2),
                'undertime_amount'    => round($undertimeAmt, 2),
                'late_amount'         => round($lateAmt, 2),
                'total_annual_salary' => round($totalAnnualSalary, 2),
                'months_worked'       => (int) ($emp['months_worked'] ?? 12),
                'gross_13th_month'    => round($gross13th, 2),
                'non_taxable'         => round($nonTaxable, 2),
                'taxable'             => round($taxable, 2),
                'tax_on_excess'       => round($taxOnExcess, 2),
                'net_pay'             => round($netPay, 2),
                'status'              => $statusLabel,
                'last_processed'      => $emp['last_processed'] ?? null,
                'breakdown'           => $emp['breakdown_json'] ?? null,
            ];
        })->values();

        // 4. Calculate summary aggregates
        $summary = [
            'total_employees'        => $formattedRecords->count(),
            'processed_count'        => $formattedRecords->where('status', 'Processed')->count(),
            'total_gross_13th_month' => round((float) $formattedRecords->sum('gross_13th_month'), 2),
            'total_net_disbursement' => round((float) $formattedRecords->sum('net_pay'), 2),
            'total_tax_exempt'       => round((float) $formattedRecords->sum('non_taxable'), 2),
            'total_taxable_excess'   => round((float) $formattedRecords->sum('taxable'), 2),
            'total_withholding_tax'  => round((float) $formattedRecords->sum('tax_on_excess'), 2),
        ];

        // 5. Pagination
        $totalCount = $formattedRecords->count();
        $sliced     = $formattedRecords->slice(($page - 1) * $perPage, $perPage)->values()->toArray();

        return [
            'period'     => $periodInfo,
            'summary'    => $summary,
            'pay_groups' => $rosterData['pay_groups'] ?? [],
            'records'    => $sliced,
            'count'      => $totalCount,
        ];
    }
}
