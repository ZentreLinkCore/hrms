<?php

namespace Database\Seeders\Payroll;

use Illuminate\Database\Seeder;
use App\Models\SssContributionTable;
use Illuminate\Support\Facades\DB;

class SssContributionTableSeeder extends Seeder
{
    public function run(): void
    {
        $brackets = [
            [
                'effective_year' => 2026,
                'effective_date' => '2026-01-01',
                'salary_min' => 0.00,
                'salary_max' => 4249.99,
                'msc' => 4000.00,
                'ee_regular' => 180.00,
                'er_regular' => 380.00,
                'ec_share' => 10.00,
                'wisp_ee' => 0.00,
                'wisp_er' => 0.00,
                'total_ee' => 180.00,
                'total_er' => 390.00,
                'total_contribution' => 570.00,
                'is_active' => true,
            ],
            [
                'effective_year' => 2026,
                'effective_date' => '2026-01-01',
                'salary_min' => 4250.00,
                'salary_max' => 4749.99,
                'msc' => 4500.00,
                'ee_regular' => 202.50,
                'er_regular' => 427.50,
                'ec_share' => 10.00,
                'wisp_ee' => 0.00,
                'wisp_er' => 0.00,
                'total_ee' => 202.50,
                'total_er' => 437.50,
                'total_contribution' => 640.00,
                'is_active' => true,
            ],
            [
                'effective_year' => 2026,
                'effective_date' => '2026-01-01',
                'salary_min' => 14750.00,
                'salary_max' => 15249.99,
                'msc' => 15000.00,
                'ee_regular' => 675.00,
                'er_regular' => 1425.00,
                'ec_share' => 30.00,
                'wisp_ee' => 0.00,
                'wisp_er' => 0.00,
                'total_ee' => 675.00,
                'total_er' => 1455.00,
                'total_contribution' => 2130.00,
                'is_active' => true,
            ],
            [
                'effective_year' => 2026,
                'effective_date' => '2026-01-01',
                'salary_min' => 19750.00,
                'salary_max' => 20249.99,
                'msc' => 20000.00,
                'ee_regular' => 900.00,
                'er_regular' => 1900.00,
                'ec_share' => 30.00,
                'wisp_ee' => 0.00,
                'wisp_er' => 0.00,
                'total_ee' => 900.00,
                'total_er' => 1930.00,
                'total_contribution' => 2830.00,
                'is_active' => true,
            ],
            [
                'effective_year' => 2026,
                'effective_date' => '2026-01-01',
                'salary_min' => 24750.00,
                'salary_max' => 25249.99,
                'msc' => 25000.00,
                'ee_regular' => 900.00,
                'er_regular' => 1900.00,
                'ec_share' => 30.00,
                'wisp_ee' => 225.00,
                'wisp_er' => 475.00,
                'total_ee' => 1125.00,
                'total_er' => 2405.00,
                'total_contribution' => 3530.00,
                'is_active' => true,
            ],
            [
                'effective_year' => 2026,
                'effective_date' => '2026-01-01',
                'salary_min' => 29750.00,
                'salary_max' => 30249.99,
                'msc' => 30000.00,
                'ee_regular' => 900.00,
                'er_regular' => 1900.00,
                'ec_share' => 30.00,
                'wisp_ee' => 450.00,
                'wisp_er' => 950.00,
                'total_ee' => 1350.00,
                'total_er' => 2880.00,
                'total_contribution' => 4230.00,
                'is_active' => true,
            ],
            [
                'effective_year' => 2026,
                'effective_date' => '2026-01-01',
                'salary_min' => 34750.00,
                'salary_max' => null,
                'msc' => 35000.00,
                'ee_regular' => 900.00,
                'er_regular' => 1900.00,
                'ec_share' => 30.00,
                'wisp_ee' => 675.00,
                'wisp_er' => 1425.00,
                'total_ee' => 1575.00,
                'total_er' => 3355.00,
                'total_contribution' => 4930.00,
                'is_active' => true,
            ],
        ];

        foreach ($brackets as $bracket) {
            SssContributionTable::updateOrCreate(
                [
                    'effective_year' => $bracket['effective_year'],
                    'salary_min' => $bracket['salary_min'],
                ],
                $bracket
            );
        }
    }
}
