<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalaryAdjustmentTypesSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Annual Increase',        'description' => 'Regular yearly salary increase'],
            ['name' => 'Performance Adjustment', 'description' => 'Merit-based raise from performance review'],
            ['name' => 'Promotion',              'description' => 'Salary change due to job promotion'],
            ['name' => 'Regularization',         'description' => 'Salary update upon regularization'],
            ['name' => 'Market Adjustment',      'description' => 'Alignment with current market rates'],
        ];

        foreach ($types as $type) {
            DB::table('salary_adjustment_types')->updateOrInsert(
                ['name' => $type['name']],
                ['description' => $type['description'], 'is_active' => 1]
            );
        }
    }
}
