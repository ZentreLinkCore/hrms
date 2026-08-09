<?php

namespace App\Queries\TKApplication;

use App\Queries\Query;
use App\Models\AppChangeShift;
use App\Models\AppAdjustment;
use App\Models\AppOvertime;
use App\Models\AppOfficialBusinessTrip;

class GetApplicationStatusSummaryQuery extends Query
{
    // Per-type pending/approved/declined/total counts for the dashboard stats cards.
    public static function forAccount($idacct): array
    {
        $selectRaw = '
            IFNULL(SUM(IF(status = 0, 1, 0)), 0) AS pending,
            IFNULL(SUM(IF(status = 1, 1, 0)), 0) AS approved,
            IFNULL(SUM(IF(status = 2, 1, 0)), 0) AS declined,
            IFNULL(COUNT(id), 0) as total';

        $cshift = AppChangeShift::where('idacct', $idacct)->selectRaw($selectRaw)->first();
        $adjustment = AppAdjustment::where('idacct', $idacct)->selectRaw($selectRaw)->first();
        $overtime = AppOvertime::where('idacct', $idacct)->selectRaw($selectRaw)->first();
        $obtrip = AppOfficialBusinessTrip::where('idacct', $idacct)->selectRaw($selectRaw)->first();

        return [
            array_merge(['text' => 'Change Shift'], $cshift->only(['pending', 'approved', 'declined', 'total'])),
            array_merge(['text' => 'Attendance Adjustment'], $adjustment->only(['pending', 'approved', 'declined', 'total'])),
            array_merge(['text' => 'Overtime'], $overtime->only(['pending', 'approved', 'declined', 'total'])),
            array_merge(['text' => 'Official Business Trip'], $obtrip->only(['pending', 'approved', 'declined', 'total'])),
        ];
    }
}
