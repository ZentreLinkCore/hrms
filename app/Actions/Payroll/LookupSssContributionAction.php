<?php

namespace App\Actions\Payroll;

use App\Actions\Action;
use App\Models\SssContributionTable;

class LookupSssContributionAction extends Action
{
    public static function execute(float $salary, int $year = 2026): array
    {
        $bracket = SssContributionTable::forSalary($salary, $year)->first();

        if (!$bracket) {
            // Fallback calculation using standard RA 11199 rates if bracket not seeded
            $msc = max(4000.00, min(35000.00, round($salary / 500) * 500));
            $eeReg = $msc <= 20000 ? round($msc * 0.045, 2) : 900.00;
            $erReg = $msc <= 20000 ? round($msc * 0.095, 2) : 1900.00;
            $ec = $msc >= 15000 ? 30.00 : 10.00;

            $wispEe = 0.00;
            $wispEr = 0.00;

            if ($msc > 20000) {
                $excess = $msc - 20000;
                $wispEe = round($excess * 0.045, 2);
                $wispEr = round($excess * 0.095, 2);
            }

            return [
                'found' => false,
                'salary_input' => $salary,
                'msc' => $msc,
                'ee_regular' => $eeReg,
                'er_regular' => $erReg,
                'ec_share' => $ec,
                'wisp_ee' => $wispEe,
                'wisp_er' => $wispEr,
                'total_ee' => $eeReg + $wispEe,
                'total_er' => $erReg + $wispEr + $ec,
                'total_contribution' => ($eeReg + $wispEe) + ($erReg + $wispEr + $ec),
                'note' => 'Calculated using RA 11199 statutory rate formulas',
            ];
        }

        return [
            'found' => true,
            'bracket_id' => $bracket->id,
            'salary_input' => $salary,
            'salary_min' => (float) $bracket->salary_min,
            'salary_max' => $bracket->salary_max !== null ? (float) $bracket->salary_max : null,
            'msc' => (float) $bracket->msc,
            'ee_regular' => (float) $bracket->ee_regular,
            'er_regular' => (float) $bracket->er_regular,
            'ec_share' => (float) $bracket->ec_share,
            'wisp_ee' => (float) $bracket->wisp_ee,
            'wisp_er' => (float) $bracket->wisp_er,
            'total_ee' => (float) $bracket->total_ee,
            'total_er' => (float) $bracket->total_er,
            'total_contribution' => (float) $bracket->total_contribution,
            'effective_year' => $bracket->effective_year,
            'effective_date' => $bracket->effective_date,
        ];
    }
}
