<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use Illuminate\Support\Facades\DB;

class GetTimesheetAdjustmentStatisticsQuery extends Query
{
    public static function execute($params = [])
    {
        $categoryTableMap = [
            'logsheet'     => 'app_adjustment',
            'change-shift' => 'app_shift',
            'overtime'     => 'app_overtime',
            'obt'          => 'app_obt',
            'leaves'       => 'app_leave',
        ];

        $category = $params['category'] ?? null;
        $tables = ($category && isset($categoryTableMap[$category]))
            ? [$categoryTableMap[$category]]
            : array_values($categoryTableMap);

        $total = 0;
        $pending = 0;
        $approved = 0;
        $rejected = 0;
        
        foreach ($tables as $table) {
            $stats = DB::table($table)
                ->select(
                    DB::raw("COUNT(*) as count_total"),
                    DB::raw("SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as count_pending"),
                    DB::raw("SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as count_approved"),
                    DB::raw("SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as count_rejected")
                )
                ->first();
                
            $total += (int)($stats->count_total ?? 0);
            $pending += (int)($stats->count_pending ?? 0);
            $approved += (int)($stats->count_approved ?? 0);
            $rejected += (int)($stats->count_rejected ?? 0);
        }
        
        return [
            'total' => $total,
            'pending' => $pending,
            'approved' => $approved,
            'rejected' => $rejected,
        ];
    }
}
