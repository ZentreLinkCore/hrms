<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\NsdPolicy;
use Illuminate\Support\Facades\DB;

class SaveNsdPolicyHandler extends Handler
{
    public static function execute($params = [])
    {
        $nightStart = $params['nightStart'] ?? '22:00';
        $nightEnd = $params['nightEnd'] ?? '06:00';
        $standardRate = $params['standardRate'] ?? 10.00;
        $restDaySpecialRate = $params['restDaySpecialRate'] ?? 13.00;
        $regularHolidayRate = $params['regularHolidayRate'] ?? 20.00;

        return DB::transaction(function () use ($nightStart, $nightEnd, $standardRate, $restDaySpecialRate, $regularHolidayRate) {
            $policy = NsdPolicy::first();
            if (!$policy) {
                $policy = new NsdPolicy();
            }

            $policy->night_start = $nightStart;
            $policy->night_end = $nightEnd;
            $policy->standard_rate = $standardRate;
            $policy->rest_day_special_rate = $restDaySpecialRate;
            $policy->regular_holiday_rate = $regularHolidayRate;
            $policy->save();

            return [
                'success' => true,
                'data' => [
                    'nightStart' => $policy->night_start,
                    'nightEnd' => $policy->night_end,
                    'standardRate' => (float)$policy->standard_rate,
                    'restDaySpecialRate' => (float)$policy->rest_day_special_rate,
                    'regularHolidayRate' => (float)$policy->regular_holiday_rate,
                    'updatedAt' => $policy->updated_at ? $policy->updated_at->toIso8601String() : now()->toIso8601String(),
                ]
            ];
        });
    }
}
