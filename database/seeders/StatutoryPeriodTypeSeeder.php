<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatutoryPeriodTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Updates all existing accountjob records to set default government contribution
     * deductions (SSS, PhilHealth, Pag-IBIG, Tax) to 1st Half ([1]).
     */
    public function run(): void
    {
        $firstHalfJson = json_encode([1]);

        DB::table('accountjob')
            ->whereNull('sss_period_type')
            ->orWhere('sss_period_type', '')
            ->orWhere('sss_period_type', '[]')
            ->orWhere('sss_period_type', 'null')
            ->update(['sss_period_type' => $firstHalfJson]);

        DB::table('accountjob')
            ->whereNull('philhealth_period_type')
            ->orWhere('philhealth_period_type', '')
            ->orWhere('philhealth_period_type', '[]')
            ->orWhere('philhealth_period_type', 'null')
            ->update(['philhealth_period_type' => $firstHalfJson]);

        DB::table('accountjob')
            ->whereNull('ibig_period_type')
            ->orWhere('ibig_period_type', '')
            ->orWhere('ibig_period_type', '[]')
            ->orWhere('ibig_period_type', 'null')
            ->update(['ibig_period_type' => $firstHalfJson]);

        DB::table('accountjob')
            ->whereNull('internal_revenue_period_type')
            ->orWhere('internal_revenue_period_type', '')
            ->orWhere('internal_revenue_period_type', '[]')
            ->orWhere('internal_revenue_period_type', 'null')
            ->update(['internal_revenue_period_type' => $firstHalfJson]);
    }
}
