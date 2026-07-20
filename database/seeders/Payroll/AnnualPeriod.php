<?php

namespace Database\Seeders\Payroll;

use Illuminate\Database\Seeder;
use App\Models\AnnualPeriod as AnnualPeriodModel;

class AnnualPeriod extends Seeder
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
                    AnnualPeriodModel::firstOrCreate(
                        ['year' => 2026],
                        [
                            'period_start' => "2026-01-01",
                            'period_end' => "2026-12-31",

                            'paydate_13th' => "2026-12-15",
                            'pay_process_status_13th' => 0,

                            'paydate_yearend' => "2026-12-31",
                            'pay_process_status_yearend' => 0,

                            'status' => 1
                        ]
                    );
                    break;

                default:
                    AnnualPeriodModel::firstOrCreate(
                        ['year' => $year],
                        [
                            'period_start' => "{$year}-01-01",
                            'period_end' => "{$year}-12-31",

                            'paydate_13th' => "{$year}-12-15",
                            'pay_process_status_13th' => 1,

                            'paydate_yearend' => "{$year}-12-31",
                            'pay_process_status_yearend' => 1,

                            'status' => 1
                        ]
                    );
                    break;
            }
        }
    }
}
