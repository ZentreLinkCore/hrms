<?php

namespace App\Actions\Payroll;

use App\Actions\Action;
use App\Models\BirTaxTable;

/**
 * Computes BIR withholding tax on a per-period basis using the active
 * BIR Periodic Tax Table (TRAIN Law RR 2-2023). Single source of truth.
 */
class ComputeWithholdingTaxAction extends Action
{
    /**
     * Maps paygroup.period human-readable strings → BIR frequency codes used in bir_periodic_tax_table.
     * This is the single canonical mapper — always update here, never in individual handlers.
     */
    public static function resolveFrequency(?string $paygroupPeriod): string
    {
        return match (strtolower(trim((string) $paygroupPeriod))) {
            'daily'                      => 'DAILY',
            'weekly'                     => 'WEEKLY',
            'bi-weekly', 'biweekly',
            'bi_weekly'                  => 'BI_WEEKLY',
            'monthly'                    => 'MONTHLY',
            'annual', 'yearly'            => 'ANNUAL',
            'semi-monthly', 'semi_monthly',
            'semimonthly'               => 'SEMI_MONTHLY',
            default                      => 'SEMI_MONTHLY',
        };
    }

    /**
     * Compute withholding tax amount.
     *
     * @param  float       $taxableIncome   Gross pay net of SSS/PhilHealth/Pag-IBIG for the period.
     * @param  bool        $isTableBased    Whether the employee's tax scheme is 'Table-Based'.
     * @param  string      $frequency       BIR frequency code (SEMI_MONTHLY, MONTHLY, WEEKLY, etc.).
     * @param  string|null $asOfDate        Effective date for bracket lookup (defaults to today).
     */
    public static function execute(
        float $taxableIncome,
        bool $isTableBased = true,
        string $frequency = 'SEMI_MONTHLY',
        ?string $asOfDate = null
    ): float {
        if (!$isTableBased || $taxableIncome <= 0) {
            return 0.00;
        }

        $lookup = static::lookup($frequency, $taxableIncome, $asOfDate);
        return $lookup['total_withholding_tax'];
    }

    /**
     * Detailed tax lookup result for verification sandbox & audit logging.
     */
    public static function lookup(
        string $frequency,
        float $taxableCompensation,
        ?string $asOfDate = null
    ): array {
        $frequencyUpper = strtoupper($frequency);
        $comp = max(0.00, round($taxableCompensation, 2));

        if ($comp <= 0) {
            return [
                'taxable_compensation' => 0.00,
                'payroll_frequency' => $frequencyUpper,
                'matched_bracket' => null,
                'excess_amount' => 0.00,
                'percentage_tax' => 0.00,
                'fixed_tax' => 0.00,
                'total_withholding_tax' => 0.00,
            ];
        }

        $asOf = $asOfDate ?? now()->toDateString();

        $matched = BirTaxTable::query()
            ->where('payroll_frequency', $frequencyUpper)
            ->where('is_active', true)
            ->where('effective_date', '<=', $asOf)
            ->where('taxable_compensation_from', '<=', $comp)
            ->where(function ($query) use ($comp) {
                $query->whereNull('taxable_compensation_to')
                      ->orWhere('taxable_compensation_to', '>=', $comp);
            })
            ->orderBy('effective_date', 'desc')
            ->orderBy('taxable_compensation_from', 'desc')
            ->first();

        if (!$matched) {
            // Fallback for Semi-Monthly if table not migrated yet
            if ($frequencyUpper === 'SEMI_MONTHLY') {
                if ($comp > 333333) {
                    $fixed = 91770.70;
                    $rate = 35.0;
                    $excessOver = 333333.0;
                } elseif ($comp > 83333) {
                    $fixed = 16770.70;
                    $rate = 30.0;
                    $excessOver = 83333.0;
                } elseif ($comp > 33333) {
                    $fixed = 4270.70;
                    $rate = 25.0;
                    $excessOver = 33333.0;
                } elseif ($comp > 16667) {
                    $fixed = 937.50;
                    $rate = 20.0;
                    $excessOver = 16667.0;
                } elseif ($comp > 10417) {
                    $fixed = 0.0;
                    $rate = 15.0;
                    $excessOver = 10417.0;
                } else {
                    $fixed = 0.0;
                    $rate = 0.0;
                    $excessOver = 0.0;
                }

                $excess = max(0.0, $comp - $excessOver);
                $variable = round($excess * ($rate / 100), 2);
                $total = round($fixed + $variable, 2);

                return [
                    'taxable_compensation' => $comp,
                    'payroll_frequency' => $frequencyUpper,
                    'matched_bracket' => null,
                    'excess_amount' => $excess,
                    'percentage_tax' => $variable,
                    'fixed_tax' => $fixed,
                    'total_withholding_tax' => $total,
                ];
            }

            // Fallback for Annual (Year-End / BIR 2316 / TRAIN Law)
            if ($frequencyUpper === 'ANNUAL') {
                if ($comp > 8000000) {
                    $fixed = 2202500.00;
                    $rate = 35.0;
                    $excessOver = 8000000.00;
                } elseif ($comp > 2000000) {
                    $fixed = 402500.00;
                    $rate = 30.0;
                    $excessOver = 2000000.00;
                } elseif ($comp > 800000) {
                    $fixed = 102500.00;
                    $rate = 25.0;
                    $excessOver = 800000.00;
                } elseif ($comp > 400000) {
                    $fixed = 22500.00;
                    $rate = 20.0;
                    $excessOver = 400000.00;
                } elseif ($comp > 250000) {
                    $fixed = 0.0;
                    $rate = 15.0;
                    $excessOver = 250000.00;
                } else {
                    $fixed = 0.0;
                    $rate = 0.0;
                    $excessOver = 0.0;
                }

                $excess = max(0.0, $comp - $excessOver);
                $variable = round($excess * ($rate / 100), 2);
                $total = round($fixed + $variable, 2);

                return [
                    'taxable_compensation' => $comp,
                    'payroll_frequency' => $frequencyUpper,
                    'matched_bracket' => null,
                    'excess_amount' => $excess,
                    'percentage_tax' => $variable,
                    'fixed_tax' => $fixed,
                    'total_withholding_tax' => $total,
                ];
            }

            return [
                'taxable_compensation' => $comp,
                'payroll_frequency' => $frequencyUpper,
                'matched_bracket' => null,
                'excess_amount' => 0.00,
                'percentage_tax' => 0.00,
                'fixed_tax' => 0.00,
                'total_withholding_tax' => 0.00,
            ];
        }

        $excessOver = (float) $matched->excess_over_amount;
        $ratePercent = (float) $matched->tax_rate_percent;
        $fixedTax = (float) $matched->fixed_tax_amount;

        $excess = max(0.0, $comp - $excessOver);
        $percentageTax = round($excess * ($ratePercent / 100), 2);
        $totalTax = round($fixedTax + $percentageTax, 2);

        return [
            'taxable_compensation' => $comp,
            'payroll_frequency' => $frequencyUpper,
            'matched_bracket' => $matched,
            'excess_amount' => $excess,
            'percentage_tax' => $percentageTax,
            'fixed_tax' => $fixedTax,
            'total_withholding_tax' => $totalTax,
        ];
    }
}
