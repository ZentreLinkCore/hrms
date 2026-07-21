<?php

namespace App\Actions\Payroll;

use App\Actions\Action;

/**
 * Resolves an employee's daily and hourly rate from monthly salary.
 *
 * Single source of truth for the rate factor and the daily/hourly formula,
 * previously duplicated across ProcessPayrollHandler, ProcessFinalPayHandler
 * and ProcessThirteenthMonthPayHandler.
 *
 *   daily  = salary / daysPerMonth   (rounded to 4dp)
 *   hourly = daily / hoursPerDay     (rounded to 4dp)
 */
class ComputeDailyRateAction extends Action
{
    /** 313 working-day factor ÷ 12 months — the standard monthly divisor. */
    public const DEFAULT_DAYS_PER_MONTH = 26.0833;

    /** Standard working hours per day. */
    public const HOURS_PER_DAY = 8;

    /**
     * @param  float             $salary     Monthly basic salary.
     * @param  float|string|null $daysMonth  Employee's configured days/month; falls back to the standard factor when empty or non-positive.
     * @return array{daily: float, hourly: float}
     */
    public static function execute(float $salary, $daysMonth = null): array
    {
        $days = ($daysMonth !== null && (float) $daysMonth > 0)
            ? (float) $daysMonth
            : self::DEFAULT_DAYS_PER_MONTH;

        $daily = $salary > 0 ? round($salary / $days, 4) : 0.00;

        return [
            'daily'  => $daily,
            'hourly' => self::hourlyFromDaily($daily),
        ];
    }

    /**
     * Derive the hourly rate from an already-resolved daily rate.
     * Used when the daily rate comes from an override (e.g. audit_daily_rate).
     */
    public static function hourlyFromDaily(float $dailyRate): float
    {
        return round($dailyRate / self::HOURS_PER_DAY, 4);
    }
}
