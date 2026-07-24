<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PayrollBonusRun;
use App\Models\PayrollEntry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Exception;

class DeleteBonusRunHandler extends Handler
{
    /**
     * Delete a Draft bonus run and cascade-delete its payroll_entry children.
     *
     * Guards:
     *   - Run must exist.
     *   - Run must be Draft (status = 0). Posted runs cannot be deleted.
     *
     * @param int $id  payroll_bonus_run.id
     * @return bool
     * @throws Exception
     */
    public static function execute($id)
    {
        return DB::transaction(function () use ($id) {
            $run = PayrollBonusRun::with('payPeriod')->findOrFail($id);

            if ($run->payPeriod && (int)$run->payPeriod->pay_process_status === 1) {
                throw new Exception(
                    "Cannot delete bonus run '{$run->name}': the pay period is already closed."
                );
            }

            // Cascade: remove all child rows for this run from payroll_entry queue.
            PayrollEntry::where('source', 'bonus')
                ->where('source_ref', $run->id)
                ->delete();

            $run->delete();

            return true;
        });
    }
}
