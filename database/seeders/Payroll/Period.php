<?php

namespace Database\Seeders\Payroll;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Period extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $graceHour = date('Y-m-d H:i:s', strtotime('+24 hours', strtotime('2000-01-01 00:00:00')));

        $years = [2024, 2025, 2026];
        $records = [];

        foreach ($years as $year) {
            $periodCounter = 1;
            for ($month = 1; $month <= 12; $month++) {
                $monthStr = sprintf('%02d', $month);
                $lastDayOfMonth = date('t', strtotime("$year-$monthStr-01"));

                // 1st Half (01 to 15): Paydate is 30th of current month (or Feb month-end)
                $febPaydate1 = ($lastDayOfMonth < 30) ? $lastDayOfMonth : 30;
                $paydate1 = "$year-$monthStr-" . sprintf('%02d', $febPaydate1);
                $monthEnd = "$year-$monthStr-$lastDayOfMonth";

                $records[] = [
                    'period'       => $periodCounter++,
                    'period_start' => "$year-$monthStr-01",
                    'period_end'   => "$year-$monthStr-15",
                    'paydate'      => $paydate1,
                    'month_end'    => $monthEnd,
                    'year_end'     => (string) $year,
                    'hascontri'    => 2,
                    'period_type'  => 1,
                ];

                // 2nd Half (16 to 30/Feb end): Paydate is 15th of next month
                $nextMonthTime = strtotime("+1 month", strtotime("$year-$monthStr-01"));
                $nextYear = date('Y', $nextMonthTime);
                $nextMonthStr = date('m', $nextMonthTime);
                $paydate2 = "$nextYear-$nextMonthStr-15";

                $period2EndDay = ($month == 2) ? $lastDayOfMonth : 30;

                $records[] = [
                    'period'       => $periodCounter++,
                    'period_start' => "$year-$monthStr-16",
                    'period_end'   => "$year-$monthStr-$period2EndDay",
                    'paydate'      => $paydate2,
                    'month_end'    => $monthEnd,
                    'year_end'     => (string) $year,
                    'hascontri'    => 2,
                    'period_type'  => 2,
                ];
            }
        }

        foreach ($records as $item) {
            $isProcessed = $item['paydate'] < '2026-01-30';

            DB::table('payroll_period')->updateOrInsert(
                [
                    'period'   => $item['period'],
                    'year_end' => $item['year_end'],
                ],
                array_merge($item, [
                    'grace_hour'         => $graceHour,
                    'tk_process_idacct'  => $isProcessed ? 1 : null,
                    'tk_process_date'    => $isProcessed ? $now : null,
                    'tk_process_status'  => $isProcessed ? 1 : 0,
                    'pay_process_idacct' => $isProcessed ? 1 : null,
                    'pay_process_date'   => $isProcessed ? $now : null,
                    'pay_process_status' => $isProcessed ? 1 : 0,
                    'status'             => $isProcessed ? 1 : 0,
                ])
            );
        }
    }
}
