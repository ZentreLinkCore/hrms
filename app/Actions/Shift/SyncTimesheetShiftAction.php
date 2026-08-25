<?php

namespace App\Actions\Shift;

use App\Actions\Action;
use App\Models\Timesheet;
use Carbon\Carbon;

class SyncTimesheetShiftAction extends Action
{
    public static function execute($idacct, $date, $shiftId)
    {
        return Timesheet::updateOrCreate(
            ['idacct' => $idacct, 'date' => $date],
            [
                'idshift' => $shiftId,
                'day' => Carbon::parse($date)->format('l')
            ]
        );
    }
}
