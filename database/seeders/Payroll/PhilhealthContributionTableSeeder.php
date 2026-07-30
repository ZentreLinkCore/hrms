<?php

namespace Database\Seeders\Payroll;

use Illuminate\Database\Seeder;
use App\Models\PhilhealthContributionTable;

class PhilhealthContributionTableSeeder extends Seeder
{
    public function run(): void
    {
        PhilhealthContributionTable::updateOrCreate(
            ['effective_year' => 2026],
            [
                'description' => 'PhilHealth Universal Health Care (RA 11223) - 2026 Schedule',
                'effective_date' => '2026-01-01',
                'salary_floor' => 10000.00,
                'salary_ceiling' => 100000.00,
                'contribution_rate' => 5.00,
                'ee_share_ratio' => 50.00,
                'er_share_ratio' => 50.00,
                'is_active' => true,
                'notes' => 'Official 5.0% premium contribution rate with ₱10,000 floor and ₱100,000 ceiling per PhilHealth Circular No. 2024-0001.',
                'created_by' => 'System Seeder',
                'updated_by' => 'System Seeder',
            ]
        );

        PhilhealthContributionTable::updateOrCreate(
            ['effective_year' => 2025],
            [
                'description' => 'PhilHealth Universal Health Care (RA 11223) - 2025 Schedule',
                'effective_date' => '2025-01-01',
                'salary_floor' => 10000.00,
                'salary_ceiling' => 100000.00,
                'contribution_rate' => 5.00,
                'ee_share_ratio' => 50.00,
                'er_share_ratio' => 50.00,
                'is_active' => false,
                'notes' => 'Prior 2025 schedule archive under RA 11223.',
                'created_by' => 'System Seeder',
                'updated_by' => 'System Seeder',
            ]
        );
    }
}
