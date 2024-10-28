<?php

namespace Database\Seeders\DisciplinaryAction;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DisciplinaryActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sdate = Carbon::create(fake()->dateTimeBetween('-4 months', '-2 months'));
        $edate = Carbon::create(fake()->dateTimeBetween($sdate, $sdate->copy()->addDays(5)));

        DB::table('accountdiscipaction')->insert([
            [
                'userid' => '2',
                'discip_action' => $type = fake()->randomElement([
                    'Suspension',
                    'Verbal Warnings',
                    'Written Warnings',
                    'Terminations'
                ]),
                'sdate' => match ($type) {
                  'Suspension' => $sdate,
                  default => $sdate->copy(),
                },
                'edate' => match ($type) {
                    'Suspension' => $edate,
                  default => $edate->copy(),
                },
                'penalty' => match ($type) {
                    'Suspension' => floor($sdate->diffInDays($edate)) . ' days suspension',
                    'Verbal Warnings' => '1 on 1 interview',
                    'Written Warnings' => 'Notice to Explain',
                    'Terminations' => 'Termination',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '3',
                'discip_action' => $type = fake()->randomElement([
                    'Suspension',
                    'Verbal Warnings',
                    'Written Warnings',
                    'Terminations'
                ]),
                'sdate' => match ($type) {
                  'Suspension' => $sdate,
                  default => $sdate->copy(),
                },
                'edate' => match ($type) {
                    'Suspension' => $edate,
                  default => $edate->copy(),
                },
                'penalty' => match ($type) {
                    'Suspension' => $sdate->diffInDays($edate) . ' days suspension',
                    'Verbal Warnings' => '1 on 1 interview',
                    'Written Warnings' => 'Notice to Explain',
                    'Terminations' => 'Termination',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '4',
                'discip_action' => $type = fake()->randomElement([
                    'Suspension',
                    'Verbal Warnings',
                    'Written Warnings',
                    'Terminations'
                ]),
                'sdate' => match ($type) {
                  'Suspension' => $sdate,
                  default => $sdate->copy(),
                },
                'edate' => match ($type) {
                    'Suspension' => $edate,
                  default => $edate->copy(),
                },
                'penalty' => match ($type) {
                    'Suspension' => $sdate->diffInDays($edate) . ' days suspension',
                    'Verbal Warnings' => '1 on 1 interview',
                    'Written Warnings' => 'Notice to Explain',
                    'Terminations' => 'Termination',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '5',
                'discip_action' => $type = fake()->randomElement([
                    'Suspension',
                    'Verbal Warnings',
                    'Written Warnings',
                    'Terminations'
                ]),
                'sdate' => match ($type) {
                  'Suspension' => $sdate,
                  default => $sdate->copy(),
                },
                'edate' => match ($type) {
                    'Suspension' => $edate,
                  default => $edate->copy(),
                },
                'penalty' => match ($type) {
                    'Suspension' => $sdate->diffInDays($edate) . ' days suspension',
                    'Verbal Warnings' => '1 on 1 interview',
                    'Written Warnings' => 'Notice to Explain',
                    'Terminations' => 'Termination',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '6',
                'discip_action' => $type = fake()->randomElement([
                    'Suspension',
                    'Verbal Warnings',
                    'Written Warnings',
                    'Terminations'
                ]),
                'sdate' => match ($type) {
                  'Suspension' => $sdate,
                  default => $sdate->copy(),
                },
                'edate' => match ($type) {
                    'Suspension' => $edate,
                  default => $edate->copy(),
                },
                'penalty' => match ($type) {
                    'Suspension' => $sdate->diffInDays($edate) . ' days suspension',
                    'Verbal Warnings' => '1 on 1 interview',
                    'Written Warnings' => 'Notice to Explain',
                    'Terminations' => 'Termination',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '7',
                'discip_action' => $type = fake()->randomElement([
                    'Suspension',
                    'Verbal Warnings',
                    'Written Warnings',
                    'Terminations'
                ]),
                'sdate' => match ($type) {
                  'Suspension' => $sdate,
                  default => $sdate->copy(),
                },
                'edate' => match ($type) {
                    'Suspension' => $edate,
                  default => $edate->copy(),
                },
                'penalty' => match ($type) {
                    'Suspension' => $sdate->diffInDays($edate) . ' days suspension',
                    'Verbal Warnings' => '1 on 1 interview',
                    'Written Warnings' => 'Notice to Explain',
                    'Terminations' => 'Termination',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '8',
                'discip_action' => $type = fake()->randomElement([
                    'Suspension',
                    'Verbal Warnings',
                    'Written Warnings',
                    'Terminations'
                ]),
                'sdate' => match ($type) {
                  'Suspension' => $sdate,
                  default => $sdate->copy(),
                },
                'edate' => match ($type) {
                    'Suspension' => $edate,
                  default => $edate->copy(),
                },
                'penalty' => match ($type) {
                    'Suspension' => $sdate->diffInDays($edate) . ' days suspension',
                    'Verbal Warnings' => '1 on 1 interview',
                    'Written Warnings' => 'Notice to Explain',
                    'Terminations' => 'Termination',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '9',
                'discip_action' => $type = fake()->randomElement([
                    'Suspension',
                    'Verbal Warnings',
                    'Written Warnings',
                    'Terminations'
                ]),
                'sdate' => match ($type) {
                  'Suspension' => $sdate,
                  default => $sdate->copy(),
                },
                'edate' => match ($type) {
                    'Suspension' => $edate,
                  default => $edate->copy(),
                },
                'penalty' => match ($type) {
                    'Suspension' => $sdate->diffInDays($edate) . ' days suspension',
                    'Verbal Warnings' => '1 on 1 interview',
                    'Written Warnings' => 'Notice to Explain',
                    'Terminations' => 'Termination',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '10',
                'discip_action' => $type = fake()->randomElement([
                    'Suspension',
                    'Verbal Warnings',
                    'Written Warnings',
                    'Terminations'
                ]),
                'sdate' => match ($type) {
                  'Suspension' => $sdate,
                  default => $sdate->copy(),
                },
                'edate' => match ($type) {
                    'Suspension' => $edate,
                  default => $edate->copy(),
                },
                'penalty' => match ($type) {
                    'Suspension' => $sdate->diffInDays($edate) . ' days suspension',
                    'Verbal Warnings' => '1 on 1 interview',
                    'Written Warnings' => 'Notice to Explain',
                    'Terminations' => 'Termination',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '11',
                'discip_action' => $type = fake()->randomElement([
                    'Suspension',
                    'Verbal Warnings',
                    'Written Warnings',
                    'Terminations'
                ]),
                'sdate' => match ($type) {
                  'Suspension' => $sdate,
                  default => $sdate->copy(),
                },
                'edate' => match ($type) {
                    'Suspension' => $edate,
                  default => $edate->copy(),
                },
                'penalty' => match ($type) {
                    'Suspension' => $sdate->diffInDays($edate) . ' days suspension',
                    'Verbal Warnings' => '1 on 1 interview',
                    'Written Warnings' => 'Notice to Explain',
                    'Terminations' => 'Termination',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'userid' => '12',
                'discip_action' => $type = fake()->randomElement([
                    'Suspension',
                    'Verbal Warnings',
                    'Written Warnings',
                    'Terminations'
                ]),
                'sdate' => match ($type) {
                  'Suspension' => $sdate,
                  default => $sdate->copy(),
                },
                'edate' => match ($type) {
                    'Suspension' => $edate,
                  default => $edate->copy(),
                },
                'penalty' => match ($type) {
                    'Suspension' => $sdate->diffInDays($edate) . ' days suspension',
                    'Verbal Warnings' => '1 on 1 interview',
                    'Written Warnings' => 'Notice to Explain',
                    'Terminations' => 'Termination',
                },
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }


}
