<?php

namespace Database\Seeders\AccClassification;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoanTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds standard Philippine enterprise and hospitality industry loan types
     * (Government, Company, and Cooperative / Third-Party loans) mapped to Transaction Types.
     */
    public function run(): void
    {
        // Map transactiontype code => id so dynamic foreign keys resolve safely
        $transTypeIdByCode = DB::table('transactiontype')->pluck('id', 'code');

        $loanTypes = [
            // ==========================================
            // 1. GOVERNMENT LOANS (type = 1)
            // ==========================================
            [
                'code'       => 'SSS-SAL',
                'desc'       => 'SSS Salary Loan',
                'type'       => 1,
                'loan_mode'  => 'Monthly',
                'priority'   => 1,
                'trans_code' => 'LOAN-SSS',
                'status'     => 1,
            ],
            [
                'code'       => 'SSS-CAL',
                'desc'       => 'SSS Calamity Loan',
                'type'       => 1,
                'loan_mode'  => 'Monthly',
                'priority'   => 2,
                'trans_code' => 'LOAN-SSS',
                'status'     => 1,
            ],
            [
                'code'       => 'HDMF-MPL',
                'desc'       => 'Pag-IBIG Multi-Purpose Loan (MPL)',
                'type'       => 1,
                'loan_mode'  => 'Monthly',
                'priority'   => 3,
                'trans_code' => 'LOAN-HDMF',
                'status'     => 1,
            ],
            [
                'code'       => 'HDMF-HOUS',
                'desc'       => 'Pag-IBIG Housing Loan',
                'type'       => 1,
                'loan_mode'  => 'Monthly',
                'priority'   => 4,
                'trans_code' => 'LOAN-HDMF',
                'status'     => 1,
            ],
            [
                'code'       => 'HDMF-CAL',
                'desc'       => 'Pag-IBIG Calamity Loan',
                'type'       => 1,
                'loan_mode'  => 'Monthly',
                'priority'   => 5,
                'trans_code' => 'LOAN-HDMF',
                'status'     => 1,
            ],

            // ==========================================
            // 2. COMPANY LOANS (type = 2)
            // ==========================================
            [
                'code'       => 'COMP-EMG',
                'desc'       => 'Company Emergency Loan',
                'type'       => 2,
                'loan_mode'  => 'Semi-Monthly',
                'priority'   => 6,
                'trans_code' => 'LOAN-COMP',
                'status'     => 1,
            ],
            [
                'code'       => 'COMP-ADV',
                'desc'       => 'Company Salary Advance / Vale',
                'type'       => 2,
                'loan_mode'  => 'Per Payroll',
                'priority'   => 7,
                'trans_code' => 'LOAN-COMP',
                'status'     => 1,
            ],
            [
                'code'       => 'UNIF-DEP',
                'desc'       => 'Uniform & Locker Key Deposit',
                'type'       => 2,
                'loan_mode'  => 'Semi-Monthly',
                'priority'   => 8,
                'trans_code' => 'LOAN-COMP',
                'status'     => 1,
            ],
            [
                'code'       => 'MED-LOAN',
                'desc'       => 'Medical Assistance Loan',
                'type'       => 2,
                'loan_mode'  => 'Semi-Monthly',
                'priority'   => 9,
                'trans_code' => 'LOAN-COMP',
                'status'     => 1,
            ],
            [
                'code'       => 'EDUC-LOAN',
                'desc'       => 'Educational / Tuition Assistance Loan',
                'type'       => 2,
                'loan_mode'  => 'Monthly',
                'priority'   => 10,
                'trans_code' => 'LOAN-COMP',
                'status'     => 1,
            ],
            [
                'code'       => 'GADG-LOAN',
                'desc'       => 'Staff Appliance / Device Assistance Loan',
                'type'       => 2,
                'loan_mode'  => 'Monthly',
                'priority'   => 11,
                'trans_code' => 'LOAN-COMP',
                'status'     => 1,
            ],
            [
                'code'       => 'TRAIN-BOND',
                'desc'       => 'Hospitality / Culinary Certification Training Bond',
                'type'       => 2,
                'loan_mode'  => 'Monthly',
                'priority'   => 12,
                'trans_code' => 'LOAN-COMP',
                'status'     => 1,
            ],

            // ==========================================
            // 3. THIRD PARTY / COOP / BANK LOANS (type = 3)
            // ==========================================
            [
                'code'       => 'COOP-REG',
                'desc'       => 'Employees Credit Cooperative Regular Loan',
                'type'       => 3,
                'loan_mode'  => 'Semi-Monthly',
                'priority'   => 13,
                'trans_code' => 'LOAN-COOP',
                'status'     => 1,
            ],
            [
                'code'       => 'COOP-EMG',
                'desc'       => 'Employees Credit Cooperative Emergency Loan',
                'type'       => 3,
                'loan_mode'  => 'Semi-Monthly',
                'priority'   => 14,
                'trans_code' => 'LOAN-COOP',
                'status'     => 1,
            ],
            [
                'code'       => 'BANK-SAL',
                'desc'       => 'Partner Bank Salary Loan Program',
                'type'       => 3,
                'loan_mode'  => 'Monthly',
                'priority'   => 15,
                'trans_code' => 'LOAN-BANK',
                'status'     => 1,
            ],
            [
                'code'       => 'UNION-MUT',
                'desc'       => 'Hotel Union Mutual Benefit Loan',
                'type'       => 3,
                'loan_mode'  => 'Monthly',
                'priority'   => 16,
                'trans_code' => 'LOAN-OTHER',
                'status'     => 1,
            ],
            [
                'code'       => 'CAR-PLAN',
                'desc'       => 'Managerial Car Plan Loan',
                'type'       => 3,
                'loan_mode'  => 'Monthly',
                'priority'   => 17,
                'trans_code' => 'LOAN-BANK',
                'status'     => 1,
            ],
        ];

        foreach ($loanTypes as $lt) {
            $idtrans = isset($lt['trans_code']) ? ($transTypeIdByCode[$lt['trans_code']] ?? null) : null;

            DB::table('loantype')->updateOrInsert(
                ['code' => $lt['code']],
                [
                    'desc'       => $lt['desc'],
                    'type'       => $lt['type'],
                    'loan_mode'  => $lt['loan_mode'],
                    'priority'   => $lt['priority'],
                    'idtrans'    => $idtrans,
                    'status'     => $lt['status'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
