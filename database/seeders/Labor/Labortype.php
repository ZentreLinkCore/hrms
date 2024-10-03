<?php

namespace Database\Seeders\Labor;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Labortype extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('labortype')->insert([
            [
                'type' => 'Direct Labor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Indirect Labor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'G & A',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Fixed Labor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
