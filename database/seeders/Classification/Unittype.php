<?php

namespace Database\Seeders\Classification;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Unittype extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('unittype')->insert([
            [
                'type' => 'Organization',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Division',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Department',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Section',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Sub-Section',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
