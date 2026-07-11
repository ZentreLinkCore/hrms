<?php

namespace App\Domain\Queries\Timesheet;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\TimesheetSummary;
use App\Models\AppOvertime;
use App\Models\AppChangeShift;
use App\Models\AppAdjustment;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppLeave;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;

class GetPeriodLockStatusQuery extends Query
{
    public static function execute($params = [])
    {
        // Accept the legacy period_key (start_end) by mapping it to from/to so the
        // shared period resolver can handle it alongside prev/next/period navigation.
        if (empty($params['from']) && empty($params['to'])
            && !empty($params['period_key']) && str_contains($params['period_key'], '_')) {
            [$params['from'], $params['to']] = explode('_', $params['period_key']);
        }

        // Resolve the cutoff the same way the processing roster does — this handles
        // prev/next/period/reload/idperiod and falls back to the active period.
        $cutoff = HandlePayPeriodQuery::handlePeriod($params);

        if (!is_array($cutoff) || empty($cutoff['id'])) {
            return [
                'status' => 'Open',
                'exceptionsCount' => 0,
                'totalEmployees' => 0,
                'processedCount' => 0,
                'lockedCount' => 0,
                'period' => null
            ];
        }

        $periodId = $cutoff['id'];
        $status = ($cutoff['tk_process_status'] ?? 0) == 1 ? 'Locked' : 'Open';

        // Count active headcount
        $totalEmployees = AccountDetailVW::where('status', 1)->count();

        // Count processed employees (with summaries in the DB)
        $processedCount = TimesheetSummary::where('idpayperiod', $periodId)->count();

        // Count locked employees
        if ($status === 'Locked') {
            $lockedCount = $totalEmployees;
        } else {
            $lockedCount = TimesheetSummary::where('idpayperiod', $periodId)
                ->where('is_locked', 1)
                ->count();
        }

        // Count exceptions (pending approvals)
        $exceptionsCount = 0;
        $exceptionsCount += AppOvertime::where('idpayperiod', $periodId)->where('status', 0)->count();
        $exceptionsCount += AppChangeShift::where('idpayperiod', $periodId)->where('status', 0)->count();
        $exceptionsCount += AppAdjustment::where('idpayperiod', $periodId)->where('status', 0)->count();
        $exceptionsCount += AppOfficialBusinessTrip::where('idpayperiod', $periodId)->where('status', 0)->count();
        $exceptionsCount += AppLeave::where('idpayperiod', $periodId)->where('status', 0)->count();

        return [
            'status' => $status,
            'exceptionsCount' => $exceptionsCount,
            'totalEmployees' => $totalEmployees,
            'processedCount' => $processedCount,
            'lockedCount' => $lockedCount,
            'period' => [
                'id' => $cutoff['id'],
                'period_start' => $cutoff['period_start'],
                'period_end' => $cutoff['period_end'],
                'tk_process_status' => $cutoff['tk_process_status'] ?? 0,
            ]
        ];
    }
}
