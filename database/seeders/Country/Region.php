<?php

namespace Database\Seeders\Country;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Region extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('region')->insert([
            [
                'psgcCode' => '010000000', 
                'regDesc' => 'REGION I (ILOCOS REGION)',
                'regCode' => '01',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '020000000', 
                'regDesc' => 'REGION II (CAGAYAN VALLEY)',
                'regCode' => '02',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '030000000', 
                'regDesc' => 'REGION III (CENTRAL LUZON)',
                'regCode' => '03',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '040000000', 
                'regDesc' => 'REGION IV-A (CALABARZON)',
                'regCode' => '04',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '170000000', 
                'regDesc' => 'REGION IV-B (MIMAROPA)',
                'regCode' => '17',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '050000000', 
                'regDesc' => 'REGION V (BICOL REGION)',
                'regCode' => '05',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '060000000', 
                'regDesc' => 'REGION VI (WESTERN VISAYAS)',
                'regCode' => '06',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '070000000', 
                'regDesc' => 'REGION VII (CENTRAL VISAYAS)',
                'regCode' => '07',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '080000000', 
                'regDesc' => 'REGION VIII (EASTERN VISAYAS)',
                'regCode' => '08',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '090000000', 
                'regDesc' => 'REGION IX (ZAMBOANGA PENINSULA)',
                'regCode' => '09',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '100000000', 
                'regDesc' => 'REGION X (NORTHERN MINDANAO)',
                'regCode' => '10',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '110000000', 
                'regDesc' => 'REGION XI (DAVAO REGION)',
                'regCode' => '11',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '120000000', 
                'regDesc' => 'REGION XII (SOCCSKSARGEN)',
                'regCode' => '12',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '130000000', 
                'regDesc' => 'NATIONAL CAPITAL REGION (NCR)',
                'regCode' => '13',
                'min_wage' => '570.00'
            ],
            [
                'psgcCode' => '140000000', 
                'regDesc' => 'CORDILLERA ADMINISTRATIVE REGION (CAR)',
                'regCode' => '14',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '150000000', 
                'regDesc' => 'AUTONOMOUS REGION IN MUSLIM MINDANAO (ARMM)',
                'regCode' => '15',
                'min_wage' => '0.00'
            ],
            [
                'psgcCode' => '160000000', 
                'regDesc' => 'REGION XIII (Caraga)',
                'regCode' => '16',
                'min_wage' => '0.00'
            ],
        ]);
    }
}
