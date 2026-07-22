<?php

namespace App\Actions\Payroll;

use App\Actions\Action;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Computes the mid-cutoff salary-raise split: how much of the cutoff pays the OLD
 * rate (basic) and the raise INCREMENT owed for the on/after-effective portion.
 *
 * Single source of truth shared by:
 *   - ProcessPayrollHandler   (merged mode → increment injected into the regular run's retro)
 *   - GetRetroActiveRosterQuery (separate mode → increment shown in the Retro Active tab)
 * so both paths agree to the centavo.
 *
 * @param array $params {
 *     employee_id:int, period_id:int, old_salary:float, new_salary:float,
 *     effective_date:string, period_start:string, period_end:string,
 *     days_month?:float|null, is_attendance?:bool
 * }
 * @return array{basicpay_mode:string, basic_at_old_rate:float, retro_increment:float,
 *               days_before:float, days_after:float, total_days:float,
 *               old_daily_rate:float, new_daily_rate:float}
 */
class ComputeMidPeriodRaiseAction extends Action
{
    public static function execute($params = [])
    {
        $employeeId   = $params['employee_id'];
        $periodId     = $params['period_id'];
        $oldSalary    = (float) $params['old_salary'];
        $newSalary    = (float) $params['new_salary'];
        $effDate      = $params['effective_date'];
        $periodStart  = $params['period_start'];
        $periodEnd    = $params['period_end'];
        $daysMonth    = $params['days_month'] ?? null;
        $isAttendance = (bool) ($params['is_attendance'] ?? false);

        $oldRates = ComputeDailyRateAction::execute($oldSalary, $daysMonth);
        $newRates = ComputeDailyRateAction::execute($newSalary, $daysMonth);

        if ($isAttendance) {
            // Attendance-based: split ACTUAL worked hours at the effectivity date.
            $workedHrsBefore = (float) DB::table('timesheet')
                ->where('idacct', $employeeId)
                ->where('idpayperiod', $periodId)
                ->whereDate('date', '<', $effDate)
                ->sum('acthrs');

            $workedHrsAfter = (float) DB::table('timesheet')
                ->where('idacct', $employeeId)
                ->where('idpayperiod', $periodId)
                ->whereDate('date', '>=', $effDate)
                ->sum('acthrs');

            $basicAtOld = round(($workedHrsBefore + $workedHrsAfter) * $oldRates['hourly'], 2);
            $increment  = round($workedHrsAfter * ($newRates['hourly'] - $oldRates['hourly']), 2);

            return [
                'basicpay_mode'     => 'attendance',
                'basic_at_old_rate' => $basicAtOld,
                'retro_increment'   => $increment,
                'days_before'       => round($workedHrsBefore / 8, 2),
                'days_after'        => round($workedHrsAfter / 8, 2),
                'total_days'        => round(($workedHrsBefore + $workedHrsAfter) / 8, 2),
                'old_daily_rate'    => $oldRates['daily'],
                'new_daily_rate'    => $newRates['daily'],
            ];
        }

        // Fixed monthly: split the semi-monthly guarantee by the day fraction
        // before vs on/after the effectivity date.
        $eff        = Carbon::parse($effDate);
        $pStart     = Carbon::parse($periodStart);
        $pEnd       = Carbon::parse($periodEnd);
        $daysBefore = $pStart->diffInDays($eff);      // periodStart .. eff-1
        $daysAfter  = $eff->diffInDays($pEnd) + 1;    // eff .. periodEnd inclusive
        $totalDays  = max($daysBefore + $daysAfter, 1);

        $oldSemi = round($oldSalary / 2, 2);
        $newSemi = round($newSalary / 2, 2);

        $basicAtOld = $oldSemi;
        $increment  = round(($newSemi - $oldSemi) * ($daysAfter / $totalDays), 2);

        return [
            'basicpay_mode'     => 'fixed',
            'basic_at_old_rate' => $basicAtOld,
            'retro_increment'   => $increment,
            'days_before'       => $daysBefore,
            'days_after'        => $daysAfter,
            'total_days'        => $totalDays,
            'old_daily_rate'    => $oldRates['daily'],
            'new_daily_rate'    => $newRates['daily'],
        ];
    }
}
