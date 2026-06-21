<?php

namespace App\Domain\Queries\Timesheet;

use App\Domain\Queries\Query;
use App\Models\PayPeriod;
use App\Models\AccountDetailVW;
use App\Models\TkTimesheetSummary;
use App\Models\AppOvertime;
use App\Models\AppChangeShift;
use App\Models\AppAdjustment;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppLeave;

class GetPeriodLockStatusQuery extends Query
{
    public static function execute($params = [])
    {
        $periodKey = $params['period_key'] ?? '';
        
        $start = null;
        $end = null;
        
        if (str_contains($periodKey, '_')) {
            $parts = explode('_', $periodKey);
            $start = $parts[0];
            $end = $parts[1];
        } else {
            // Fallback to dates in params if exists
            $start = $params['from'] ?? null;
            $end = $params['to'] ?? null;
        }

        $payPeriod = null;
        if ($start && $end) {
            $payPeriod = PayPeriod::where('period_start', $start)
                ->where('period_end', $end)
                ->first();
        }

        if (!$payPeriod) {
            // Fallback to active period
            $payPeriod = PayPeriod::where('status', 0)->first();
        }

        if (!$payPeriod) {
            return [
                'status' => 'Open',
                'exceptionsCount' => 0,
                'totalEmployees' => 0,
                'processedCount' => 0,
                'lockedCount' => 0,
                'period' => null
            ];
        }

        $periodId = $payPeriod->id;
        $status = $payPeriod->tk_process_status == 1 ? 'Locked' : 'Open';

        // Count active headcount
        $totalEmployees = AccountDetailVW::where('status', 1)->count();

        // Count processed employees (with summaries in the DB)
        $processedCount = TkTimesheetSummary::where('idpayperiod', $periodId)->count();

        // Count locked employees
        if ($status === 'Locked') {
            $lockedCount = $totalEmployees;
        } else {
            $lockedCount = TkTimesheetSummary::where('idpayperiod', $periodId)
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
                'id' => $payPeriod->id,
                'period_start' => $payPeriod->period_start,
                'period_end' => $payPeriod->period_end,
                'tk_process_status' => $payPeriod->tk_process_status,
            ]
        ];
    }
}
