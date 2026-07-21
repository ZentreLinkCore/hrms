<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use App\Models\Timesheet;
use Carbon\Carbon;

class HandleTimesheetQuery extends Query
{
    public static function getTimesheetByDate($idacct, $dates)
    {
        $timesheet = Timesheet::where('idacct', $idacct)
            ->whereIn('date', $dates)
            ->get()
            ->keyBy(function($item) {
                if ($item->date instanceof Carbon) return $item->date->format('Y-m-d');
                return (string) $item->date;
            });

        return $timesheet;
    }
}