<?php

namespace App\Handlers\Timesheet;

use App\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\TimesheetSummary;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Exception;

class TogglePeriodLockHandler extends Handler
{
    public static function execute($params = [])
    {
        $empIds = $params['emp_ids'] ?? [];
        $isLocked = $params['is_locked'] ?? false;
        $periodParams = $params['period'] ?? [];

        if (empty($empIds)) {
            throw new Exception("No employees specified for locking.");
        }

        $cutoff_period = HandlePayPeriodQuery::handlePeriod($periodParams);
        if (!$cutoff_period || empty($cutoff_period['id'])) {
            throw new Exception("Target pay period not found.");
        }

        $periodId = $cutoff_period['id'];

        // Get account IDs corresponding to empIds
        $accountIds = AccountDetailVW::whereIn('empid', $empIds)
            ->pluck('id')
            ->toArray();

        if (empty($accountIds)) {
            throw new Exception("No matching employee accounts found.");
        }

        // Update or create summaries for each account
        foreach ($accountIds as $acctId) {
            TimesheetSummary::updateOrCreate(
                [
                    'idacct' => $acctId,
                    'idpayperiod' => $periodId,
                ],
                [
                    'is_locked' => $isLocked ? 1 : 0
                ]
            );
        }

        return true;
    }
}
