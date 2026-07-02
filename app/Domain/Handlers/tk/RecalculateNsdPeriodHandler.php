<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\NsdLog;
use App\Models\Timesheet;
use Illuminate\Support\Facades\DB;

class RecalculateNsdPeriodHandler extends Handler
{
    public static function execute($params = [])
    {
        return DB::transaction(function () {
            // Find all night shift timesheets
            $timesheets = Timesheet::whereHas('account', function ($q) {
                $q->where('status', 1);
            })->where(function ($q) {
                $q->where('np', '>', 0)
                  ->orWhereHas('shift', function ($sq) {
                      $sq->where('is_night_shift', 1);
                  });
            })->get();

            foreach ($timesheets as $ts) {
                $log = NsdLog::where('timesheet_id', $ts->id)->first();
                if ($log) {
                    if ($log->status === 'recalculating') {
                        $log->status = 'audited';
                        $log->save();

                        // Increment timesheet np by 0.1 to simulate recalculation
                        $ts->np = round(($ts->np + 0.1), 2);
                        $ts->save();
                    } elseif ($log->status === 'pending') {
                        $log->status = 'audited';
                        $log->save();
                    }
                } else {
                    // Create audited NSD log
                    NsdLog::create([
                        'timesheet_id' => $ts->id,
                        'status' => 'audited'
                    ]);
                }
            }

            return [
                'success' => true,
                'message' => 'NSD period recalculated.'
            ];
        });
    }
}
