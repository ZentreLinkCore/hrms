<?php

namespace App\Handlers\Timesheet;

use App\Handlers\Handler;
use App\Models\PayPeriod;
use App\Models\TimesheetSummary;
use App\Models\TkPeriodLockHistory;
use App\Handlers\Shift\SyncRosterLockForPeriodHandler;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class LockPeriodHandler extends Handler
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

        DB::transaction(function () use ($payPeriod, $userId, $comments) {
            // Update PayPeriod process status
            $payPeriod->update([
                'tk_process_status' => 1,
                'tk_process_idacct' => $userId,
                'tk_process_date'   => Carbon::now()
            ]);

            // Bulk lock all summaries for this period
            TimesheetSummary::where('idpayperiod', $payPeriod->id)
                ->update([
                    'is_locked' => 1
                ]);

            // Add history log for timesheet period lock
            TkPeriodLockHistory::create([
                'idpayperiod' => $payPeriod->id,
                'action'      => 'Locked',
                'comments'    => $comments ?: 'Closed period for payroll.',
                'created_by'  => $userId
            ]);

            // Auto-sync duty roster unit locks (AC-17, AC-25)
            SyncRosterLockForPeriodHandler::execute($payPeriod->id, $userId, true, $comments);

            // Notify officer that cutoff period has been locked
            \App\Actions\Notifications\CreateNotificationAction::execute(
                (int) $userId,
                'timekeeping.period_locked',
                'attendance',
                'Cutoff Period Locked',
                "Timekeeping period {$payPeriod->period} has been locked and forwarded for payroll computation.",
                [
                    'resource_type' => 'pay_period',
                    'resource_id' => $payPeriod->id,
                    'priority' => 'normal',
                ]
            );
        });

        return true;
    }
}
