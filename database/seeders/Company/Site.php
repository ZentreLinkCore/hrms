<?php

namespace Database\Seeders\Company;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Site extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('site')->insert([
            [
                'name' => 'Startup Builder Cebu Inc.',
                'region_id' => 8,
                'province_id' => 40,
                'municipal_id' => 888,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
