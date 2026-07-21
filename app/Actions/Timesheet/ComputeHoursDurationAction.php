<?php

namespace App\Actions\Timesheet;

use App\Actions\Action;
use Carbon\Carbon;

/**
 * Computes the duration between two moments as a timesheet cell.
 * Returns '-' for a zero or negative span (matching the timesheet display
 * convention), otherwise an ['hhmm' => 'HH:MM', 'hrs' => '0.00'] pair.
 *
 * Single source of truth for timesheet duration formatting, reused by
 * HandleTimesheet and ComputeNightPremiumAction.
 */
class ComputeHoursDurationAction extends Action
{
    /**
     * @return array{hhmm: string, hrs: string}|string  '-' when span is not positive.
     */
    public static function execute(Carbon $from, Carbon $to)
    {
        $totalMinutes = $from->diffInMinutes($to);
        if ($totalMinutes <= 0) {
            return '-';
        }

        return [
            'hhmm' => sprintf('%02d:%02d', floor($totalMinutes / 60), $totalMinutes % 60),
            'hrs'  => number_format($totalMinutes / 60, 2),
        ];
    }
}
