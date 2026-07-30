<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\BirPeriodicTaxTable;

class GetBirPeriodicTaxTableQuery extends Query
{
    public static function execute(array $params = [])
    {
        $query = BirPeriodicTaxTable::query();

        // Frequency Filter
        if (!empty($params['payroll_frequency'])) {
            $query->where('payroll_frequency', strtoupper($params['payroll_frequency']));
        } else {
            $query->where('payroll_frequency', 'SEMI_MONTHLY');
        }

        // Status Filter
        if (isset($params['status']) && $params['status'] !== 'all' && $params['status'] !== '') {
            if ($params['status'] === 'active' || $params['status'] === '1' || $params['status'] === 1) {
                $query->where('is_active', true);
            } elseif ($params['status'] === 'inactive' || $params['status'] === '0' || $params['status'] === 0) {
                $query->where('is_active', false);
            }
        }

        // Search Query Filter
        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('tax_rate_percent', 'like', "%{$search}%")
                  ->orWhere('fixed_tax_amount', 'like', "%{$search}%")
                  ->orWhere('taxable_compensation_from', 'like', "%{$search}%")
                  ->orWhere('taxable_compensation_to', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy('taxable_compensation_from', 'asc')->get();

        return $items;
    }
}
