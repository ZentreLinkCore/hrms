<?php

namespace Database\Seeders;

use App\Models\NsdLog;
use App\Models\NsdPolicy;
use App\Models\Account;
use App\Models\Timesheet;
use Illuminate\Database\Seeder;

class NsdTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Policy
        NsdPolicy::firstOrCreate([
            'id' => 1
        ], [
            'night_start' => '22:00',
            'night_end' => '06:00',
            'standard_rate' => 10.00,
            'rest_day_special_rate' => 13.00,
            'regular_holiday_rate' => 20.00
        ]);

        // 2. Seed Mock Logs linked to active accounts and timesheets
        $accounts = Account::where('status', 1)->take(10)->get();
        if ($accounts->isEmpty()) {
            return;
        }

        // Clean existing timesheets for these mock tests to avoid duplicates
        Timesheet::whereIn('idacct', $accounts->pluck('id'))->delete();

        $mockTimesheets = [
            [
                'day' => 'Sunday',
                'date' => '2026-06-28',
                'idshift' => 2, // Shift ID 2 is OP 12:00AM - 8:00AM (Night Shift)
                'date_in' => '2026-06-28',
                'timein' => '23:58:00',
                'date_out' => '2026-06-29',
                'timeout' => '08:02:00',
                'reghrs' => 8.00,
                'acthrs' => 8.07,
                'np' => 6.00, // 12AM to 6AM are night premium hours (6 hours)
                'np_start' => '2026-06-28 22:00:00',
                'np_end' => '2026-06-29 06:00:00',
                'is_locked' => 0
            ],
            [
                'day' => 'Sunday',
                'date' => '2026-06-28',
                'idshift' => 2,
                'date_in' => '2026-06-28',
                'timein' => '23:45:00',
                'date_out' => '2026-06-29',
                'timeout' => '07:45:00',
                'reghrs' => 8.00,
                'acthrs' => 8.00,
                'np' => 6.00,
                'np_start' => '2026-06-28 22:00:00',
                'np_end' => '2026-06-29 06:00:00',
                'is_locked' => 0
            ],
            [
                'day' => 'Saturday',
                'date' => '2026-06-27',
                'idshift' => 2,
                'date_in' => '2026-06-27',
                'timein' => '00:00:00',
                'date_out' => '2026-06-27',
                'timeout' => '08:00:00',
                'reghrs' => 8.00,
                'acthrs' => 8.00,
                'np' => 6.00,
                'np_start' => '2026-06-27 22:00:00',
                'np_end' => '2026-06-28 06:00:00',
                'is_locked' => 0
            ],
            [
                'day' => 'Saturday',
                'date' => '2026-06-27',
                'idshift' => 2,
                'date_in' => '2026-06-27',
                'timein' => '00:10:00',
                'date_out' => '2026-06-27',
                'timeout' => '07:05:00',
                'reghrs' => 7.00,
                'acthrs' => 6.92,
                'np' => 5.83,
                'np_start' => '2026-06-27 22:00:00',
                'np_end' => '2026-06-28 06:00:00',
                'is_locked' => 0
            ],
            [
                'day' => 'Friday',
                'date' => '2026-06-26',
                'idshift' => 2,
                'date_in' => '2026-06-26',
                'timein' => '23:55:00',
                'date_out' => '2026-06-27',
                'timeout' => '08:10:00',
                'reghrs' => 8.00,
                'acthrs' => 8.25,
                'np' => 6.00,
                'np_start' => '2026-06-26 22:00:00',
                'np_end' => '2026-06-27 06:00:00',
                'is_locked' => 0
            ],
            [
                'day' => 'Friday',
                'date' => '2026-06-26',
                'idshift' => 2,
                'date_in' => '2026-06-26',
                'timein' => '23:30:00',
                'date_out' => '2026-06-27',
                'timeout' => '07:30:00',
                'reghrs' => 8.00,
                'acthrs' => 8.00,
                'np' => 6.00,
                'np_start' => '2026-06-26 22:00:00',
                'np_end' => '2026-06-27 06:00:00',
                'is_locked' => 0
            ]
        ];

        foreach ($mockTimesheets as $index => $tsData) {
            $account = $accounts[$index % $accounts->count()];
            $timesheet = Timesheet::create(array_merge($tsData, [
                'idacct' => $account->id
            ]));

            // Seed NSD override records for some of them
            if ($index === 0) {
                // audited without override
                NsdLog::create([
                    'timesheet_id' => $timesheet->id,
                    'override_hours' => null,
                    'status' => 'audited',
                    'remarks' => null
                ]);
            } elseif ($index === 1) {
                // overridden
                NsdLog::create([
                    'timesheet_id' => $timesheet->id,
                    'override_hours' => 8.00,
                    'status' => 'overridden',
                    'remarks' => 'Biometric gap — manual adjustment approved'
                ]);
            } elseif ($index === 4) {
                // recalculating
                NsdLog::create([
                    'timesheet_id' => $timesheet->id,
                    'override_hours' => null,
                    'status' => 'recalculating',
                    'remarks' => null
                ]);
            }
        }
    }
}
