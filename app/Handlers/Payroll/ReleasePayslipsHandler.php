<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PayrollRunDetail;
use App\Models\PayrollRun;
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
        $cycle = $params['cycle'] ?? 'regular';

        $period = PayPeriod::find($periodId);
        if (!$period) {
            throw new Exception("Pay period not found.");
        }

        // Scope to the cycle's run so regular and final payslips release independently.
        $run = PayrollRun::where('idpayperiod', $periodId)->where('cycle', $cycle)->first();
        if (!$run) {
            throw new Exception("No {$cycle} payroll run found for this period.");
        }

        // Release gate differs by cycle:
        //  - final: period-independent — gate on the final run being processed.
        //  - regular: the pay period must be closed/locked first.
        if ($cycle === 'final') {
            if (empty($run->processed_at)) {
                throw new Exception("Cannot release final payslips before the final pay is processed.");
            }
        } elseif ((int)$period->pay_process_status !== 1) {
            throw new Exception("Cannot release payslips for a Draft period. The payroll must be closed first.");
        }

        return DB::transaction(function () use ($periodId, $run, $params) {
            $query = PayrollRunDetail::where('idpayperiod', $periodId)
                ->where('idpayrun', $run->id)   // scope release to this cycle's run
                ->whereNull('released_at');

            // Optional filter to release specific employees only
            if (!empty($params['employee_ids'])) {
                $query->whereIn('idacct', function ($sub) use ($params) {
                    $sub->select('id')
                        ->from('accounts')
                        ->whereIn('empid', $params['employee_ids']);
                });
            }

            $releasedAccountIds = (clone $query)->pluck('idacct')->map(fn($id) => (int)$id)->toArray();

            $count = $query->update([
                'released_at' => now(),
                'released_by' => $params['officer_id'] ?? null
            ]);

            if (!empty($releasedAccountIds)) {
                \App\Actions\Notifications\CreateBatchNotificationsAction::execute(
                    $releasedAccountIds,
                    'payroll.payslip_released',
                    'payroll_compensation',
                    'Payslip Released',
                    "Your payslip for period {$period->period} is now available for viewing.",
                    [
                        'resource_type' => 'payslip',
                        'resource_id' => $periodId,
                        'priority' => 'normal',
                        'data' => [
                            'period_id' => $periodId,
                            'cycle' => $cycle,
                            'period_name' => $period->period,
                        ],
                    ]
                );
            }

            return [
                'success' => true,
                'message' => "Successfully released {$count} payslips.",
                'count' => $count
            ];
        });
    }
}
