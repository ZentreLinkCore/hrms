<?php

namespace App\Handlers\Leave;

use App\Handlers\Handler;
use App\Models\Leave;
use App\Models\LeaveTypeConfigLog;
use Illuminate\Support\Facades\Auth;

class UpdateLeaveTypeConfigHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'];
        $updated = $params['updated'];
        $auditLogText = $params['auditLogText'];

        $lt = Leave::findOrFail($id);

        // Map frontend values back to DB columns.
        // Ownership rules (per spec leave_master_conversion_consolidation):
        //   paid, active  → Leave Master only (SaveLeavePolicyHandler / ToggleLeavePolicyStatusHandler)
        //   isconvertible, is_final_pay_convertible, deduct_balance → this handler only
        // is_paid / is_unpaid are dead columns — nothing live reads them; do NOT write them.
        if (isset($updated['deductBalance'])) {
            $lt->deduct_balance = $updated['deductBalance'] ? 1 : 0;
        }
        if (isset($updated['isConvertible'])) {
            $lt->isconvertible = $updated['isConvertible'] ? 'Y' : 'N';
        }
        if (isset($updated['isFinalPayConvertible'])) {
            $lt->is_final_pay_convertible = $updated['isFinalPayConvertible'] ? 1 : 0;
        }

        $lt->save();

        // Create audit log
        $user = Auth::user();
        $userName = $user ? ($user->fname . ' ' . $user->lname) : 'HR Administrator';

        LeaveTypeConfigLog::create([
            'idleave' => $lt->id,
            'action' => $auditLogText,
            'user' => $userName,
        ]);

        return [
            'success' => true,
            'leaveType' => [
                'id'                    => $lt->id,
                'alias'                 => $lt->alias,
                'name'                  => $lt->type,
                'deductBalance'         => (bool)$lt->deduct_balance,
                'isConvertible'         => $lt->isconvertible === 'Y',
                'isFinalPayConvertible' => (bool)$lt->is_final_pay_convertible,
                'status'                => $lt->active === 'Y' ? 'Active' : 'Inactive',
            ]
        ];
    }
}
