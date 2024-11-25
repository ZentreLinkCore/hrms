<?php

namespace Database\Seeders\Timesheet;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Timesheet extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('timesheet')->insert([
            [
                'temp' => fake()->randomFloat(2, 36.5, 38.5),
                'idacct' => 2,
                'day' => Carbon::now()->subDay()->format('l'),
                'date' => now()->subDay(),
                'idshift' => 86,
                'shiftin' => '08:00:00',
                'shiftout' => '17:00:00',
                'date_in' => now()->subDay(),
                'timein' => '07:57:00',
                'date_out' => now()->subDay(),
                'timeout' => '17:04:00',
                'date_in2' => null,
                'timein2' => null,
                'date_out2' => null,
                'timeout2' => null,
                'late' => '0.00',
                'ut' => '0.00',
                'absent' => '0.00',
                'reghrs' => '8.00',
                'acthrs' => '9.12',
                'excess' => '0.07',
                'np' => '0.00',
                'np_start' => now()->subDay()->format('Y-m-d') . ' 22:00:00',
                'np_end' => now()->subDay()->addDay()->format('Y-m-d') . ' 06:00:00',
                'holidayid' => null,
                'idpayperiod' => 1,
                'locationin' => 'SUB Entrance',
                'locationout' => 'SUB Exit',
                'locationin1' => null,
                'locationout2' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'temp' => fake()->randomFloat(2, 36.5, 38.5),
                'idacct' => 2,
                'day' => Carbon::now()->format('l'),
                'date' => now(),
                'idshift' => 86,
                'shiftin' => '08:00:00',
                'shiftout' => '17:00:00',
                'date_in' => now(),
                'timein' => '07:57:00',
                'date_out' => now(),
                'timeout' => '17:04:00',
                'date_in2' => null,
                'timein2' => null,
                'date_out2' => null,
                'timeout2' => null,
                'late' => '0.00',
                'ut' => '0.00',
                'absent' => '0.00',
                'reghrs' => '8.00',
                'acthrs' => '9.12',
                'excess' => '0.07',
                'np' => '0.00',
                'np_start' => now()->format('Y-m-d') . ' 22:00:00',
                'np_end' => now()->addDay()->format('Y-m-d') . ' 06:00:00',
                'holidayid' => null,
                'idpayperiod' => 1,
                'locationin' => 'SUB Entrance',
                'locationout' => 'SUB Exit',
                'locationin1' => null,
                'locationout2' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
