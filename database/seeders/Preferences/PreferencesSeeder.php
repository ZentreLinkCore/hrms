<?php

namespace Database\Seeders\Preferences;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PreferencesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('preferences')->insert([
            [
                'alias' => 'CGP',
                'prefname' => 'Cutoff Grace Period',
                'remarks' => 'Cutoff Grace Period',
                'idmeasure' => 3,
                'value' => 5,
                'createdby' => 1,
                'flags' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'alias' => 'HTEMP-ER',
                'prefname' => 'High Temperature',
                'remarks' => 'Email Notification Receiver',
                'idmeasure' => 11,
                'value' => 57,
                'createdby' => 1,
                'flags' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
