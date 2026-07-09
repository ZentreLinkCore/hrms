<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use Illuminate\Support\Facades\DB;

class GetTimesheetAdjustmentStatisticsQuery extends Query
{
    public static function execute($params = [])
    {
        $tables = ['app_adjustment', 'app_shift', 'app_overtime', 'app_obt', 'app_leave'];
        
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
