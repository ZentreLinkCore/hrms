<?php

namespace Database\Seeders\Payroll;

use Illuminate\Database\Seeder;

class ThirteenthMonthPeriod extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $years = [2024, 2025, 2026];

        foreach ($years as $year) {
            switch ($year) {
                case 2026:
                    \App\Models\ThirteenthMonthPeriod::firstOrCreate(
                        ['year' => '2026'],
                        [
                            'period_start' => "2026-01-01",
                            'period_end' => "2026-12-31",
                            'paydate' => "2026-12-15",
                            'pay_process_status' => 0,
                            'status' => 1
                        ]
                    );
                    break;

                default:
                    \App\Models\ThirteenthMonthPeriod::firstOrCreate(
                        ['year' => $year],
                        [
                            'period_start' => "{$year}-01-01",
                            'period_end' => "{$year}-12-31",
                            'paydate' => "{$year}-12-15",
                            'pay_process_status' => 1,
                            'status' => 1
                        ]
                    );
                    break;
            }
        }
    }
}