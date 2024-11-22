<?php

namespace Database\Seeders\Awards;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AwardsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('accountawards')->insert([
            [
                'idacct' => '2',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'idacct' => '3',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'idacct' => '4',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'idacct' => '5',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'idacct' => '6',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'idacct' => '7',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'idacct' => '8',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'idacct' => '9',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'idacct' => '10',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'idacct' => '11',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'idacct' => '12',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'idacct' => '13',
                'title' => fake()->randomElement([
                    'Employee of the Month',
                    'Best Performer',
                    'Top Innovator',
                    'Outstanding Achievement'
                ]),
                'date' => Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months')),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
