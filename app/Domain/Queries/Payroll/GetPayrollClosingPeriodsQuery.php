<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Models\PayPeriod;

class GetPayrollClosingPeriodsQuery extends Query
{
    public static function execute($params = [])
    {
        $year = $params['year'] ?? null;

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

        $periodsQuery = PayPeriod::select(
                'id',
                'period',
                'period_start',
                'period_end',
                'paydate',
                'tk_process_status',
                'pay_process_status',
                'status'
            );

        // Reports (payroll summary / register) have no year picker, so they request
        // every processed period across all years via all_years=1. The closing page
        // keeps its year-scoped behavior.
        $allYears = !empty($params['all_years']) && $params['all_years'] !== 'false';
        $onlyProcessed = !empty($params['only_processed']) && $params['only_processed'] !== 'false';

        if ($onlyProcessed || $allYears) {
            $periodsQuery->where(function($query) {
                $query->where('pay_process_status', 1)
                      ->orWhereIn('id', function($q) {
                          $q->select('idpayperiod')
                            ->from('payroll_run')
                            ->where('cycle', 'regular');
                      });
            });
        }

        $periodsQuery->orderBy('id', 'desc');

        if ($year && !$allYears) {
            $periodsQuery->where('year_end', $year);
        }

        $periods = $periodsQuery->get();

        return [
            'periods' => $periods,
            'years' => $years,
            'selected_year' => $year
        ];
    }
}
