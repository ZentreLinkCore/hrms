<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\Shift;
use Illuminate\Support\Facades\DB;

class ToggleShiftStatusHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'];
        $cleanId = (int)str_replace('SH-', '', $id);

        return DB::transaction(function () use ($cleanId) {
            $shift = Shift::findOrFail($cleanId);
            $shift->status = $shift->status === 1 ? 0 : 1;
            $shift->save();

            return [
                'success' => true,
                'data' => [
                    'id' => 'SH-' . str_pad($shift->id, 3, '0', STR_PAD_LEFT),
                    'db_id' => $shift->id,
                    'code' => $shift->code,
                    'name' => $shift->type,
                    'startTime' => $shift->stime ? substr($shift->stime, 0, 5) : '00:00',
                    'endTime' => $shift->ftime ? substr($shift->ftime, 0, 5) : '00:00',
                    'regularHours' => (float)$shift->reghrs,
                    'breakStart' => $shift->breakin ? substr($shift->breakin, 0, 5) : '00:00',
                    'breakEnd' => $shift->breakout ? substr($shift->breakout, 0, 5) : '00:00',
                    'breakMinutes' => (int)$shift->break_minutes,
                    'color' => $shift->color,
                    'isNightShift' => (bool)$shift->is_night_shift,
                    'status' => $shift->status === 1 ? 'active' : 'inactive',
                    'assignedEmployees' => 0,
                    'updatedAt' => $shift->updated_at ? $shift->updated_at->toIso8601String() : now()->toIso8601String(),
                ]
            ];
        });
    }
}
