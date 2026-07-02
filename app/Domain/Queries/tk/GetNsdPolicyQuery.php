<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\NsdPolicy;

class GetNsdPolicyQuery extends Query
{
    public static function execute($params = [])
    {
        $policy = NsdPolicy::first();
        if (!$policy) {
            $policy = NsdPolicy::create([
                'night_start' => '22:00',
                'night_end' => '06:00',
                'standard_rate' => 10.00,
                'rest_day_special_rate' => 13.00,
                'regular_holiday_rate' => 20.00,
            ]);
        }

        return [
            'nightStart' => $policy->night_start,
            'nightEnd' => $policy->night_end,
            'standardRate' => (float)$policy->standard_rate,
            'restDaySpecialRate' => (float)$policy->rest_day_special_rate,
            'regularHolidayRate' => (float)$policy->regular_holiday_rate,
            'updatedAt' => $policy->updated_at ? $policy->updated_at->toIso8601String() : now()->toIso8601String(),
        ];
    }
}
