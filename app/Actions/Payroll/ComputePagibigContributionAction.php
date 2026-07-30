<?php

namespace App\Actions\Payroll;

use App\Actions\Action;
use App\Models\PagibigContributionTable;

class ComputePagibigContributionAction extends Action
{
    public static function execute(float $salary, float $voluntaryEe = 0.00, int $year = 2026): array
    {
        $comp = max(0.00, $salary);
        $voluntaryEe = max(0.00, $voluntaryEe);

        // Find active matching bracket rule for year and compensation range
        $rule = PagibigContributionTable::forCompensation($comp, $year)->first();

        if (!$rule) {
            $rule = PagibigContributionTable::where('is_active', true)
                ->orderBy('monthly_compensation_from', 'desc')
                ->first();
        }

        $eeRate = $rule ? (float) $rule->ee_rate : 0.0200;
        $erRate = $rule ? (float) $rule->er_rate : 0.0200;
        $maxComp = $rule ? (float) $rule->max_monthly_compensation : 10000.00;
        $maxEeCap = $rule ? (float) $rule->max_ee_contribution : 200.00;
        $maxErCap = $rule ? (float) $rule->max_er_contribution : 200.00;
        $ruleName = $rule ? $rule->description : 'HDMF Circular No. 460 Standard';

        $salaryBasis = min($comp, $maxComp);
        $mandatoryEe = min(round($salaryBasis * $eeRate, 2), $maxEeCap);
        $mandatoryEr = min(round($salaryBasis * $erRate, 2), $maxErCap);
        $totalEe = round($mandatoryEe + $voluntaryEe, 2);
        $totalEr = round($mandatoryEr, 2);
        $totalContribution = round($totalEe + $totalEr, 2);

        return [
            'salary' => $comp,
            'contributable_salary' => $comp,
            'salary_basis' => $salaryBasis,
            'ee_rate' => $eeRate,
            'er_rate' => $erRate,
            'mandatory_ee' => $mandatoryEe,
            'mandatory_er' => $mandatoryEr,
            'voluntary_ee' => $voluntaryEe,
            'total_ee' => $totalEe,
            'total_er' => $totalEr,
            'total_contribution' => $totalContribution,
            'max_monthly_compensation' => $maxComp,
            'max_ee_contribution' => $maxEeCap,
            'max_er_contribution' => $maxErCap,
            'rule_applied' => $ruleName,
        ];
    }
}
