<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\Shift;
use Illuminate\Support\Facades\DB;

class SaveShiftHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'] ?? null;
        $code = $params['code'];
        $name = $params['name'];
        $startTime = $params['startTime'] ?? '00:00';
        $endTime = $params['endTime'] ?? '00:00';
        $regularHours = $params['regularHours'] ?? 8.0;
        $breakStart = $params['breakStart'] ?? null;
        $breakEnd = $params['breakEnd'] ?? null;
        $breakMinutes = $params['breakMinutes'] ?? 0;
        $color = $params['color'] ?? 'emerald';
        $isNightShift = $params['isNightShift'] ?? false;
        $status = $params['status'] ?? 'active';

        $statusVal = strtolower($status) === 'active' ? 1 : 0;
        $schedtype = strtoupper($code) === 'REST' ? 'Rest Day' : 'Regular Schedule';

        return DB::transaction(function () use ($id, $code, $name, $startTime, $endTime, $regularHours, $breakStart, $breakEnd, $breakMinutes, $color, $isNightShift, $statusVal, $schedtype) {
            if ($id) {
                $cleanId = (int)str_replace('SH-', '', $id);
                $shift = Shift::findOrFail($cleanId);
            } else {
                $shift = new Shift();
            }

            $shift->type = $name;
            $shift->code = $code;
            $shift->stime = $startTime;
            $shift->ftime = $endTime;
            $shift->break = $breakMinutes > 0 ? 1 : 0;
            $shift->breakin = $breakStart;
            $shift->breakout = $breakEnd;
            $shift->break_minutes = $breakMinutes;
            $shift->schedtype = $schedtype;
            $shift->color = $color;
            $shift->reghrs = $regularHours;
            $shift->is_night_shift = $isNightShift;
            $shift->status = $statusVal;
            $shift->save();

            return [
                'success' => true,
                'data' => [
                    'id' => 'SH-' . str_pad($shift->id, 3, '0', STR_PAD_LEFT),
                    'db_id' => $shift->id,
                    'code' => $shift->code,
                    'name' => $shift->type,
                    'startTime' => substr($shift->stime, 0, 5),
                    'endTime' => substr($shift->ftime, 0, 5),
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
