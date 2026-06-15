<?php

namespace Database\Seeders\Allowances;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeAllowances extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('allowance_types')->insert([
            ['code' => 'TRANSPORTATION', 'name' => 'Transportation', 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'MEAL',           'name' => 'Meal',           'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'COMMUNICATION',  'name' => 'Communication',  'status' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('benefit_types')->insert([
            ['code' => 'HEALTH',     'name' => 'Health Insurance', 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'LIFE',       'name' => 'Life Insurance',   'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'RETIREMENT', 'name' => 'Retirement Plan',  'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'STOCK',      'name' => 'Stock Options',    'status' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Assumes idacct = 1 exists
        $allowance1 = DB::table('employee_allowances')->insertGetId([
            'idacct' => 1,
            'allowance_type_id' => 1,
            'method' => 1,
            'amount' => 3000.00,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $allowance2 = DB::table('employee_allowances')->insertGetId([
            'idacct' => 1,
            'allowance_type_id' => 2,
            'method' => 1,
            'amount' => 2500.00,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $allowance3 = DB::table('employee_allowances')->insertGetId([
            'idacct' => 1,
            'allowance_type_id' => 3,
            'method' => 1,
            'amount' => 1500.00,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('employee_allowance_periods')->insert([
            ['employee_allowance_id' => $allowance1, 'period_code' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['employee_allowance_id' => $allowance1, 'period_code' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['employee_allowance_id' => $allowance2, 'period_code' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['employee_allowance_id' => $allowance3, 'period_code' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('employee_benefits')->insert([
            ['idacct' => 1, 'benefit_type_id' => 1, 'effective_from' => now(), 'effective_to' => now(), 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['idacct' => 1, 'benefit_type_id' => 2, 'effective_from' => now(), 'effective_to' => now(), 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['idacct' => 1, 'benefit_type_id' => 3, 'effective_from' => now(), 'effective_to' => now(), 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['idacct' => 1, 'benefit_type_id' => 4, 'effective_from' => now(), 'effective_to' => now(), 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}