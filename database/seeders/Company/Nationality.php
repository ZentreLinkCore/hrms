<?php

namespace Database\Seeders\Company;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Nationality extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('nationality')->insert([
            [
                'name' => 'Filipino',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'British',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'German',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Korean',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'American',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Taiwanese',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Chinese',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
