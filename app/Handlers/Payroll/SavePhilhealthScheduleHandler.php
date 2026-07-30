<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PhilhealthContributionTable;
use Illuminate\Support\Facades\DB;
use Exception;

class SavePhilhealthScheduleHandler extends Handler
{
    public static function execute(array $params = []): PhilhealthContributionTable
    {
        return DB::transaction(function () use ($params) {
            $eeRatio = (float) ($params['ee_share_ratio'] ?? 50.00);
            $erRatio = (float) ($params['er_share_ratio'] ?? 50.00);

            if (round($eeRatio + $erRatio, 2) !== 100.00) {
                throw new Exception("The sum of Employee Share Ratio ({$eeRatio}%) and Employer Share Ratio ({$erRatio}%) must equal 100%.");
            }

            $effectiveYear = (int) ($params['effective_year'] ?? 2026);
            $isActive = isset($params['is_active']) ? (bool) $params['is_active'] : true;

            if ($isActive) {
                PhilhealthContributionTable::where('effective_year', $effectiveYear)
                    ->where('id', '!=', $params['id'] ?? 0)
                    ->update(['is_active' => false]);
            }

            $data = [
                'description' => $params['description'] ?? 'PhilHealth Contribution Schedule (RA 11223 UHC)',
                'effective_year' => $effectiveYear,
                'effective_date' => $params['effective_date'] ?? date('Y-m-d'),
                'salary_floor' => (float) ($params['salary_floor'] ?? 10000.00),
                'salary_ceiling' => (float) ($params['salary_ceiling'] ?? 100000.00),
                'contribution_rate' => (float) ($params['contribution_rate'] ?? 5.00),
                'ee_share_ratio' => $eeRatio,
                'er_share_ratio' => $erRatio,
                'is_active' => $isActive,
                'notes' => $params['notes'] ?? null,
                'updated_by' => $params['user_name'] ?? 'System',
            ];

            if (empty($params['id'])) {
                $data['created_by'] = $params['user_name'] ?? 'System';
            }

            return PhilhealthContributionTable::updateOrCreate(
                ['id' => $params['id'] ?? null],
                $data
            );
        });
    }
}
