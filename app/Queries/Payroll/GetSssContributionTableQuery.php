<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\SssContributionTable;

class GetSssContributionTableQuery extends Query
{
    public static function execute(array $params = [])
    {
        $query = SssContributionTable::query();

        // Statutory Year Filter
        if (!empty($params['year']) && $params['year'] !== 'all') {
            $query->where('effective_year', $params['year']);
        }

        // Effective Date Filter
        if (!empty($params['effective_date'])) {
            $query->where('effective_date', $params['effective_date']);
        }

        // Status Filter
        if (isset($params['status']) && $params['status'] !== 'all') {
            if ($params['status'] === 'active') {
                $query->where('is_active', true);
            } elseif ($params['status'] === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Search Query Filter
        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('msc', 'like', "%{$search}%")
                  ->orWhere('salary_min', 'like', "%{$search}%")
                  ->orWhere('salary_max', 'like', "%{$search}%")
                  ->orWhere('effective_year', 'like', "%{$search}%");
            });
        }

        // Calculate Summary Stats
        $activeCount = SssContributionTable::where('is_active', true)->count();
        $minMsc = SssContributionTable::where('is_active', true)->min('msc') ?? 4000.00;
        $maxMsc = SssContributionTable::where('is_active', true)->max('msc') ?? 35000.00;

        $perPage = isset($params['entries']) ? (int) $params['entries'] : 10;
        $paginated = $query->orderBy('salary_min', 'asc')->paginate($perPage);

        return [
            'paginated' => $paginated,
            'stats' => [
                'effective_year' => $params['year'] ?? 2026,
                'active_brackets_count' => $activeCount,
                'min_msc' => (float) $minMsc,
                'max_msc' => (float) $maxMsc,
                'regular_rate_label' => '14.0% (9.5% ER / 4.5% EE)',
                'wisp_threshold_label' => 'MSC > ₱20,000.00 Cap',
                'last_updated' => '2026-01-01',
            ],
        ];
    }
}
