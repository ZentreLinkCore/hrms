<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\ShiftPolicy;

class GetShiftPolicyQuery extends Query
{
    public static function execute($params = [])
    {
        $policy = ShiftPolicy::first();
        if (!$policy) {
            $policy = ShiftPolicy::create([
                'default_rest_day_shift_id' => 'SH-001',
                'grace_period_minutes' => 10,
                'min_break_duration' => 30,
                'auto_flag_night_shifts' => false
            ]);
        }

        return [
            'success' => true,
            'data' => [
                'defaultRestDayShiftId' => $policy->default_rest_day_shift_id,
                'gracePeriodMinutes' => (int)$policy->grace_period_minutes,
                'minBreakDuration' => (int)$policy->min_break_duration,
                'autoFlagNightShifts' => (bool)$policy->auto_flag_night_shifts,
            ]
        ];
    }
}
