<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\Holiday;

class GetHolidayStatisticsQuery extends Query
{
    public static function execute($params = [])
    {
        $year = isset($params['year']) ? (int)$params['year'] : (int)date('Y');

        $query = Holiday::whereYear('date', $year);
        $holidays = $query->get();

        $total = $holidays->count();
        $regular = $holidays->where('idtype', 1)->count();
        $special = $holidays->whereIn('idtype', [2, 3])->count();

        // Count remaining holidays relative to current date (or 2026-07-01 for 2026 alignment)
        $targetDate = date('Y-m-d');
        if ($year === 2026) {
            $targetDate = '2026-07-01';
        }

        $remaining = $holidays->filter(function ($h) use ($targetDate) {
            return $h->date && $h->date->format('Y-m-d') >= $targetDate;
        })->count();

        return [
            'total' => $total,
            'regular' => $regular,
            'special' => $special,
            'remaining' => $remaining,
        ];
    }
}
