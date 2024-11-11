<?php

namespace Database\Seeders\PreferencesMeasure;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PreferencesMeasure extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('prefmeasure')->insert([
            [
                'measure' => 'Minutes',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Hours',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Days',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Years',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Organization',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Department',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Section',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Sub-section',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Position',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Job Level',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Employee Name',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Employee Type',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Location',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Labor Type',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Hired Date',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Regularization Date',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Pay Group',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Per Payout',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'measure' => 'Percentage',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
