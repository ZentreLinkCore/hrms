<?php

namespace Database\Seeders\SAPCode;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SAPCode extends Seeder
{
    /**
     * Seeds comprehensive SAP GL Mapping Codes dynamically aligned with the Chart of Accounts (COA).
     * Maps standard SAP General Ledger account numbers to corresponding COA entries via `coaid`.
     * Uses updateOrInsert for idempotency and safe re-runs.
     */
    public function run(): void
    {
        // Helper function to resolve COA ID by account code
        $getCoaId = function (string $code): ?int {
            return DB::table('chartofaccounts')->where('code', $code)->value('id');
        };

        $sapMappings = [
            // ─────────────────────────────────────────────────────────────
            // 6xxx / 5xxx SAP Expense GL Codes → Salaries & Wages COA
            // ─────────────────────────────────────────────────────────────
            [
                'sapcodes' => 'SAP-6110-001',
                'desc'     => 'GL 611001 — Basic Salaries & Wages',
                'coa_code' => '5010-001',
            ],
            [
                'sapcodes' => 'SAP-6110-002',
                'desc'     => 'GL 611002 — Daily-Paid Wages Expense',
                'coa_code' => '5010-002',
            ],
            [
                'sapcodes' => 'SAP-6110-003',
                'desc'     => 'GL 611003 — Cost of Living Allowance (COLA)',
                'coa_code' => '5010-003',
            ],
            [
                'sapcodes' => 'SAP-6110-004',
                'desc'     => 'GL 611004 — Regular Holiday Pay Expense',
                'coa_code' => '5010-004',
            ],
            [
                'sapcodes' => 'SAP-6110-005',
                'desc'     => 'GL 611005 — Special Holiday Pay Expense',
                'coa_code' => '5010-005',
            ],
            [
                'sapcodes' => 'SAP-6110-006',
                'desc'     => 'GL 611006 — Regular Overtime Pay Expense',
                'coa_code' => '5010-006',
            ],
            [
                'sapcodes' => 'SAP-6110-007',
                'desc'     => 'GL 611007 — Night Differential Pay Expense',
                'coa_code' => '5010-007',
            ],
            [
                'sapcodes' => 'SAP-6110-008',
                'desc'     => 'GL 611008 — Rest Day Premium Pay Expense',
                'coa_code' => '5010-008',
            ],
            [
                'sapcodes' => 'SAP-6110-009',
                'desc'     => 'GL 611009 — Holiday OT Premium Pay Expense',
                'coa_code' => '5010-009',
            ],

            // ─────────────────────────────────────────────────────────────
            // 6xxx SAP Expense GL Codes → Statutory ER Share COA
            // ─────────────────────────────────────────────────────────────
            [
                'sapcodes' => 'SAP-6120-001',
                'desc'     => 'GL 612001 — SSS Contribution Employer Share',
                'coa_code' => '5020-001',
            ],
            [
                'sapcodes' => 'SAP-6120-002',
                'desc'     => 'GL 612002 — SSS EC Contribution Expense',
                'coa_code' => '5020-002',
            ],
            [
                'sapcodes' => 'SAP-6120-003',
                'desc'     => 'GL 612003 — PhilHealth Contribution ER Share',
                'coa_code' => '5020-003',
            ],
            [
                'sapcodes' => 'SAP-6120-004',
                'desc'     => 'GL 612004 — Pag-IBIG Contribution ER Share',
                'coa_code' => '5020-004',
            ],

            // ─────────────────────────────────────────────────────────────
            // 6xxx SAP Expense GL Codes → Allowances & Benefits COA
            // ─────────────────────────────────────────────────────────────
            [
                'sapcodes' => 'SAP-6130-001',
                'desc'     => 'GL 613001 — Meal & Subsistence Allowance',
                'coa_code' => '5030-001',
            ],
            [
                'sapcodes' => 'SAP-6130-002',
                'desc'     => 'GL 613002 — Transportation Allowance Expense',
                'coa_code' => '5030-002',
            ],
            [
                'sapcodes' => 'SAP-6130-004',
                'desc'     => 'GL 613004 — Rice Subsidy Allowance Expense',
                'coa_code' => '5030-004',
            ],
            [
                'sapcodes' => 'SAP-6140-001',
                'desc'     => 'GL 614001 — 13th Month Pay Expense',
                'coa_code' => '5040-001',
            ],

            // ─────────────────────────────────────────────────────────────
            // 2xxx SAP Liability GL Codes → Statutory & Loan Payables COA
            // ─────────────────────────────────────────────────────────────
            [
                'sapcodes' => 'SAP-2130-001',
                'desc'     => 'GL 213001 — SSS Premium Contributions Payable',
                'coa_code' => '2010-001',
            ],
            [
                'sapcodes' => 'SAP-2130-002',
                'desc'     => 'GL 213002 — PhilHealth Premium Payable',
                'coa_code' => '2010-002',
            ],
            [
                'sapcodes' => 'SAP-2130-003',
                'desc'     => 'GL 213003 — Pag-IBIG Premium Payable',
                'coa_code' => '2010-003',
            ],
            [
                'sapcodes' => 'SAP-2130-004',
                'desc'     => 'GL 213004 — BIR Withholding Tax Payable (1601-C)',
                'coa_code' => '2010-004',
            ],
            [
                'sapcodes' => 'SAP-2140-001',
                'desc'     => 'GL 214001 — SSS Salary Loan Deduction Payable',
                'coa_code' => '2020-001',
            ],
            [
                'sapcodes' => 'SAP-2140-002',
                'desc'     => 'GL 214002 — Pag-IBIG Housing Loan Payable',
                'coa_code' => '2020-002',
            ],
            [
                'sapcodes' => 'SAP-2140-003',
                'desc'     => 'GL 214003 — Company Emergency Loan Payable',
                'coa_code' => '2020-003',
            ],
            [
                'sapcodes' => 'SAP-2150-001',
                'desc'     => 'GL 215001 — Accrued Payroll Salaries Payable',
                'coa_code' => '2030-001',
            ],
            [
                'sapcodes' => 'SAP-2150-004',
                'desc'     => 'GL 215004 — Net Payroll Bank Clearing Account',
                'coa_code' => '2030-004',
            ],

            // ─────────────────────────────────────────────────────────────
            // 1xxx SAP Asset GL Codes → Advances & Receivables COA
            // ─────────────────────────────────────────────────────────────
            [
                'sapcodes' => 'SAP-1140-001',
                'desc'     => 'GL 114001 — Employee Salary Advance / Vale Receivable',
                'coa_code' => '1040-001',
            ],
            [
                'sapcodes' => 'SAP-1140-002',
                'desc'     => 'GL 114002 — Employee Personal Loan Receivable',
                'coa_code' => '1040-002',
            ],
        ];

        foreach ($sapMappings as $item) {
            $coaid = $getCoaId($item['coa_code']);

            // Fallback to first available COA ID if matching code isn't found
            if (!$coaid) {
                $coaid = DB::table('chartofaccounts')->first()?->id ?? 1;
            }

            DB::table('sapcodes')->updateOrInsert(
                ['sapcodes' => $item['sapcodes']],
                [
                    'desc'       => $item['desc'],
                    'coaid'      => $coaid,
                    'status'     => 1,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
