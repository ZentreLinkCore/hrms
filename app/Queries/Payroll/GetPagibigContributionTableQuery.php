<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PagibigContributionTable;

class GetPagibigContributionTableQuery extends Query
{
    public static function execute(array $params = [])
    {
        $query = PagibigContributionTable::query();

        // Effective Year Filter
        if (!empty($params['year']) && $params['year'] !== 'all') {
            $query->where('effective_year', $params['year']);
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
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('effective_year', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        $activeRule = PagibigContributionTable::where('is_active', true)->first()
            ?? PagibigContributionTable::orderBy('effective_year', 'desc')->first();

        $maxComp = $activeRule ? (float) $activeRule->max_monthly_compensation : 10000.00;
        $maxEe = $activeRule ? (float) $activeRule->max_ee_contribution : 200.00;
        $maxEr = $activeRule ? (float) $activeRule->max_er_contribution : 200.00;

        $perPage = isset($params['entries']) ? (int) $params['entries'] : (isset($params['per_page']) ? (int) $params['per_page'] : 10);
        $paginated = $query->orderBy('effective_year', 'desc')->orderBy('monthly_compensation_from', 'asc')->paginate($perPage);

        return [
            'paginated' => $paginated,
            'rules' => $paginated->items(),
            'stats' => [
                'effective_year' => $activeRule ? $activeRule->effective_year : 2026,
                'active_rules_count' => PagibigContributionTable::where('is_active', true)->count(),
                'max_monthly_compensation' => $maxComp,
                'max_ee_contribution' => $maxEe,
                'max_er_contribution' => $maxEr,
                'last_updated' => $activeRule ? (string) $activeRule->effective_date : '2026-01-01',
            ],
        ];
    }
}
