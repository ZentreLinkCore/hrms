<?php

namespace Database\Seeders\Licences;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LicensesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('licenses')->insert([
            [
                'userid' => '2',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '2',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '3',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '3',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '4',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '4',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '5',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '5',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '6',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '6',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '7',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '7',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '8',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '8',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '9',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '9',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '10',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '10',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '11',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '11',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '12',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '12',
                'type' => fake()->randomElement([
                    'Passport', 
                    'Driving License', 
                    'Voter ID', 
                    'National ID', 
                    'Residence Permit'
                ]),
                'number' => fake()->bothify('??####-######'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
