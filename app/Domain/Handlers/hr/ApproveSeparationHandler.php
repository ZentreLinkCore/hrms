<?php

namespace App\Domain\Handlers\hr;

use App\Domain\Handlers\Handler;
use App\Domain\Handlers\AccountDetail\HandleAccountDetails;
use App\Models\EmployeeSeparation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApproveSeparationHandler extends Handler
{
    /**
     * Approve a separation: stamp approver/date and advance status.
     *
     * The employee is only marked separated (accounts.status = 3 +
     * accountjob.sdate) WHEN the effective date has actually arrived:
     *   - effective_date is today or past  -> flip now (immediate: AWOL, termination)
     *   - effective_date is in the future  -> DO NOT flip; the employee stays
     *     ACTIVE and serves the rendering / notice period. The daily
     *     `app:process-effective-separations` command flips them on the day.
     *
     * This preserves the 30-day rendering rule: Approve starts the notice
     * period, the effective date ends employment.
     *
     * @param array $params { id }
     */
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $separation = EmployeeSeparation::findOrFail($params['id']);

            $separation->update([
                'status'        => 'Approved',
                'approved_by'   => Auth::id(),
                'approved_date' => now()->toDateString(),
            ]);

            $effectiveNow = $separation->effective_date
                && Carbon::parse($separation->effective_date)->lte(now()->startOfDay());

            if ($effectiveNow) {
                // Effective today/past — separate immediately (reuse the existing
                // handleStatusUpdate path: accounts.status on accounts, sdate on accountjob).
                HandleAccountDetails::updateEmployeeDetails([
                    'type'            => 'status_update',
                    'id'              => $separation->idacct,
                    'status'          => 3, // Resigned
                    'separation_date' => $separation->effective_date,
                ]);
            }
            // else: future-dated — leave the employee Active; the daily command
            // (app:process-effective-separations) will flip them on effective_date.

            return $separation;
        });
    }
}
