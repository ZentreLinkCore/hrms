<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\Shift;
use Illuminate\Support\Facades\DB;

class DuplicateShiftHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'];
        $cleanId = (int)str_replace('SH-', '', $id);

        return DB::transaction(function () use ($cleanId) {
            $shift = Shift::findOrFail($cleanId);

            $duplicate = new Shift();
            $duplicate->type = $shift->type . ' Copy';
            $duplicate->code = $shift->code ? $shift->code . '-COPY' : 'COPY';
            $duplicate->stime = $shift->stime;
            $duplicate->ftime = $shift->ftime;
            $duplicate->break = $shift->break;
            $duplicate->breakin = $shift->breakin;
            $duplicate->breakout = $shift->breakout;
            $duplicate->break_minutes = $shift->break_minutes;
            $duplicate->schedtype = $shift->schedtype;
            $duplicate->color = $shift->color;
            $duplicate->reghrs = $shift->reghrs;
            $duplicate->is_night_shift = $shift->is_night_shift;
            $duplicate->status = 1; // Default to active
            $duplicate->save();

            return [
                'success' => true,
                'data' => [
                    'id' => 'SH-' . str_pad($duplicate->id, 3, '0', STR_PAD_LEFT),
                    'db_id' => $duplicate->id,
                    'code' => $duplicate->code,
                    'name' => $duplicate->type,
                    'startTime' => $duplicate->stime ? substr($duplicate->stime, 0, 5) : '00:00',
                    'endTime' => $duplicate->ftime ? substr($duplicate->ftime, 0, 5) : '00:00',
                    'regularHours' => (float)$duplicate->reghrs,
                    'breakStart' => $duplicate->breakin ? substr($duplicate->breakin, 0, 5) : '00:00',
                    'breakEnd' => $duplicate->breakout ? substr($duplicate->breakout, 0, 5) : '00:00',
                    'breakMinutes' => (int)$duplicate->break_minutes,
                    'color' => $duplicate->color,
                    'isNightShift' => (bool)$duplicate->is_night_shift,
                    'status' => $duplicate->status === 1 ? 'active' : 'inactive',
                    'assignedEmployees' => 0,
                    'updatedAt' => $duplicate->updated_at ? $duplicate->updated_at->toIso8601String() : now()->toIso8601String(),
                ]
            ];
        });
    }
}
