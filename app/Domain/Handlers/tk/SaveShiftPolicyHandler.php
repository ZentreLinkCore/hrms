<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\ShiftPolicy;
use Illuminate\Support\Facades\DB;

class SaveShiftPolicyHandler extends Handler
{
    public static function execute($params = [])
    {
        $defaultRestDayShiftId = $params['defaultRestDayShiftId'] ?? null;
        $gracePeriodMinutes = $params['gracePeriodMinutes'] ?? 10;
        $minBreakDuration = $params['minBreakDuration'] ?? 30;
        $autoFlagNightShifts = $params['autoFlagNightShifts'] ?? false;

        return DB::transaction(function () use ($defaultRestDayShiftId, $gracePeriodMinutes, $minBreakDuration, $autoFlagNightShifts) {
            $policy = ShiftPolicy::first();
            if (!$policy) {
                $policy = new ShiftPolicy();
            }

            $policy->default_rest_day_shift_id = $defaultRestDayShiftId;
            $policy->grace_period_minutes = $gracePeriodMinutes;
            $policy->min_break_duration = $minBreakDuration;
            $policy->auto_flag_night_shifts = $autoFlagNightShifts;
            $policy->save();

            return [
                'success' => true,
                'data' => [
                    'defaultRestDayShiftId' => $policy->default_rest_day_shift_id,
                    'gracePeriodMinutes' => (int)$policy->grace_period_minutes,
                    'minBreakDuration' => (int)$policy->min_break_duration,
                    'autoFlagNightShifts' => (bool)$policy->auto_flag_night_shifts,
                ]
            ];
        });
    }
}
