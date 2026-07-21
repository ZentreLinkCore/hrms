<?php

namespace App\Actions\Payroll;

use App\Actions\Action;

/**
 * Computes BIR withholding tax on a per-period (semi-monthly) basis using the
 * TRAIN Law graduated table. Single source of truth for the withholding
 * brackets — reused by ProcessPayrollHandler and ProcessFinalPayHandler.
 *
 * Note: the ANNUAL year-end income-tax table (250k/400k/800k/2M/8M brackets in
 * GetYearEndRosterQuery) is a distinct computation and is intentionally NOT
 * handled here.
 */
class ComputeWithholdingTaxAction extends Action
{
    /**
     * @param  float  $taxableIncome  Gross pay net of SSS/PhilHealth/Pag-IBIG for the period.
     * @param  bool   $isTableBased   Whether the employee's tax scheme is 'Table-Based'.
     * @return float  Rounded withholding tax (0.00 when not table-based or income below the first bracket).
     */
    public static function execute(float $taxableIncome, bool $isTableBased = true): float
    {
        if (!$isTableBased) {
            return 0.00;
        }

        // BIR TRAIN Law semi-monthly withholding table.
        if ($taxableIncome > 333333) {
            $withholding_tax = 91770.83 + ($taxableIncome - 333333) * 0.35;
        } elseif ($taxableIncome > 83333) {
            $withholding_tax = 16770.83 + ($taxableIncome - 83333) * 0.30;
        } elseif ($taxableIncome > 33333) {
            $withholding_tax = 4270.83 + ($taxableIncome - 33333) * 0.25;
        } elseif ($taxableIncome > 16667) {
            $withholding_tax = 937.50 + ($taxableIncome - 16667) * 0.20;
        } elseif ($taxableIncome > 10417) {
            $withholding_tax = ($taxableIncome - 10417) * 0.15;
        } else {
            $withholding_tax = 0.00;
        }

        return round($withholding_tax, 2);
    }
}
