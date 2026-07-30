<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BirTaxTableSeeder extends Seeder
{
    /**
     * Run the database seeds for BIR Tax Table (TRAIN Law RR 2-2023).
     */
    public function run(): void
    {
        $now = now();
        $brackets = [
            // --- SEMI-MONTHLY SCHEDULE ---
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'SEMI_MONTHLY', 'taxable_compensation_from' => 0.00, 'taxable_compensation_to' => 10417.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 0.00, 'excess_over_amount' => 0.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'SEMI_MONTHLY', 'taxable_compensation_from' => 10417.01, 'taxable_compensation_to' => 16667.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 15.00, 'excess_over_amount' => 10417.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'SEMI_MONTHLY', 'taxable_compensation_from' => 16667.01, 'taxable_compensation_to' => 33333.00, 'fixed_tax_amount' => 937.50, 'tax_rate_percent' => 20.00, 'excess_over_amount' => 16667.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'SEMI_MONTHLY', 'taxable_compensation_from' => 33333.01, 'taxable_compensation_to' => 83333.00, 'fixed_tax_amount' => 4270.70, 'tax_rate_percent' => 25.00, 'excess_over_amount' => 33333.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'SEMI_MONTHLY', 'taxable_compensation_from' => 83333.01, 'taxable_compensation_to' => 333333.00, 'fixed_tax_amount' => 16770.70, 'tax_rate_percent' => 30.00, 'excess_over_amount' => 83333.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'SEMI_MONTHLY', 'taxable_compensation_from' => 333333.01, 'taxable_compensation_to' => null, 'fixed_tax_amount' => 91770.70, 'tax_rate_percent' => 35.00, 'excess_over_amount' => 333333.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],

            // --- MONTHLY SCHEDULE ---
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'MONTHLY', 'taxable_compensation_from' => 0.00, 'taxable_compensation_to' => 20833.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 0.00, 'excess_over_amount' => 0.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'MONTHLY', 'taxable_compensation_from' => 20833.01, 'taxable_compensation_to' => 33333.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 15.00, 'excess_over_amount' => 20833.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'MONTHLY', 'taxable_compensation_from' => 33333.01, 'taxable_compensation_to' => 66667.00, 'fixed_tax_amount' => 1875.00, 'tax_rate_percent' => 20.00, 'excess_over_amount' => 33333.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'MONTHLY', 'taxable_compensation_from' => 66667.01, 'taxable_compensation_to' => 166667.00, 'fixed_tax_amount' => 8541.80, 'tax_rate_percent' => 25.00, 'excess_over_amount' => 66667.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'MONTHLY', 'taxable_compensation_from' => 166667.01, 'taxable_compensation_to' => 666667.00, 'fixed_tax_amount' => 33541.80, 'tax_rate_percent' => 30.00, 'excess_over_amount' => 166667.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'MONTHLY', 'taxable_compensation_from' => 666667.01, 'taxable_compensation_to' => null, 'fixed_tax_amount' => 183541.80, 'tax_rate_percent' => 35.00, 'excess_over_amount' => 666667.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],

            // --- DAILY SCHEDULE ---
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'DAILY', 'taxable_compensation_from' => 0.00, 'taxable_compensation_to' => 685.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 0.00, 'excess_over_amount' => 0.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'DAILY', 'taxable_compensation_from' => 685.01, 'taxable_compensation_to' => 1096.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 15.00, 'excess_over_amount' => 685.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'DAILY', 'taxable_compensation_from' => 1096.01, 'taxable_compensation_to' => 2192.00, 'fixed_tax_amount' => 61.65, 'tax_rate_percent' => 20.00, 'excess_over_amount' => 1096.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'DAILY', 'taxable_compensation_from' => 2192.01, 'taxable_compensation_to' => 5479.00, 'fixed_tax_amount' => 280.85, 'tax_rate_percent' => 25.00, 'excess_over_amount' => 2192.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'DAILY', 'taxable_compensation_from' => 5479.01, 'taxable_compensation_to' => 21918.00, 'fixed_tax_amount' => 1102.60, 'tax_rate_percent' => 30.00, 'excess_over_amount' => 5479.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'DAILY', 'taxable_compensation_from' => 21918.01, 'taxable_compensation_to' => null, 'fixed_tax_amount' => 6034.30, 'tax_rate_percent' => 35.00, 'excess_over_amount' => 21918.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],

            // --- WEEKLY SCHEDULE ---
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'WEEKLY', 'taxable_compensation_from' => 0.00, 'taxable_compensation_to' => 4808.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 0.00, 'excess_over_amount' => 0.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'WEEKLY', 'taxable_compensation_from' => 4808.01, 'taxable_compensation_to' => 7692.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 15.00, 'excess_over_amount' => 4808.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'WEEKLY', 'taxable_compensation_from' => 7692.01, 'taxable_compensation_to' => 15385.00, 'fixed_tax_amount' => 432.60, 'tax_rate_percent' => 20.00, 'excess_over_amount' => 7692.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'WEEKLY', 'taxable_compensation_from' => 15385.01, 'taxable_compensation_to' => 38462.00, 'fixed_tax_amount' => 1971.20, 'tax_rate_percent' => 25.00, 'excess_over_amount' => 15385.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'WEEKLY', 'taxable_compensation_from' => 38462.01, 'taxable_compensation_to' => 153846.00, 'fixed_tax_amount' => 7740.45, 'tax_rate_percent' => 30.00, 'excess_over_amount' => 38462.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'WEEKLY', 'taxable_compensation_from' => 153846.01, 'taxable_compensation_to' => null, 'fixed_tax_amount' => 42355.65, 'tax_rate_percent' => 35.00, 'excess_over_amount' => 153846.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],

            // --- BI-WEEKLY SCHEDULE ---
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'BI_WEEKLY', 'taxable_compensation_from' => 0.00, 'taxable_compensation_to' => 9615.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 0.00, 'excess_over_amount' => 0.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'BI_WEEKLY', 'taxable_compensation_from' => 9615.01, 'taxable_compensation_to' => 15385.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 15.00, 'excess_over_amount' => 9615.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'BI_WEEKLY', 'taxable_compensation_from' => 15385.01, 'taxable_compensation_to' => 30769.00, 'fixed_tax_amount' => 865.50, 'tax_rate_percent' => 20.00, 'excess_over_amount' => 15385.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'BI_WEEKLY', 'taxable_compensation_from' => 30769.01, 'taxable_compensation_to' => 76923.00, 'fixed_tax_amount' => 3942.30, 'tax_rate_percent' => 25.00, 'excess_over_amount' => 30769.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'BI_WEEKLY', 'taxable_compensation_from' => 76923.01, 'taxable_compensation_to' => 307692.00, 'fixed_tax_amount' => 15480.80, 'tax_rate_percent' => 30.00, 'excess_over_amount' => 76923.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'BI_WEEKLY', 'taxable_compensation_from' => 307692.01, 'taxable_compensation_to' => null, 'fixed_tax_amount' => 84711.50, 'tax_rate_percent' => 35.00, 'excess_over_amount' => 307692.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],

            // --- ANNUAL SCHEDULE (Year-End & BIR 2316 / Alphalist) ---
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'ANNUAL', 'taxable_compensation_from' => 0.00, 'taxable_compensation_to' => 250000.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 0.00, 'excess_over_amount' => 0.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'ANNUAL', 'taxable_compensation_from' => 250000.01, 'taxable_compensation_to' => 400000.00, 'fixed_tax_amount' => 0.00, 'tax_rate_percent' => 15.00, 'excess_over_amount' => 250000.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'ANNUAL', 'taxable_compensation_from' => 400000.01, 'taxable_compensation_to' => 800000.00, 'fixed_tax_amount' => 22500.00, 'tax_rate_percent' => 20.00, 'excess_over_amount' => 400000.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'ANNUAL', 'taxable_compensation_from' => 800000.01, 'taxable_compensation_to' => 2000000.00, 'fixed_tax_amount' => 102500.00, 'tax_rate_percent' => 25.00, 'excess_over_amount' => 800000.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'ANNUAL', 'taxable_compensation_from' => 2000000.01, 'taxable_compensation_to' => 8000000.00, 'fixed_tax_amount' => 402500.00, 'tax_rate_percent' => 30.00, 'excess_over_amount' => 2000000.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['effective_date' => '2023-01-01', 'payroll_frequency' => 'ANNUAL', 'taxable_compensation_from' => 8000000.01, 'taxable_compensation_to' => null, 'fixed_tax_amount' => 2202500.00, 'tax_rate_percent' => 35.00, 'excess_over_amount' => 8000000.00, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($brackets as $b) {
            DB::table('bir_tax_table')->updateOrInsert(
                [
                    'payroll_frequency' => $b['payroll_frequency'],
                    'taxable_compensation_from' => $b['taxable_compensation_from'],
                    'effective_date' => $b['effective_date'],
                ],
                $b
            );
        }
    }
}
