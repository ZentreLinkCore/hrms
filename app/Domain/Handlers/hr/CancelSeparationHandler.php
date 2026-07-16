<?php

namespace App\Domain\Handlers\hr;

use App\Domain\Handlers\Handler;
use App\Domain\Handlers\AccountDetail\HandleAccountDetails;
use App\Models\EmployeeSeparation;
use App\Models\EmployeeClearance;
use Illuminate\Support\Facades\DB;

class CancelSeparationHandler extends Handler
{
    /**
     * Cancel / reverse a separation. If it was already approved (the employee
     * had been marked Resigned), restore the account to Active and clear the
     * separation date — the mirror of ApproveSeparationHandler — then remove
     * the separation and its clearance rows.
     *
     * @param array $params { id }
     */
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $separation = EmployeeSeparation::findOrFail($params['id']);

            $wasApproved = !in_array($separation->status, ['Filed'], true);

            if ($wasApproved) {
                HandleAccountDetails::updateEmployeeDetails([
                    'type'            => 'status_update',
                    'id'              => $separation->idacct,
                    'status'          => 1, // Active (reinstate)
                    'separation_date' => null,
                ]);
            }

            EmployeeClearance::where('id_separation', $separation->id)->delete();
            $separation->delete();

            return ['status' => 200, 'message' => 'Separation cancelled.'];
        });
    }
}
