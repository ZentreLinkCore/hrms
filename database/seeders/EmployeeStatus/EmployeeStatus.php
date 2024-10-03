<?php

namespace Database\Seeders\EmployeeStatus;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeStatus extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employee_status')->insert([
            [
                'type' => 'Trainee',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Probationary',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Casual',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Contractual',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Regular',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'End of Term',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Applicant',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
