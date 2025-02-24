<?php

namespace Database\Seeders\ChartofAccount;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChartofAccount extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('chartofaccounts')->insert([
            [
                'code' => '531000',
                'desc' => 'Salaries & Wages',
                'status' => '1',
                'type' => 'Asset',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '531125',
                'desc' => 'Overtime',
                'status' => '1',
                'type' => 'Asset',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '531227',
                'desc' => 'Solo Parent Leave',
                'status' => '1',
                'type' => 'Asset',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '531575',
                'desc' => 'SSS/Philhealth/ECC Employer',
                'status' => '1',
                'type' => 'Asset',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '531850',
                'desc' => 'Fringe Benefit-Meal&Duty Allow',
                'status' => '1',
                'type' => 'Asset',
                'created_at' => now(),
                'updated_at' => now(),
            ],
       ]); 
    }
}
