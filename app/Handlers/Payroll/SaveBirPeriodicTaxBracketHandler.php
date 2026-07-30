<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\BirPeriodicTaxTable;
use Illuminate\Support\Facades\DB;

class SaveBirPeriodicTaxBracketHandler extends Handler
{
    public static function execute(array $params = []): BirPeriodicTaxTable
    {
        return DB::transaction(function () use ($params) {
            $id = $params['id'] ?? null;
            $isActive = isset($params['is_active']) ? (bool) $params['is_active'] : true;

            $record = BirPeriodicTaxTable::updateOrCreate(
                ['id' => $id],
                [
                    'effective_date'            => $params['effective_date'] ?? '2023-01-01',
                    'payroll_frequency'         => strtoupper($params['payroll_frequency'] ?? 'SEMI_MONTHLY'),
                    'taxable_compensation_from' => (float) ($params['taxable_compensation_from'] ?? 0.00),
                    'taxable_compensation_to'   => isset($params['taxable_compensation_to']) && $params['taxable_compensation_to'] !== null && $params['taxable_compensation_to'] !== '' ? (float) $params['taxable_compensation_to'] : null,
                    'fixed_tax_amount'          => (float) ($params['fixed_tax_amount'] ?? 0.00),
                    'tax_rate_percent'          => (float) ($params['tax_rate_percent'] ?? 0.00),
                    'excess_over_amount'        => (float) ($params['excess_over_amount'] ?? 0.00),
                    'is_active'                 => $isActive,
                ]
            );

            return $record;
        });
    }
}
