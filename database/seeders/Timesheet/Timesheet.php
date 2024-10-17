<?php

namespace Database\Seeders\Timesheet;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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
                'userid' => 2,
                'day' => 'Thursday',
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
