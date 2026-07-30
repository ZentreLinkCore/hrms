<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PagibigContributionTable;
use Illuminate\Support\Facades\DB;

class SavePagibigScheduleHandler extends Handler
{
    public static function execute(array $params = []): PagibigContributionTable
    {
        return DB::transaction(function () use ($params) {
            $id = $params['id'] ?? null;
            $isActive = isset($params['is_active']) ? (bool) $params['is_active'] : true;

            $record = PagibigContributionTable::updateOrCreate(
                ['id' => $id],
                [
                    'description'               => $params['description'] ?? 'HDMF Circular Rule Schedule',
                    'effective_year'            => (int) ($params['effective_year'] ?? 2026),
                    'effective_date'            => $params['effective_date'] ?? date('Y-01-01'),
                    'monthly_compensation_from' => (float) ($params['monthly_compensation_from'] ?? 0.00),
                    'monthly_compensation_to'   => isset($params['monthly_compensation_to']) && $params['monthly_compensation_to'] !== null && $params['monthly_compensation_to'] !== '' ? (float) $params['monthly_compensation_to'] : null,
                    'ee_rate'                   => (float) ($params['ee_rate'] ?? 0.0200),
                    'er_rate'                   => (float) ($params['er_rate'] ?? 0.0200),
                    'max_monthly_compensation'  => (float) ($params['max_monthly_compensation'] ?? 10000.00),
                    'max_ee_contribution'       => (float) ($params['max_ee_contribution'] ?? 200.00),
                    'max_er_contribution'       => (float) ($params['max_er_contribution'] ?? 200.00),
                    'is_active'                 => $isActive,
                    'notes'                     => $params['notes'] ?? null,
                    'updated_by'                => auth()->user()?->username ?? 'system',
                ]
            );

            return $record;
        });
    }
}
