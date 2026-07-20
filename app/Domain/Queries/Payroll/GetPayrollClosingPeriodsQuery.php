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
        $onlyFinalized = !empty($params['only_finalized']) && $params['only_finalized'] !== 'false';
        $forClosing = !empty($params['for_closing']) && $params['for_closing'] !== 'false';
        $forProcessing = !empty($params['for_processing']) && $params['for_processing'] !== 'false';
        $cycle = $params['cycle'] ?? 'regular';

        $explicitYear = !empty($params['year']);

        if ($cycle === '13th') {
            // Fetch distinct years for the filter dropdown using the year column in the ThirteenthMonthPeriod table
            $years = \App\Models\ThirteenthMonthPeriod::select('year')
                ->distinct()
                ->orderBy('year', 'desc')
                ->pluck('year')
                ->map(fn($y) => (string) $y)
                ->all();

            // Find the earliest open period across all years if we are in closing mode and year isn't explicitly requested
            if ($forClosing && !$explicitYear) {
                $firstOpen = \App\Models\ThirteenthMonthPeriod::where('pay_process_status_13th', 0)
                    ->orderBy('year', 'asc')
                    ->first();
                if ($firstOpen) {
                    $year = (string) $firstOpen->year;
                }
            }

            if (!$year) {
                $currentYearStr = date('Y');
                if (in_array($currentYearStr, $years)) {
                    $year = $currentYearStr;
                } elseif (!empty($years)) {
                    $year = $years[0];
                }
            }

            $periodsQuery = \App\Models\ThirteenthMonthPeriod::select(
                'id',
                \Illuminate\Support\Facades\DB::raw('CONCAT("13th Month Pay ", year) as period'),
                'period_start',
                'period_end',
                'paydate_13th as paydate',
                \Illuminate\Support\Facades\DB::raw('1 as tk_process_status'),
                'pay_process_status_13th as pay_process_status',
                'status'
            );

            if ($forClosing) {
                $hasOpen = (clone $periodsQuery)->where('pay_process_status_13th', 0)->exists();
                if ($hasOpen) {
                    $periodsQuery->where('pay_process_status_13th', 0);
                }
            }

            // 13th-month periods are annual (one per year), so the history listing shows ALL years.
            // Only scope to a single year when closing (needs the active cutoff) or when the user
            // explicitly picks a year from the dropdown.
            if (($forClosing || $explicitYear) && $year) {
                $periodsQuery->where('year', $year);
            }

            $periods = $periodsQuery->orderBy('year', 'desc')->get();

            return [
                'year'    => $year,
                'years'   => array_values(array_unique(array_merge($years, [$year]))),
                'periods' => $periods,
            ];
        }

        if ($cycle === 'year_end') {
            $years = \App\Models\YearEndPeriod::select('year')
                ->distinct()
                ->orderBy('year', 'desc')
                ->pluck('year')
                ->map(fn($y) => (string) $y)
                ->all();

            if ($forClosing && !$explicitYear) {
                $firstOpen = \App\Models\YearEndPeriod::where('pay_process_status_yearend', 0)
                    ->orderBy('year', 'asc')
                    ->first();
                if ($firstOpen) {
                    $year = (string) $firstOpen->year;
                }
            }

            if (!$year) {
                $currentYearStr = date('Y');
                if (in_array($currentYearStr, $years)) {
                    $year = $currentYearStr;
                } elseif (!empty($years)) {
                    $year = $years[0];
                }
            }

            $periodsQuery = \App\Models\YearEndPeriod::select(
                'id',
                \Illuminate\Support\Facades\DB::raw('CONCAT("Year-End Tax Annualization ", year) as period'),
                'period_start',
                'period_end',
                'paydate_yearend as paydate',
                \Illuminate\Support\Facades\DB::raw('1 as tk_process_status'),
                'pay_process_status_yearend as pay_process_status',
                'status'
            );

            if ($forClosing) {
                $hasOpen = (clone $periodsQuery)->where('pay_process_status_yearend', 0)->exists();
                if ($hasOpen) {
                    $periodsQuery->where('pay_process_status_yearend', 0);
                }
            } elseif ($forProcessing) {
                $periodsQuery->where('pay_process_status_yearend', 0);
            }

            if ($year) {
                $periodsQuery->where('year', $year);
            }

            $periods = $periodsQuery->orderBy('year', 'desc')->get();

            return [
                'year'    => $year,
                'years'   => array_values(array_unique(array_merge($years, [$year]))),
                'periods' => $periods,
            ];
        }

        // Find the earliest TK-closed, pay-open regular period across all years if we are in closing mode
        // Payroll closing is only meaningful after TK has been finalised, so require tk_process_status = 1.
        if ($forClosing && !$explicitYear) {
            $firstOpen = PayPeriod::where('pay_process_status', 0)
                ->where('tk_process_status', 1)
                ->orderBy('id', 'asc')
                ->first();
            if ($firstOpen) {
                $year = (string) $firstOpen->year_end;
            }
        }

        if ($cycle === 'final') {
            // Final payslip: list only periods that already have a PROCESSED final-pay run
            // (period-independent — not gated by the regular period lock).
            $periodsQuery->whereIn('id', function ($sub) {
                $sub->select('idpayperiod')
                    ->from('payroll_run')
                    ->where('cycle', 'final')
                    ->whereNotNull('processed_at');
            });
        } elseif ($onlyFinalized) {
            $periodsQuery->where('tk_process_status', 1)
                ->where(function($query) {
                    $query->where('pay_process_status', 1)
                          ->orWhere(function($q) {
                              $q->where('pay_process_status', 0)
                                ->whereIn('id', function($sub) {
                                    $sub->select('idpayperiod')
                                        ->from('payroll_run')
                                        ->where('cycle', 'regular');
                                });
                          });
                });
        } elseif ($forClosing) {
            // Only surface periods where TK has been closed (tk_process_status=1) and payroll is still open.
            $hasOpen = (clone $periodsQuery)->where('pay_process_status', 0)->where('tk_process_status', 1)->exists();
            if ($hasOpen) {
                $periodsQuery->where('pay_process_status', 0)->where('tk_process_status', 1);
            }
        } elseif ($forProcessing) {
            $periodsQuery->where('tk_process_status', 1)
                ->where('pay_process_status', 0);
        } elseif ($onlyProcessed || $allYears) {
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
