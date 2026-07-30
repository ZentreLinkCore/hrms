<?php

namespace Database\Seeders\Company;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Company extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('company')->updateOrInsert(
            ['id' => 1],
            [
                'unittype' => 1,
                'employername' => null,
                'rdo' => null,
                'companyname' => 'Startup Builder Inc.',
                'trade_name' => null,
                'profile' => null,
                'cnumber' => '09090909099',
                'fnumber' => null,
                'email' => 'startupbuilder.example.com',
                'idtype' => 2,
                'idind' => 7,
                'idsize' => 4,
                'website' => 'startupbuilder.net',
                'idbir' => '000-000-000-000',
                'idsss' => '00-0000000-0',
                'idibig' => '00-000000000-0',
                'idhealth' => '00-000000000-0',
                'addr_bldg' => null,
                'addr_street' => null,
                'addr_brgy' => null,
                'addr_city' => null,
                'addr_prov' => null,
                'addr_code' => null,
                'mission' => 'mission',
                'vision' => 'vision',
                'created_at' => '2024-10-09 16:00:00',
                'updated_at' => '2024-10-09 16:00:00',
            ]
        );
    }
}
