<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PhilhealthContributionTable;
use Exception;

class DeletePhilhealthScheduleHandler extends Handler
{
    public static function execute(int $id): bool
    {
        $schedule = PhilhealthContributionTable::find($id);
        if (!$schedule) {
            throw new Exception("PhilHealth contribution schedule not found.");
        }

        return (bool) $schedule->delete();
    }
}
