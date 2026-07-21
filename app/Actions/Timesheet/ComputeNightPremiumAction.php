<?php

namespace App\Actions\Timesheet;

use App\Actions\Action;
use Carbon\Carbon;

/**
 * Computes night-differential (night premium) hours for a worked span.
 *
 * Night premium applies to the overlap between the night window (10:00 PM –
 * 6:00 AM, passed in as $npstime/$npftime) and the intersection of the
 * scheduled shift [$stime, $ftime] with the actual worked time
 * [$timein, $timeout]. Returns '-' when there is no positive overlap.
 *
 * Single source of truth for the night-premium window rule, previously a
 * private helper inside HandleTimesheet.
 */
class ComputeNightPremiumAction extends Action
{
    /**
     * @return array{hhmm: string, hrs: string}|string  '-' when no night-window overlap.
     */
    public static function execute(
        Carbon $stime,
        Carbon $ftime,
        Carbon $timein,
        Carbon $timeout,
        Carbon $npstime,
        Carbon $npftime
    ) {
        // Latest start among night-window start, shift start and actual time-in.
        $start = $npstime;
        if ($stime->gt($start))  $start = $stime;
        if ($timein->gt($start)) $start = $timein;

        // Earliest end among night-window end, shift end and actual time-out.
        $end = $npftime;
        if ($ftime->lt($end))   $end = $ftime;
        if ($timeout->lt($end)) $end = $timeout;

        // Only compute when there is a positive overlap.
        if ($start->lt($end)) {
            return ComputeHoursDurationAction::execute($start, $end);
        }

        return '-';
    }
}
