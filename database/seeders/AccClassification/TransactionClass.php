<?php

namespace Database\Seeders\AccClassification;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionClass extends Seeder
{
    /**
     * Run the database seeds.
     *
     * transactionclass holds broad CATEGORIES (not specific payroll items).
     * Each category groups many transactiontype rows (1-to-many). The specific
     * items (SSS Loan, 13th Month, Absent, ...) live in the TransactionType seeder.
     *
     * istax:     0 = Non-taxable, 1 = Taxable   (category default; per-item nuance
     *            e.g. 13th-month 90k ceiling is a future per-type override)
     * transtype: 0 = Deduction,   1 = Earnings
     */
    public function run(): void
    {
        DB::table('transactionclass')->insert([
            [
                'code' => 'EARNINGS',
                'desc' => 'EARNINGS',
                'istax' => 1,
                'transtype' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'DEDUCTIONS',
                'desc' => 'DEDUCTIONS',
                'istax' => 0,
                'transtype' => 0,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'LOANS',
                'desc' => 'LOANS',
                'istax' => 0,
                'transtype' => 0,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'GOVT_CONTRIB',
                'desc' => 'GOVERNMENT CONTRIBUTIONS',
                'istax' => 0,
                'transtype' => 0,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'BONUS',
                'desc' => 'BONUS',
                'istax' => 1,
                'transtype' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'ADJUSTMENTS',
                'desc' => 'ADJUSTMENTS',
                'istax' => 1,
                'transtype' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'BENEFITS',
                'desc' => 'BENEFITS',
                'istax' => 0,
                'transtype' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
