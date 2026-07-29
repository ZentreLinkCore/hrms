<?php

namespace Database\Seeders\ChartofAccount;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChartofAccount extends Seeder
{
    /**
     * Seeds a comprehensive Chart of Accounts used by Philippine companies for payroll.
     * Covers: Salaries & Wages Expense (5xxx), Government Contribution Expense (5xxx),
     * Allowances & Benefits Expense (5xxx), Statutory Payable Liabilities (2xxx),
     * and Payroll Clearing / Advance accounts (1xxx / 2xxx).
     *
     * Account type: Expense | Liability | Asset
     * Uses updateOrInsert — safe to re-run.
     */
    public function run(): void
    {
        $accounts = [
            // ─────────────────────────────────────────────────────────────
            // 5. EXPENSE ACCOUNTS — Salaries & Wages
            // ─────────────────────────────────────────────────────────────
            ['code' => '5010-001', 'desc' => 'Basic Salaries & Wages',               'type' => 'Expense'],
            ['code' => '5010-002', 'desc' => 'Daily-Paid Wages',                      'type' => 'Expense'],
            ['code' => '5010-003', 'desc' => 'Cost of Living Allowance (COLA)',       'type' => 'Expense'],
            ['code' => '5010-004', 'desc' => 'Regular Holiday Pay',                   'type' => 'Expense'],
            ['code' => '5010-005', 'desc' => 'Special Non-Working Holiday Pay',       'type' => 'Expense'],
            ['code' => '5010-006', 'desc' => 'Regular Overtime Pay',                  'type' => 'Expense'],
            ['code' => '5010-007', 'desc' => 'Night Differential Pay',                'type' => 'Expense'],
            ['code' => '5010-008', 'desc' => 'Rest Day Premium Pay',                  'type' => 'Expense'],
            ['code' => '5010-009', 'desc' => 'Holiday OT Premium Pay',                'type' => 'Expense'],
            ['code' => '5010-010', 'desc' => 'Service Charge — Employees Share',      'type' => 'Expense'],

            // ─────────────────────────────────────────────────────────────
            // 5. EXPENSE ACCOUNTS — Government Contributions (Employer Share)
            // ─────────────────────────────────────────────────────────────
            ['code' => '5020-001', 'desc' => 'SSS Contribution — Employer Share',    'type' => 'Expense'],
            ['code' => '5020-002', 'desc' => 'SSS EC / ECC Contribution',            'type' => 'Expense'],
            ['code' => '5020-003', 'desc' => 'PhilHealth Contribution — ER Share',   'type' => 'Expense'],
            ['code' => '5020-004', 'desc' => 'Pag-IBIG (HDMF) Contribution — ER',   'type' => 'Expense'],

            // ─────────────────────────────────────────────────────────────
            // 5. EXPENSE ACCOUNTS — Allowances & Benefits
            // ─────────────────────────────────────────────────────────────
            ['code' => '5030-001', 'desc' => 'Meal & Subsistence Allowance',         'type' => 'Expense'],
            ['code' => '5030-002', 'desc' => 'Transportation Allowance',              'type' => 'Expense'],
            ['code' => '5030-003', 'desc' => 'Clothing & Uniform Allowance',         'type' => 'Expense'],
            ['code' => '5030-004', 'desc' => 'Rice Subsidy Allowance',               'type' => 'Expense'],
            ['code' => '5030-005', 'desc' => 'Medical / HMO Allowance',              'type' => 'Expense'],
            ['code' => '5030-006', 'desc' => 'Communication Allowance',              'type' => 'Expense'],
            ['code' => '5030-007', 'desc' => 'Representation Allowance',             'type' => 'Expense'],
            ['code' => '5030-008', 'desc' => 'Staff House / Accommodation Benefit',  'type' => 'Expense'],

            // ─────────────────────────────────────────────────────────────
            // 5. EXPENSE ACCOUNTS — Incentives, Bonuses & Awards
            // ─────────────────────────────────────────────────────────────
            ['code' => '5040-001', 'desc' => '13th Month Pay Expense',               'type' => 'Expense'],
            ['code' => '5040-002', 'desc' => 'Performance Bonus / Incentive',        'type' => 'Expense'],
            ['code' => '5040-003', 'desc' => 'Annual Bonus Expense',                 'type' => 'Expense'],
            ['code' => '5040-004', 'desc' => 'Service Incentive Leave Pay',          'type' => 'Expense'],
            ['code' => '5040-005', 'desc' => 'Separation / Retirement Pay',          'type' => 'Expense'],

            // ─────────────────────────────────────────────────────────────
            // 5. EXPENSE ACCOUNTS — Deductions (Contra / Expense Offset)
            // ─────────────────────────────────────────────────────────────
            ['code' => '5050-001', 'desc' => 'Absent Deduction Expense',             'type' => 'Expense'],
            ['code' => '5050-002', 'desc' => 'Tardiness / Late Deduction',           'type' => 'Expense'],
            ['code' => '5050-003', 'desc' => 'Undertime Deduction',                  'type' => 'Expense'],
            ['code' => '5050-004', 'desc' => 'Withholding Tax on Compensation',      'type' => 'Expense'],

            // ─────────────────────────────────────────────────────────────
            // 2. LIABILITY ACCOUNTS — Government Contributions Payable (EE+ER)
            // ─────────────────────────────────────────────────────────────
            ['code' => '2010-001', 'desc' => 'SSS Contributions Payable',            'type' => 'Liability'],
            ['code' => '2010-002', 'desc' => 'PhilHealth Contributions Payable',     'type' => 'Liability'],
            ['code' => '2010-003', 'desc' => 'Pag-IBIG (HDMF) Contributions Payable','type' => 'Liability'],
            ['code' => '2010-004', 'desc' => 'Withholding Tax Payable (BIR)',        'type' => 'Liability'],

            // ─────────────────────────────────────────────────────────────
            // 2. LIABILITY ACCOUNTS — Loans & Payroll Deductions Payable
            // ─────────────────────────────────────────────────────────────
            ['code' => '2020-001', 'desc' => 'SSS Loan Deduction Payable',           'type' => 'Liability'],
            ['code' => '2020-002', 'desc' => 'Pag-IBIG Loan Deduction Payable',      'type' => 'Liability'],
            ['code' => '2020-003', 'desc' => 'Company Loan Deduction Payable',       'type' => 'Liability'],
            ['code' => '2020-004', 'desc' => 'Cooperative Loan Deduction Payable',   'type' => 'Liability'],
            ['code' => '2020-005', 'desc' => 'Bank / Third-Party Loan Payable',      'type' => 'Liability'],

            // ─────────────────────────────────────────────────────────────
            // 2. LIABILITY ACCOUNTS — Accruals & Payroll Clearing
            // ─────────────────────────────────────────────────────────────
            ['code' => '2030-001', 'desc' => 'Accrued Salaries & Wages Payable',     'type' => 'Liability'],
            ['code' => '2030-002', 'desc' => '13th Month Pay Accrual Payable',       'type' => 'Liability'],
            ['code' => '2030-003', 'desc' => 'Leave Conversion Payable',             'type' => 'Liability'],
            ['code' => '2030-004', 'desc' => 'Net Pay / Payroll Clearing Account',   'type' => 'Liability'],

            // ─────────────────────────────────────────────────────────────
            // 1. ASSET ACCOUNTS — Advances & Receivables
            // ─────────────────────────────────────────────────────────────
            ['code' => '1040-001', 'desc' => 'Salary Advance / Vale Receivable',     'type' => 'Asset'],
            ['code' => '1040-002', 'desc' => 'Employee Loan Receivable',             'type' => 'Asset'],
            ['code' => '1040-003', 'desc' => 'Uniform / Deposit Receivable',         'type' => 'Asset'],
        ];

        foreach ($accounts as $account) {
            DB::table('chartofaccounts')->updateOrInsert(
                ['code' => $account['code']],
                [
                    'desc'       => $account['desc'],
                    'type'       => $account['type'],
                    'status'     => 1,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
