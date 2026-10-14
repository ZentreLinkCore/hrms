<?php

namespace App\Queries\Timesheet;

use App\Models\Timesheet;
use App\Queries\Query;
use Carbon\Carbon;

/**
 * The employee's latest attendance punch at or before a moment, read from the timesheet's
 * in/out columns (date_in + timein, date_out + timeout and the second pair).
 *
 * A punch is stored as a date column and a time column, in the app timezone, with no
 * timezone of its own - so it is read back in the timezone of the reference moment.
 */
class GetLastPunchQuery extends Query
{
    /**
     * @param array $params [
     *   'account_id' => int,
     *   'at'         => Carbon  the moment to look back from (punches after it are ignored),
     * ]
     * @return Carbon|null null when the employee has no punch at or before `at` in the last day
     */
    public static function execute($params = [])
    {
        $accountId = (int) ($params['account_id'] ?? 0);
        $at = $params['at'] ?? null;

        if ($accountId <= 0 || !$at instanceof Carbon) {
            return null;
        }

        // A punch within a minute of `at` is dated the same day or the day before.
        $since = $at->copy()->subDay()->toDateString();

        $rows = Timesheet::where('idacct', $accountId)
            ->where(function ($q) use ($since) {
                $q->where('date_in', '>=', $since)
                  ->orWhere('date_out', '>=', $since)
                  ->orWhere('date_in2', '>=', $since)
                  ->orWhere('date_out2', '>=', $since);
            })
            ->get(['date_in', 'timein', 'date_out', 'timeout', 'date_in2', 'timein2', 'date_out2', 'timeout2']);

        $last = null;
        foreach ($rows as $row) {
            foreach ([['date_in', 'timein'], ['date_out', 'timeout'], ['date_in2', 'timein2'], ['date_out2', 'timeout2']] as [$dateColumn, $timeColumn]) {
                if (!$row->{$dateColumn} || !$row->{$timeColumn}) {
                    continue;
                }

                $punch = Carbon::parse($row->{$dateColumn}->toDateString() . ' ' . $row->{$timeColumn}, $at->getTimezone());

                if ($punch->lte($at) && (!$last || $punch->gt($last))) {
                    $last = $punch;
                }
            }
        }

        return $last;
    }
}
