<?php

namespace App\Actions\Payroll;

use App\Actions\Action;
use App\Models\PhilhealthContributionTable;

class ComputePhilhealthContributionAction extends Action
{
    public static function execute(float $salary, int $year = 2026): array
    {
        $schedule = PhilhealthContributionTable::where('effective_year', $year)
            ->where('is_active', true)
            ->first();

        if (!$schedule) {
            $schedule = PhilhealthContributionTable::where('is_active', true)
                ->orderBy('effective_year', 'desc')
                ->first();
        }

        $floor = $schedule ? (float) $schedule->salary_floor : 10000.00;
        $ceiling = $schedule ? (float) $schedule->salary_ceiling : 100000.00;
        $rate = $schedule ? (float) $schedule->contribution_rate : 5.00;
        $eeRatio = $schedule ? (float) $schedule->ee_share_ratio : 50.00;
        $erRatio = $schedule ? (float) $schedule->er_share_ratio : 50.00;

        $basis = $salary;
        $thresholdStatus = 'standard';
        $notes = "Basic salary ₱" . number_format($salary, 2) . " falls within standard range [₱" . number_format($floor, 2) . " - ₱" . number_format($ceiling, 2) . "].";

        if ($salary < $floor) {
            $basis = $floor;
            $thresholdStatus = 'below_floor';
            $notes = "Basic salary ₱" . number_format($salary, 2) . " is below the ₱" . number_format($floor, 2) . " floor threshold. Statutory minimum basis applied.";
        } elseif ($salary > $ceiling) {
            $basis = $ceiling;
            $thresholdStatus = 'above_ceiling';
            $notes = "Basic salary ₱" . number_format($salary, 2) . " exceeds the ₱" . number_format($ceiling, 2) . " ceiling threshold. Statutory maximum cap basis applied.";
        }

        $totalContribution = round($basis * ($rate / 100), 2);
        $eeShare = round($totalContribution * ($eeRatio / 100), 2);
        $erShare = round($totalContribution - $eeShare, 2);

        return [
            'monthly_basic_salary' => $salary,
            'effective_year' => $schedule ? $schedule->effective_year : $year,
            'salary_floor' => $floor,
            'salary_ceiling' => $ceiling,
            'contribution_rate' => $rate,
            'ee_share_ratio' => $eeRatio,
            'er_share_ratio' => $erRatio,
            'contributable_salary' => $salary,
            'salary_basis' => $basis,
            'total_contribution' => $totalContribution,
            'ee_share' => $eeShare,
            'er_share' => $erShare,
            'threshold_status' => $thresholdStatus,
            'notes' => $notes,
        ];
    }
}
