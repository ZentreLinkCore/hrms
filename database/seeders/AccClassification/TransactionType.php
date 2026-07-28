<?php

namespace Database\Seeders\AccClassification;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionType extends Seeder
{
    /**
     * Run the database seeds.
     *
     * transactiontype holds the SPECIFIC payroll items. Each belongs to a
     * transactionclass CATEGORY via idclass — resolved here by the class `code`
     * (NOT hard-coded ids) so links stay correct regardless of auto-increment
     * order or pre-existing rows. See the TransactionClass seeder for categories.
     */
    public function run(): void
    {
        // Map transactionclass code => id so we never depend on hard-coded ids.
        $classIdByCode = DB::table('transactionclass')->pluck('id', 'code');

        // 'class' = the transactionclass code this item belongs to.
        $types = [
            // EARNINGS
            ['code' => 'BASIC',       'desc' => 'BASIC PAY',                'class' => 'EARNINGS',     'entrytype' => 'R',  'isdef' => 1, 'istax' => 1, 'ceiling' => null,     'seq' => 10],
            ['code' => 'OT',          'desc' => 'OVERTIME PAY',             'class' => 'EARNINGS',     'entrytype' => 'B',  'isdef' => 0, 'istax' => 1, 'ceiling' => null,     'seq' => 20],
            ['code' => 'COLA',        'desc' => 'COST OF LIVING ALLOWANCE', 'class' => 'EARNINGS',     'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'ceiling' => null,     'seq' => 30],
            ['code' => 'SVC-CHG',     'desc' => 'SERVICE CHARGE',           'class' => 'EARNINGS',     'entrytype' => 'B',  'isdef' => 0, 'istax' => 1, 'ceiling' => null,     'seq' => 35],

            // DEDUCTIONS
            ['code' => 'ABSENT',      'desc' => 'ABSENT',                   'class' => 'DEDUCTIONS',   'entrytype' => 'B',  'isdef' => 1, 'istax' => 0, 'ceiling' => null,     'seq' => 40],
            ['code' => 'LATE',        'desc' => 'TARDINESS',                'class' => 'DEDUCTIONS',   'entrytype' => 'B',  'isdef' => 0, 'istax' => 0, 'ceiling' => null,     'seq' => 50],

            // LOANS
            ['code' => 'LOAN-SSS',    'desc' => 'SSS LOAN DEDUCTION',       'class' => 'LOANS',        'entrytype' => 'R',  'isdef' => 1, 'istax' => 0, 'ceiling' => null,     'seq' => 60],
            ['code' => 'LOAN-HDMF',   'desc' => 'PAG-IBIG LOAN DEDUCTION',  'class' => 'LOANS',        'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'ceiling' => null,     'seq' => 70],
            ['code' => 'LOAN-COMP',   'desc' => 'COMPANY LOAN DEDUCTION',   'class' => 'LOANS',        'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'ceiling' => null,     'seq' => 72],
            ['code' => 'LOAN-COOP',   'desc' => 'COOPERATIVE LOAN DEDUCTION','class' => 'LOANS',       'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'ceiling' => null,     'seq' => 74],
            ['code' => 'LOAN-BANK',   'desc' => 'BANK LOAN DEDUCTION',      'class' => 'LOANS',        'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'ceiling' => null,     'seq' => 76],
            ['code' => 'LOAN-OTHER',  'desc' => 'OTHER THIRD-PARTY LOAN',   'class' => 'LOANS',        'entrytype' => 'R',  'isdef' => 0, 'istax' => 0, 'ceiling' => null,     'seq' => 78],

            // GOVERNMENT CONTRIBUTIONS
            ['code' => 'SSS-EE',      'desc' => 'SSS EMPLOYEE SHARE',       'class' => 'GOVT_CONTRIB', 'entrytype' => 'R',  'isdef' => 1, 'istax' => 0, 'ceiling' => null,     'seq' => 80],
            ['code' => 'PHIC-EE',     'desc' => 'PHILHEALTH EMPLOYEE SHARE','class' => 'GOVT_CONTRIB', 'entrytype' => 'R',  'isdef' => 1, 'istax' => 0, 'ceiling' => null,     'seq' => 90],
            ['code' => 'HDMF-EE',     'desc' => 'PAG-IBIG EMPLOYEE SHARE',  'class' => 'GOVT_CONTRIB', 'entrytype' => 'R',  'isdef' => 1, 'istax' => 0, 'ceiling' => null,     'seq' => 100],

            // BONUS
            ['code' => '13TH-MONTH',             'desc' => '13TH MONTH PAY',         'class' => 'BONUS', 'entrytype' => 'BN', 'isdef' => 1, 'istax' => 1, 'ceiling' => 90000.00, 'seq' => 110],
            ['code' => '13TH MONTH-FP',          'desc' => '13TH MONTH FINAL PAY',   'class' => 'BONUS', 'entrytype' => 'BN', 'isdef' => 0, 'istax' => 1, 'ceiling' => 90000.00, 'seq' => 120],
            ['code' => '1ST QTR BQT. INCENTIVE', 'desc' => '1ST QTR BQT. INCENTIVE', 'class' => 'BONUS', 'entrytype' => 'BN', 'isdef' => 0, 'istax' => 1, 'ceiling' => null,     'seq' => 130],

            // ADJUSTMENTS
            ['code' => 'BASIC ADJ.',  'desc' => 'BASIC ADJUSTMENT',         'class' => 'ADJUSTMENTS',  'entrytype' => 'B',  'isdef' => 0, 'istax' => 1, 'ceiling' => null,     'seq' => 140],
        ];

        foreach ($types as $type) {
            DB::table('transactiontype')->updateOrInsert(
                ['code' => $type['code']],
                [
                    'desc'        => $type['desc'],
                    'rate'        => 0.00,
                    'isdef'       => $type['isdef'],
                    'idclass'     => $classIdByCode[$type['class']] ?? null,
                    'entrytype'   => $type['entrytype'],
                    'istax'       => $type['istax'],
                    'tax_ceiling' => $type['ceiling'],
                    'sequence'    => $type['seq'],
                    'coaids'      => null,
                    'status'      => 1,
                    'updated_at'  => now(),
                    'created_at'  => now(),
                ]
            );
        }
    }
}
