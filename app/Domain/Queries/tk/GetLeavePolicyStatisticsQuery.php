<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\Leave;

class GetLeavePolicyStatisticsQuery extends Query
{
    public static function execute($params = [])
    {
        $all = Leave::all();

        $total = $all->count();
        $active = $all->where('active', 'Y')->count();
        $paid = $all->where('active', 'Y')->where('paid', true)->count();
        $unpaid = $all->where('active', 'Y')->where('paid', false)->count();

        // Calculate average credits (in days: hours / 8.0) for standard policies where credits < 100
        $standardPolicies = $all->filter(function ($leave) {
            $credits = $leave->hours / 8.0;
            return $credits < 100;
        });

        $totalCredits = $standardPolicies->sum(function ($leave) {
            return $leave->hours / 8.0;
        });

        $averageCredits = $standardPolicies->count() > 0 ? ($totalCredits / $standardPolicies->count()) : 0;

        return [
            'total' => $total,
            'active' => $active,
            'paid' => $paid,
            'unpaid' => $unpaid,
            'averageCredits' => (float)round($averageCredits, 1),
        ];
    }
}
