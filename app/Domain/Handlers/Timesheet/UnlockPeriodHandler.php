<?php

namespace App\Domain\Handlers\Timesheet;

use App\Domain\Handlers\Handler;
use App\Models\PayPeriod;
use App\Models\TkTimesheetSummary;
use App\Models\TkPeriodLockHistory;
use Carbon\Carbon;
use Exception;

class UnlockPeriodHandler extends Handler
{
    public static function execute($params = [])
    {
        $periodKey = $params['period_key'] ?? '';
        $comments = $params['comments'] ?? '';
        $userId = $params['user_id'] ?? null;

        if (!$userId) {
            throw new Exception("Authenticated user ID required.");
        }

        $start = null;
        $end = null;
        
        if (str_contains($periodKey, '_')) {
            $parts = explode('_', $periodKey);
            $start = $parts[0];
            $end = $parts[1];
        }

        if (!$start || !$end) {
            throw new Exception("Invalid period dates.");
        }

        $payPeriod = PayPeriod::where('period_start', $start)
            ->where('period_end', $end)
            ->first();

        if (!$payPeriod) {
            throw new Exception("Target pay period not found.");
        }

        // Update PayPeriod process status to Open
        $payPeriod->update([
            'tk_process_status' => 0,
            'tk_process_idacct' => $userId,
            'tk_process_date' => Carbon::now()
        ]);

        // Bulk unlock all summaries for this period
        TkTimesheetSummary::where('idpayperiod', $payPeriod->id)
            ->update([
                'is_locked' => 0
            ]);

        // Add history log
        TkPeriodLockHistory::create([
            'idpayperiod' => $payPeriod->id,
            'action' => 'Unlocked',
            'comments' => $comments ?: 'Reopened period for corrections.',
            'created_by' => $userId
        ]);

        return true;
    }
}
