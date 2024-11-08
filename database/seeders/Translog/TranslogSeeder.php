<?php

namespace Database\Seeders\Translog;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class TranslogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('translog')->insert([
            [
                'date' => Carbon::create(fake()->dateTimeBetween('-1 month', 'now')),
                'time' => fake()->time(),
                'module' => 'HR Access',
                'action' => $action = fake()->randomElement([
                            'Update gender for Test.',
                            'Update marital status for Test.',
                            'Update weight for Test.',
                            'Update hieght for Test.'
                        ]),
                'oldvalue' => match ($action) {
                            'Update gender for Test.' => 'Male',
                            'Update marital status for Test.' => 'Married',
                            'Update weight for Test.' => '70',
                            'Update hieght for Test.' => '170',
                        },
                'newvalue' => match ($action) {
                            'Update gender for Test.' => 'Female',
                            'Update marital status for Test.' => 'Single',
                            'Update weight for Test.' => '80',
                            'Update hieght for Test.' => '180',
                        },
                'createdby' => '1',
                'ip_address' => fake()->ipv4(),
                'mac_address' => fake()->macAddress(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => Carbon::create(fake()->dateTimeBetween('-1 month', 'now')),
                'time' => fake()->time(),
                'module' => 'HR Access',
                'action' => $action = fake()->randomElement([
                            'Update gender for Test.',
                            'Update marital status for Test.',
                            'Update weight for Test.',
                            'Update hieght for Test.'
                        ]),
                'oldvalue' => match ($action) {
                            'Update gender for Test.' => 'Male',
                            'Update marital status for Test.' => 'Married',
                            'Update weight for Test.' => '70',
                            'Update hieght for Test.' => '170',
                        },
                'newvalue' => match ($action) {
                            'Update gender for Test.' => 'Female',
                            'Update marital status for Test.' => 'Single',
                            'Update weight for Test.' => '80',
                            'Update hieght for Test.' => '180',
                        },
                'createdby' => '1',
                'ip_address' => fake()->ipv4(),
                'mac_address' => fake()->macAddress(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => Carbon::create(fake()->dateTimeBetween('-1 month', 'now')),
                'time' => fake()->time(),
                'module' => 'HR Access',
                'action' => $action = fake()->randomElement([
                            'Update gender for Test.',
                            'Update marital status for Test.',
                            'Update weight for Test.',
                            'Update hieght for Test.'
                        ]),
                'oldvalue' => match ($action) {
                            'Update gender for Test.' => 'Male',
                            'Update marital status for Test.' => 'Married',
                            'Update weight for Test.' => '70',
                            'Update hieght for Test.' => '170',
                        },
                'newvalue' => match ($action) {
                            'Update gender for Test.' => 'Female',
                            'Update marital status for Test.' => 'Single',
                            'Update weight for Test.' => '80',
                            'Update hieght for Test.' => '180',
                        },
                'createdby' => '1',
                'ip_address' => fake()->ipv4(),
                'mac_address' => fake()->macAddress(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => Carbon::create(fake()->dateTimeBetween('-1 month', 'now')),
                'time' => fake()->time(),
                'module' => 'HR Access',
                'action' => $action = fake()->randomElement([
                            'Update gender for Test.',
                            'Update marital status for Test.',
                            'Update weight for Test.',
                            'Update hieght for Test.'
                        ]),
                'oldvalue' => match ($action) {
                            'Update gender for Test.' => 'Male',
                            'Update marital status for Test.' => 'Married',
                            'Update weight for Test.' => '70',
                            'Update hieght for Test.' => '170',
                        },
                'newvalue' => match ($action) {
                            'Update gender for Test.' => 'Female',
                            'Update marital status for Test.' => 'Single',
                            'Update weight for Test.' => '80',
                            'Update hieght for Test.' => '180',
                        },
                'createdby' => '1',
                'ip_address' => fake()->ipv4(),
                'mac_address' => fake()->macAddress(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => Carbon::create(fake()->dateTimeBetween('-1 month', 'now')),
                'time' => fake()->time(),
                'module' => 'HR Access',
                'action' => $action = fake()->randomElement([
                            'Update gender for Test.',
                            'Update marital status for Test.',
                            'Update weight for Test.',
                            'Update hieght for Test.'
                        ]),
                'oldvalue' => match ($action) {
                            'Update gender for Test.' => 'Male',
                            'Update marital status for Test.' => 'Married',
                            'Update weight for Test.' => '70',
                            'Update hieght for Test.' => '170',
                        },
                'newvalue' => match ($action) {
                            'Update gender for Test.' => 'Female',
                            'Update marital status for Test.' => 'Single',
                            'Update weight for Test.' => '80',
                            'Update hieght for Test.' => '180',
                        },
                'createdby' => '1',
                'ip_address' => fake()->ipv4(),
                'mac_address' => fake()->macAddress(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => Carbon::create(fake()->dateTimeBetween('-1 month', 'now')),
                'time' => fake()->time(),
                'module' => 'HR Access',
                'action' => $action = fake()->randomElement([
                            'Update gender for Test.',
                            'Update marital status for Test.',
                            'Update weight for Test.',
                            'Update hieght for Test.'
                        ]),
                'oldvalue' => match ($action) {
                            'Update gender for Test.' => 'Male',
                            'Update marital status for Test.' => 'Married',
                            'Update weight for Test.' => '70',
                            'Update hieght for Test.' => '170',
                        },
                'newvalue' => match ($action) {
                            'Update gender for Test.' => 'Female',
                            'Update marital status for Test.' => 'Single',
                            'Update weight for Test.' => '80',
                            'Update hieght for Test.' => '180',
                        },
                'createdby' => '1',
                'ip_address' => fake()->ipv4(),
                'mac_address' => fake()->macAddress(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => Carbon::create(fake()->dateTimeBetween('-1 month', 'now')),
                'time' => fake()->time(),
                'module' => 'HR Access',
                'action' => $action = fake()->randomElement([
                            'Update gender for Test.',
                            'Update marital status for Test.',
                            'Update weight for Test.',
                            'Update hieght for Test.'
                        ]),
                'oldvalue' => match ($action) {
                            'Update gender for Test.' => 'Male',
                            'Update marital status for Test.' => 'Married',
                            'Update weight for Test.' => '70',
                            'Update hieght for Test.' => '170',
                        },
                'newvalue' => match ($action) {
                            'Update gender for Test.' => 'Female',
                            'Update marital status for Test.' => 'Single',
                            'Update weight for Test.' => '80',
                            'Update hieght for Test.' => '180',
                        },
                'createdby' => '1',
                'ip_address' => fake()->ipv4(),
                'mac_address' => fake()->macAddress(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => Carbon::create(fake()->dateTimeBetween('-1 month', 'now')),
                'time' => fake()->time(),
                'module' => 'HR Access',
                'action' => $action = fake()->randomElement([
                            'Update gender for Test.',
                            'Update marital status for Test.',
                            'Update weight for Test.',
                            'Update hieght for Test.'
                        ]),
                'oldvalue' => match ($action) {
                            'Update gender for Test.' => 'Male',
                            'Update marital status for Test.' => 'Married',
                            'Update weight for Test.' => '70',
                            'Update hieght for Test.' => '170',
                        },
                'newvalue' => match ($action) {
                            'Update gender for Test.' => 'Female',
                            'Update marital status for Test.' => 'Single',
                            'Update weight for Test.' => '80',
                            'Update hieght for Test.' => '180',
                        },
                'createdby' => '1',
                'ip_address' => fake()->ipv4(),
                'mac_address' => fake()->macAddress(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => Carbon::create(fake()->dateTimeBetween('-1 month', 'now')),
                'time' => fake()->time(),
                'module' => 'HR Access',
                'action' => $action = fake()->randomElement([
                            'Update gender for Test.',
                            'Update marital status for Test.',
                            'Update weight for Test.',
                            'Update hieght for Test.'
                        ]),
                'oldvalue' => match ($action) {
                            'Update gender for Test.' => 'Male',
                            'Update marital status for Test.' => 'Married',
                            'Update weight for Test.' => '70',
                            'Update hieght for Test.' => '170',
                        },
                'newvalue' => match ($action) {
                            'Update gender for Test.' => 'Female',
                            'Update marital status for Test.' => 'Single',
                            'Update weight for Test.' => '80',
                            'Update hieght for Test.' => '180',
                        },
                'createdby' => '1',
                'ip_address' => fake()->ipv4(),
                'mac_address' => fake()->macAddress(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
