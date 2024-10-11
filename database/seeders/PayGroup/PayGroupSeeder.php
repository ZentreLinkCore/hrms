<?php

namespace Database\Seeders\PayGroup;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PayGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('paygroup')->insert([
            [
                'code' => 'S',
                'group' => 'Executives',
                'period' => 'Semi-Monthly',
                'alias' => 'NULL',
                'flags' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'M',
                'group' => 'Monthlies',
                'period' => 'Semi-Monthly',
                'alias' => 'NULL',
                'flags' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C',
                'group' => 'Managers',
                'period' => 'Semi-Monthly',
                'alias' => 'NULL',
                'flags' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'D',
                'group' => 'Dailies',
                'period' => 'Semi-Monthly',
                'alias' => 'NULL',
                'flags' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
