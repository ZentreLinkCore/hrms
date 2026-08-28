<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use App\Models\PayPeriod;
use App\Queries\PayPeriod\HandlePayPeriodQuery;

class GetTimesheetClosingPeriodsQuery extends Query
{
    private const COLUMNS = [
        'id', 'period', 'period_start', 'period_end', 'paydate',
        'tk_process_status', 'pay_process_status', 'status',
    ];

    public static function execute($params = [])
    {
        $year = $params['year'] ?? null;
        $currentOnly = !empty($params['current_only']);

        // Fetch distinct years for the filter dropdown using the year_end column
        $years = PayPeriod::select('year_end')
            ->distinct()
            ->orderBy('year_end', 'desc')
            ->pluck('year_end')
            ->map(fn($y) => (string) $y)
            ->all();

        // If no year specified, default to the latest year or current year
        if (!$year) {
            $currentYearStr = date('Y');
            if (in_array($currentYearStr, $years)) {
                $year = $currentYearStr;
            } elseif (!empty($years)) {
                $year = $years[0];
            }
        }

        $periods = $currentOnly
            ? HandlePayPeriodQuery::rawTimesheetPeriods($year)
            : self::allPeriodsForYear($year);

        $currentPayPeriod = HandlePayPeriodQuery::current_payperiod();

        return [
            'periods' => $periods,
            'years' => $years,
            'selected_year' => $year,
            'current_period' => $currentPayPeriod,
            'current_period_id' => $currentPayPeriod ? (int) $currentPayPeriod->id : null,
        ];
    }

    private static function allPeriodsForYear($year)
    {
        $periodsQuery = PayPeriod::select(self::COLUMNS)->orderBy('id', 'desc');

        if ($year) {
            $periodsQuery->where('year_end', $year);
        }

        return $periodsQuery->get();
    }
}
