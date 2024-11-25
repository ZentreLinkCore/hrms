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
                'idacct' => '2',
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
                'idacct' => '2',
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
                'idacct' => '3',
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
                'idacct' => '3',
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
                'idacct' => '4',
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
                'idacct' => '4',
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
                'idacct' => '5',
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
                'idacct' => '5',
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
                'idacct' => '6',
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
                'idacct' => '6',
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
                'idacct' => '7',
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
                'idacct' => '7',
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
                'idacct' => '8',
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
                'idacct' => '8',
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
                'idacct' => '9',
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
                'idacct' => '9',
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
                'idacct' => '10',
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
                'idacct' => '10',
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
                'idacct' => '11',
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
                'idacct' => '11',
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
                'idacct' => '12',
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
                'idacct' => '12',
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
