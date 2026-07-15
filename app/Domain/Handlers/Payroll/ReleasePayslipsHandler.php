<?php

namespace App\Domain\Handlers\Payroll;

use App\Domain\Handlers\Handler;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;
use Exception;

class ReleasePayslipsHandler extends Handler
{
    public static function execute($params = [])
    {
        if (empty($params['period_id'])) {
            throw new Exception("Missing pay period ID.");
        }

        $periodId = $params['period_id'];

        // Enforce that only closed/finalized periods can be released
        $period = PayPeriod::find($periodId);
        if (!$period) {
            throw new Exception("Pay period not found.");
        }
        if ((int)$period->pay_process_status !== 1) {
            throw new Exception("Cannot release payslips for a Draft period. The payroll must be closed first.");
        }

        return DB::transaction(function () use ($periodId, $params) {
            $query = PayrollRunDetail::where('idpayperiod', $periodId)
                ->whereNull('released_at');

            // Optional filter to release specific employees only
            if (!empty($params['employee_ids'])) {
                $query->whereIn('idacct', function ($sub) use ($params) {
                    $sub->select('id')
                        ->from('accounts')
                        ->whereIn('empid', $params['employee_ids']);
                });
            }

            $count = $query->update([
                'released_at' => now(),
                'released_by' => $params['officer_id'] ?? null
            ]);

            return [
                'success' => true,
                'message' => "Successfully released {$count} payslips.",
                'count' => $count
            ];
        });
    }
}
