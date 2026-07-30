<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PhilhealthContributionTable;

class GetPhilhealthContributionTableQuery extends Query
{
    public static function execute(array $params = [])
    {
        $query = PhilhealthContributionTable::query();

        // Effective Year Filter
        if (!empty($params['year']) && $params['year'] !== 'all') {
            $query->where('effective_year', $params['year']);
        }

        // Effective Date Filter
        if (!empty($params['effective_date'])) {
            $query->where('effective_date', $params['effective_date']);
        }

        // Status Filter
        if (isset($params['status']) && $params['status'] !== 'all') {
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

        $activeSchedule = PhilhealthContributionTable::where('is_active', true)->first()
            ?? PhilhealthContributionTable::orderBy('effective_year', 'desc')->first();

        $floor = $activeSchedule ? (float) $activeSchedule->salary_floor : 10000.00;
        $ceiling = $activeSchedule ? (float) $activeSchedule->salary_ceiling : 100000.00;
        $rate = $activeSchedule ? (float) $activeSchedule->contribution_rate : 5.00;
        $eeRatio = $activeSchedule ? (float) $activeSchedule->ee_share_ratio : 50.00;

        $maxTotal = round($ceiling * ($rate / 100), 2);
        $maxEE = round($maxTotal * ($eeRatio / 100), 2);
        $maxER = round($maxTotal - $maxEE, 2);

        $perPage = isset($params['entries']) ? (int) $params['entries'] : (isset($params['per_page']) ? (int) $params['per_page'] : 10);
        $paginated = $query->orderBy('effective_year', 'desc')->orderBy('is_active', 'desc')->paginate($perPage);

        return [
            'paginated' => $paginated,
            'stats' => [
                'effective_year' => $activeSchedule ? $activeSchedule->effective_year : 2026,
                'active_schedules_count' => PhilhealthContributionTable::where('is_active', true)->count(),
                'salary_floor' => $floor,
                'salary_ceiling' => $ceiling,
                'contribution_rate' => $rate,
                'max_total_contribution' => $maxTotal,
                'max_ee_share' => $maxEE,
                'max_er_share' => $maxER,
                'last_updated' => $activeSchedule ? (string) $activeSchedule->effective_date : '2026-01-01',
            ],
        ];
    }
}
