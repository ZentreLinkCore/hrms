<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PayrollRecurringEntry;
use Illuminate\Support\Facades\DB;
use Exception;

class DeleteRecurringEntryHandler extends Handler
{
    /**
     * Delete a recurring entry template and clean up any generated items in open pay periods.
     *
     * @param int $id
     * @return bool
     * @throws Exception
     */
    public static function execute(int $id)
    {
        return DB::transaction(function () use ($id) {
            $entry = PayrollRecurringEntry::findOrFail($id);

            // Clean up any materialized payroll_entry items for this template in OPEN (unprocessed) pay periods
            $openPeriodIds = DB::table('payroll_period')
                ->where('pay_process_status', 0)
                ->pluck('id')
                ->toArray();

            if (!empty($openPeriodIds)) {
                DB::table('payroll_entry')
                    ->where('source', 'recurring')
                    ->where('source_ref', $id)
                    ->whereIn('idpayperiod', $openPeriodIds)
                    ->delete();
            }

            return $entry->delete();
        });
    }

    /**
     * Toggle active flag of a template.
     */
    public static function toggleActive(int $id, int $active)
    {
        return DB::transaction(function () use ($id, $active) {
            $entry = PayrollRecurringEntry::findOrFail($id);
            $newActive = $active === 1 ? 1 : 0;

            // If deactivated, optionally remove generated entries from OPEN pay periods
            if ($newActive === 0) {
                $openPeriodIds = DB::table('payroll_period')
                    ->where('pay_process_status', 0)
                    ->pluck('id')
                    ->toArray();

                if (!empty($openPeriodIds)) {
                    DB::table('payroll_entry')
                        ->where('source', 'recurring')
                        ->where('source_ref', $id)
                        ->whereIn('idpayperiod', $openPeriodIds)
                        ->delete();
                }
            }

            $entry->active = $newActive;
            $entry->save();
            return $entry;
        });
    }
}
