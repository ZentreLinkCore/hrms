<?php

namespace Database\Seeders\TrainingsOrExam;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainingsOrExam extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('trainings_or_exam')->insert([
            [
                'userid' => '2',
                'date' => fake()->dateTimeBetween('-4 years', '-2 years')->format('Y-m-d'),
                'issueorg' => fake()->words(2, true),
                'description' => fake()->sentence(),
                'location' => fake()->state(),
                'facilitator' => fake()->name(),
                'type' => 'training',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '2',
                'date' => fake()->dateTimeBetween('-4 years', '-2 years')->format('Y-m-d'),
                'issueorg' => fake()->words(2, true),
                'description' => fake()->sentence(),
                'location' => fake()->state(),
                'facilitator' => fake()->name(),
                'type' => 'exam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '3',
                'date' => fake()->dateTimeBetween('-4 years', '-2 years')->format('Y-m-d'),
                'issueorg' => fake()->words(2, true),
                'description' => fake()->sentence(),
                'location' => fake()->state(),
                'facilitator' => fake()->name(),
                'type' => 'training',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '3',
                'date' => fake()->dateTimeBetween('-4 years', '-2 years')->format('Y-m-d'),
                'issueorg' => fake()->words(2, true),
                'description' => fake()->sentence(),
                'location' => fake()->state(),
                'facilitator' => fake()->name(),
                'type' => 'exam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
