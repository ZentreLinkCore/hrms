<?php

namespace Database\Seeders\SAPCode;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SAPCode extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sapcodes')->insert([
            [
                'sapcodes' => '211001',
                'desc' => 'Accounts Payable-Trade',
                'coaid' => '1',
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'sapcodes' => '114008',
                'desc' => 'Advances Employees',
                'coaid' => '1',
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'sapcodes' => '114009',
                'desc' => 'Advances Others',
                'coaid' => '1',
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'sapcodes' => '615006',
                'desc' => 'Benefits Payroll - PH',
                'coaid' => '1',
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'sapcodes' => '212012',
                'desc' => 'Due to Affiliates',
                'coaid' => '3',
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
