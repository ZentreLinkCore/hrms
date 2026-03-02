<?php

namespace App\Domain\Queries\Timesheet;

use App\Domain\Queries\Query;
use App\Models\Timesheet;

class HandleTimesheetQuery extends Query
{
    public static function getTimesheetByDate($idacct, $dates)
    {
        $timesheet = Timesheet::where('idacct', $idacct)
            ->whereIn('date', $dates)
            ->get()
            ->keyBy(function($item) {
                return $item->date->format('Y-m-d');
            });

        return $timesheet;
    }
}