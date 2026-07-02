<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\AttendanceException;
use App\Models\AttendanceDispute;

class GetResolutionStatisticsQuery extends Query
{
    public static function execute($params = [])
    {
        $totalExceptions = AttendanceException::count();
        $unresolvedExceptions = AttendanceException::where('status', 'Unresolved')->count();

        $totalDisputes = AttendanceDispute::count();
        $pendingDisputes = AttendanceDispute::where('status', 'Pending')->count();
        $resolvedDisputes = AttendanceDispute::whereIn('status', ['Approved', 'Rejected'])->count();

        $resolvedExceptions = AttendanceException::where('status', 'Resolved')->count();
        $resolvedCount = $resolvedExceptions + $resolvedDisputes;
        $totalCasesCount = $totalExceptions + $totalDisputes;
        $slaRate = $totalCasesCount > 0 ? (($resolvedCount / $totalCasesCount) * 100) : 100.0;

        return [
            'totalExceptions' => $totalExceptions,
            'unresolvedExceptions' => $unresolvedExceptions,
            'totalDisputes' => $totalDisputes,
            'pendingDisputes' => $pendingDisputes,
            'resolvedCases' => $resolvedCount,
            'slaRate' => round($slaRate, 1)
        ];
    }
}
