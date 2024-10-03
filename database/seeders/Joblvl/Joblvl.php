<?php

namespace Database\Seeders\Joblvl;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Joblvl extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('joblvl')->insert([
            [
                'type' => 'General Manager',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Executive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Manager',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Department Head',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Supervisor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Rank & File',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
