<?php

namespace Database\Seeders\AccClassification;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionType extends Seeder
{
    /**
     * Seeds transactiontype rows — the specific payroll items.
     * Each row belongs to a transactionclass (via idclass resolved by class code)
     * and maps to a chartofaccounts entry (via coaids resolved by COA code).
     *
     * Depends on: ChartofAccount, TransactionClass seeders running first.
     */
    public function run(): void
    {
        // Resolve class id by code (safe — no hard-coded auto-increment ids)
        $classIdByCode = DB::table('transactionclass')->pluck('id', 'code');

        // Resolve COA id by code — same pattern
        $coaIdByCode = DB::table('chartofaccounts')->pluck('id', 'code');

        // 'class' = transactionclass code, 'coa' = chartofaccounts code
        $types = [
            // ─────────────────────────────────────────────────────────
            // EARNINGS
            // ─────────────────────────────────────────────────────────
            ['code' => 'BASIC',       'desc' => 'BASIC PAY',                'class' => 'EARNINGS',     'coa' => '5010-001', 'entrytype' => 'R',  'isdef' => 1, 'istax' => 1, 'rate' => 1.00, 'ceiling' => null,     'seq' => 10],
            ['code' => 'OT',          'desc' => 'OVERTIME PAY',             'class' => 'EARNINGS',     'coa' => '5010-006', 'entrytype' => 'B',  'isdef' => 0, 'istax' => 1, 'rate' => 1.25, 'ceiling' => null,     'seq' => 20],
            ['code' => 'COLA',        'desc' => 'COST OF LIVING ALLOWANCE', 'class' => 'EARNINGS',     'coa' => '5010-003', 'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 30],
            ['code' => 'SVC-CHG',     'desc' => 'SERVICE CHARGE',           'class' => 'EARNINGS',     'coa' => '5010-010', 'entrytype' => 'B',  'isdef' => 0, 'istax' => 1, 'rate' => 0.00, 'ceiling' => null,     'seq' => 35],
            ['code' => 'HOL-REG',     'desc' => 'REGULAR HOLIDAY PAY',      'class' => 'EARNINGS',     'coa' => '5010-004', 'entrytype' => 'B',  'isdef' => 0, 'istax' => 1, 'rate' => 2.00, 'ceiling' => null,     'seq' => 36],
            ['code' => 'HOL-SPEC',    'desc' => 'SPECIAL HOLIDAY PAY',      'class' => 'EARNINGS',     'coa' => '5010-005', 'entrytype' => 'B',  'isdef' => 0, 'istax' => 1, 'rate' => 1.30, 'ceiling' => null,     'seq' => 37],
            ['code' => 'ND',          'desc' => 'NIGHT DIFFERENTIAL',       'class' => 'EARNINGS',     'coa' => '5010-007', 'entrytype' => 'B',  'isdef' => 0, 'istax' => 1, 'rate' => 1.10, 'ceiling' => null,     'seq' => 38],
            ['code' => 'RD-OT',       'desc' => 'REST DAY OVERTIME',        'class' => 'EARNINGS',     'coa' => '5010-008', 'entrytype' => 'B',  'isdef' => 0, 'istax' => 1, 'rate' => 1.30, 'ceiling' => null,     'seq' => 39],

            // ─────────────────────────────────────────────────────────
            // DEDUCTIONS
            // ─────────────────────────────────────────────────────────
            ['code' => 'ABSENT',      'desc' => 'ABSENT',                   'class' => 'DEDUCTIONS',   'coa' => '5050-001', 'entrytype' => 'B',  'isdef' => 1, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 40],
            ['code' => 'LATE',        'desc' => 'TARDINESS',                'class' => 'DEDUCTIONS',   'coa' => '5050-002', 'entrytype' => 'B',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 50],
            ['code' => 'UNDERTIME',   'desc' => 'UNDERTIME',                'class' => 'DEDUCTIONS',   'coa' => '5050-003', 'entrytype' => 'B',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 55],
            ['code' => 'WTX',         'desc' => 'WITHHOLDING TAX',          'class' => 'DEDUCTIONS',   'coa' => '5050-004', 'entrytype' => 'R',  'isdef' => 1, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 58],

            // ─────────────────────────────────────────────────────────
            // LOANS
            // ─────────────────────────────────────────────────────────
            ['code' => 'LOAN-SSS',    'desc' => 'SSS LOAN DEDUCTION',        'class' => 'LOANS',       'coa' => '2020-001', 'entrytype' => 'R',  'isdef' => 1, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 60],
            ['code' => 'LOAN-HDMF',   'desc' => 'PAG-IBIG LOAN DEDUCTION',   'class' => 'LOANS',       'coa' => '2020-002', 'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 70],
            ['code' => 'LOAN-COMP',   'desc' => 'COMPANY LOAN DEDUCTION',    'class' => 'LOANS',       'coa' => '2020-003', 'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 72],
            ['code' => 'LOAN-COOP',   'desc' => 'COOPERATIVE LOAN DEDUCTION','class' => 'LOANS',       'coa' => '2020-004', 'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 74],
            ['code' => 'LOAN-BANK',   'desc' => 'BANK LOAN DEDUCTION',       'class' => 'LOANS',       'coa' => '2020-005', 'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 76],
            ['code' => 'LOAN-OTHER',  'desc' => 'OTHER THIRD-PARTY LOAN',    'class' => 'LOANS',       'coa' => '2020-005', 'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 78],

            // ─────────────────────────────────────────────────────────
            // GOVERNMENT CONTRIBUTIONS (Employee share deducted from pay)
            // ─────────────────────────────────────────────────────────
            ['code' => 'SSS-EE',      'desc' => 'SSS EMPLOYEE SHARE',        'class' => 'GOVT_CONTRIB', 'coa' => '2010-001', 'entrytype' => 'R', 'isdef' => 1, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,    'seq' => 80],
            ['code' => 'PHIC-EE',     'desc' => 'PHILHEALTH EMPLOYEE SHARE', 'class' => 'GOVT_CONTRIB', 'coa' => '2010-002', 'entrytype' => 'R', 'isdef' => 1, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,    'seq' => 90],
            ['code' => 'HDMF-EE',     'desc' => 'PAG-IBIG EMPLOYEE SHARE',   'class' => 'GOVT_CONTRIB', 'coa' => '2010-003', 'entrytype' => 'R', 'isdef' => 1, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,    'seq' => 100],

            // ─────────────────────────────────────────────────────────
            // BONUS
            // ─────────────────────────────────────────────────────────
            ['code' => '13TH-MONTH',             'desc' => '13TH MONTH PAY',         'class' => 'BONUS', 'coa' => '5040-001', 'entrytype' => 'BN', 'isdef' => 1, 'istax' => 1, 'rate' => 0.00, 'ceiling' => 90000.00, 'seq' => 110],
            ['code' => '13TH MONTH-FP',          'desc' => '13TH MONTH FINAL PAY',   'class' => 'BONUS', 'coa' => '5040-001', 'entrytype' => 'BN', 'isdef' => 0, 'istax' => 1, 'rate' => 0.00, 'ceiling' => 90000.00, 'seq' => 120],
            ['code' => '1ST QTR BQT. INCENTIVE', 'desc' => '1ST QTR BQT. INCENTIVE','class' => 'BONUS',  'coa' => '5040-002', 'entrytype' => 'BN', 'isdef' => 0, 'istax' => 1, 'rate' => 0.00, 'ceiling' => null,     'seq' => 130],
            ['code' => 'PERF-BONUS',             'desc' => 'PERFORMANCE BONUS',      'class' => 'BONUS',  'coa' => '5040-002', 'entrytype' => 'BN', 'isdef' => 0, 'istax' => 1, 'rate' => 0.00, 'ceiling' => null,     'seq' => 135],

            // ─────────────────────────────────────────────────────────
            // BENEFITS
            // ─────────────────────────────────────────────────────────
            ['code' => 'MEAL-ALLOW',  'desc' => 'MEAL ALLOWANCE',            'class' => 'BENEFITS',     'coa' => '5030-001', 'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 136],
            ['code' => 'TRANS-ALLOW', 'desc' => 'TRANSPORTATION ALLOWANCE',  'class' => 'BENEFITS',     'coa' => '5030-002', 'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 137],
            ['code' => 'RICE-ALLOW',  'desc' => 'RICE SUBSIDY ALLOWANCE',    'class' => 'BENEFITS',     'coa' => '5030-004', 'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 138],
            ['code' => 'CLOTH-ALLOW', 'desc' => 'CLOTHING ALLOWANCE',        'class' => 'BENEFITS',     'coa' => '5030-003', 'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 139],
            ['code' => 'MED-ALLOW',   'desc' => 'MEDICAL / HMO ALLOWANCE',   'class' => 'BENEFITS',     'coa' => '5030-005', 'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 140],
            ['code' => 'SIL',         'desc' => 'SERVICE INCENTIVE LEAVE PAY','class' => 'BENEFITS',    'coa' => '5040-004', 'entrytype' => 'BN', 'isdef' => 0, 'istax' => 0, 'rate' => 0.00, 'ceiling' => null,     'seq' => 145],

            // ─────────────────────────────────────────────────────────
            // ADJUSTMENTS
            // ─────────────────────────────────────────────────────────
            ['code' => 'BASIC ADJ.',  'desc' => 'BASIC ADJUSTMENT',          'class' => 'ADJUSTMENTS',  'coa' => '5010-001', 'entrytype' => 'B',  'isdef' => 0, 'istax' => 1, 'rate' => 0.00, 'ceiling' => null,     'seq' => 150],
        ];

        foreach ($types as $type) {
            DB::table('transactiontype')->updateOrInsert(
                ['code' => $type['code']],
                [
                    'desc'        => $type['desc'],
                    'rate'        => $type['rate'],
                    'isdef'       => $type['isdef'],
                    'idclass'     => $classIdByCode[$type['class']] ?? null,
                    'entrytype'   => $type['entrytype'],
                    'istax'       => $type['istax'],
                    'tax_ceiling' => $type['ceiling'],
                    'sequence'    => $type['seq'],
                    'coaids'      => $coaIdByCode[$type['coa']] ?? null,
                    'status'      => 1,
                    'updated_at'  => now(),
                    'created_at'  => now(),
                ]
            );
        }
    }
}
