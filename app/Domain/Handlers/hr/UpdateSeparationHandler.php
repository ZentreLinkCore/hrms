<?php

namespace App\Domain\Handlers\hr;

use App\Domain\Handlers\Handler;
use App\Models\EmployeeSeparation;
use Illuminate\Support\Facades\DB;

class UpdateSeparationHandler extends Handler
{
    /**
     * Update the editable fields of a filed separation. The employee (idacct),
     * status, and approval stamps are intentionally NOT editable here — status
     * advances only through approve / clearance sign-off.
     *
     * @param array $params { id, separation_type, reason, filed_date,
     *                        last_working_day, effective_date, remarks }
     */
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $separation = EmployeeSeparation::findOrFail($params['id']);

            $separation->update([
                'separation_type'  => $params['separation_type'] ?? $separation->separation_type,
                'reason'           => $params['reason'] ?? null,
                'filed_date'       => $params['filed_date'] ?: null,
                'last_working_day' => $params['last_working_day'] ?: null,
                'effective_date'   => $params['effective_date'] ?: null,
                'remarks'          => $params['remarks'] ?? null,
            ]);

            return $separation;
        });
    }
}
