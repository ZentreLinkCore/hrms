<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PayrollEntryBatch;
use App\Models\PayrollEntry;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;
use Exception;

class DeletePayrollBatchHandler extends Handler
{
    /**
     * Delete a batch header and cascade delete all its associated payroll_entry rows.
     *
     * @param int $id
     * @return bool
     */
    public static function execute(int $id)
    {
        $batch = PayrollEntryBatch::find($id);
        if (!$batch) {
            throw new Exception("Batch #{$id} not found.");
        }

        $period = PayPeriod::find($batch->idpayperiod);
        if ($period && (int)$period->pay_process_status === 1) {
            throw new Exception("Cannot delete batch: Pay period '{$period->period}' is closed for payroll processing.");
        }

        return DB::transaction(function () use ($batch, $id) {
            PayrollEntry::where('source', 'batch')
                ->where('source_ref', $id)
                ->delete();

            $batch->delete();

            return true;
        });
    }
}
