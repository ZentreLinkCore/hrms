<?php

namespace Database\Seeders\Allowances;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AllowanceType extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement("
            INSERT INTO `allowances_type` (type, created_at, updated_at)
            VALUES ('IHG Allowance','2024-11-25 00:00:00','2024-11-25 00:00:00'),
                   ('PME Allowance','2024-11-25 00:00:00','2024-11-25 00:00:00'),
                   ('Business Performance Allowance','2024-11-25 00:00:00','2024-11-25 00:00:00'),
                   ('Cell Allowance','2024-11-25 00:00:00','2024-11-25 00:00:00'),
                   ('Housing Allowance','2024-11-25 00:00:00','2024-11-25 00:00:00');");
    }
}
