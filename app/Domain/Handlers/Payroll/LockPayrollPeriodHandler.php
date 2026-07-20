<?php

namespace App\Domain\Handlers\Payroll;

use App\Domain\Handlers\Handler;
use App\Models\PayPeriod;
use App\Models\PayrollRun;
use App\Models\PayPeriodLockHistory;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class LockPayrollPeriodHandler extends Handler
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

        $cycle = $params['cycle'] ?? 'regular';

        if ($cycle === '13th') {
            $year = Carbon::parse($start)->year;
            $payPeriod = \App\Models\ThirteenthMonthPeriod::where('year', $year)->first();
            
            if (!$payPeriod) {
                throw new Exception("Target 13th month period not found.");
            }

            return DB::transaction(function () use ($payPeriod, $userId, $comments) {
                $payPeriod->update([
                    'pay_process_status' => 1,
                    'pay_process_idacct' => $userId,
                    'pay_process_date' => Carbon::now(),
                    'status' => 1
                ]);

                PayrollRun::where('idpayperiod', $payPeriod->id)
                    ->where('cycle', '13th')
                    ->update([
                        'status' => 1
                    ]);

                PayPeriodLockHistory::create([
                    'idpayperiod' => $payPeriod->id,
                    'action' => 'Locked (13th Month)',
                    'comments' => $comments ?: 'Closed 13th month payroll period.',
                    'created_by' => $userId
                ]);

                return true;
            });
        }

        if ($cycle === 'year_end') {
            $year = Carbon::parse($start)->year;
            $payPeriod = \App\Models\YearEndPeriod::where('year', $year)->first();
            
            if (!$payPeriod) {
                throw new Exception("Target year-end period not found.");
            }

            return DB::transaction(function () use ($payPeriod, $userId, $comments) {
                $payPeriod->update([
                    'pay_process_status' => 1,
                    'pay_process_idacct' => $userId,
                    'pay_process_date' => Carbon::now(),
                    'status' => 1
                ]);

                PayrollRun::where('idpayperiod', $payPeriod->id)
                    ->where('cycle', 'year_end')
                    ->update([
                        'status' => 1
                    ]);

                PayPeriodLockHistory::create([
                    'idpayperiod' => $payPeriod->id,
                    'action' => 'Locked (Year-End)',
                    'comments' => $comments ?: 'Closed year-end payroll period.',
                    'created_by' => $userId
                ]);

                return true;
            });
        }

        $payPeriod = PayPeriod::where('period_start', $start)
            ->where('period_end', $end)
            ->first();

        if (!$payPeriod) {
            throw new Exception("Target pay period not found.");
        }

        // Gate: Timekeeping must be closed before payroll can lock
        if ($payPeriod->tk_process_status != 1) {
            throw new Exception("Timekeeping is not yet closed. Payroll cannot be closed.");
        }

        return DB::transaction(function () use ($payPeriod, $userId, $comments) {
            // Update PayPeriod process status to Locked (1) and mark period as closed (status = 1)
            $payPeriod->update([
                'pay_process_status' => 1,
                'pay_process_idacct' => $userId,
                'pay_process_date' => Carbon::now(),
                'status' => 1
            ]);

            // Freeze the regular payroll run
            PayrollRun::where('idpayperiod', $payPeriod->id)
                ->where('cycle', 'regular')
                ->update([
                    'status' => 1
                ]);

            // Add history log
            PayPeriodLockHistory::create([
                'idpayperiod' => $payPeriod->id,
                'action' => 'Locked',
                'comments' => $comments ?: 'Closed payroll period.',
                'created_by' => $userId
            ]);

            return true;
        });
    }
}
