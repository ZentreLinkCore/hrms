<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\SssContributionTable;
use Illuminate\Support\Facades\DB;

class SaveSssBracketHandler extends Handler
{
    public static function execute(array $params = []): SssContributionTable
    {
        return DB::transaction(function () use ($params) {
            $msc = (float) ($params['msc'] ?? 0);
            $eeReg = (float) ($params['ee_regular'] ?? 0);
            $erReg = (float) ($params['er_regular'] ?? 0);
            $ec = (float) ($params['ec_share'] ?? 0);
            $wispEe = (float) ($params['wisp_ee'] ?? 0);
            $wispEr = (float) ($params['wisp_er'] ?? 0);

            $totalEe = $eeReg + $wispEe;
            $totalEr = $erReg + $wispEr + $ec;
            $grandTotal = $totalEe + $totalEr;

            $data = [
                'effective_year' => $params['effective_year'] ?? 2026,
                'effective_date' => $params['effective_date'] ?? date('Y-m-d'),
                'salary_min' => $params['salary_min'] ?? 0.00,
                'salary_max' => isset($params['salary_max']) && $params['salary_max'] !== null ? $params['salary_max'] : null,
                'msc' => $msc,
                'ee_regular' => $eeReg,
                'er_regular' => $erReg,
                'ec_share' => $ec,
                'wisp_ee' => $wispEe,
                'wisp_er' => $wispEr,
                'total_ee' => $totalEe,
                'total_er' => $totalEr,
                'total_contribution' => $grandTotal,
                'is_active' => isset($params['is_active']) ? (bool) $params['is_active'] : true,
                'updated_by' => $params['user_name'] ?? 'System',
            ];

            if (empty($params['id'])) {
                $data['created_by'] = $params['user_name'] ?? 'System';
            }

            return SssContributionTable::updateOrCreate(
                ['id' => $params['id'] ?? null],
                $data
            );
        });
    }
}
