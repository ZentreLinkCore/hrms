<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PayrollEntry;
use App\Models\PayrollServiceCharge;
use App\Models\PayrollServiceChargeShare;
use Illuminate\Support\Facades\DB;
use Exception;

class DeleteServiceChargeHandler extends Handler
{
    /**
     * Delete a service-charge pool and cascade-remove its payroll_entry rows and
     * audit shares (spec §6). Blocked when the pay period is already closed.
     *
     * @param int $id  payroll_service_charge.id
     * @return bool
     * @throws Exception
     */
    public static function execute($id)
    {
        return DB::transaction(function () use ($id) {
            $pool = PayrollServiceCharge::with('payPeriod')->findOrFail($id);

            if ($pool->payPeriod && (int)$pool->payPeriod->pay_process_status === 1) {
                throw new Exception('Cannot delete this service-charge pool: the pay period is already closed.');
            }

            // Cascade: remove produced payroll_entry rows, then audit shares, then header.
            PayrollEntry::where('source', 'service_charge')
                ->where('source_ref', $pool->id)
                ->delete();

            PayrollServiceChargeShare::where('idsvcharge', $pool->id)->delete();

            $pool->delete();

            return true;
        });
    }
}
