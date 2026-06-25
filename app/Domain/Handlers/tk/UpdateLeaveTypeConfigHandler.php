<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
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

        // Map frontend values back to DB columns
        if (isset($updated['isPaid'])) {
            $lt->is_paid = $updated['isPaid'] ? 1 : 0;
        }
        if (isset($updated['isUnpaid'])) {
            $lt->is_unpaid = $updated['isUnpaid'] ? 1 : 0;
        }
        if (isset($updated['deductBalance'])) {
            $lt->deduct_balance = $updated['deductBalance'] ? 1 : 0;
        }
        if (isset($updated['isConvertible'])) {
            $lt->isconvertible = $updated['isConvertible'] ? 'Y' : 'N';
        }
        if (isset($updated['isFinalPayConvertible'])) {
            $lt->is_final_pay_convertible = $updated['isFinalPayConvertible'] ? 1 : 0;
        }
        if (isset($updated['status'])) {
            $lt->active = $updated['status'] === 'Active' ? 'Y' : 'N';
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
                'id' => $lt->id,
                'code' => strtolower($lt->alias),
                'name' => $lt->type,
                'isPaid' => (bool)$lt->is_paid,
                'isUnpaid' => (bool)$lt->is_unpaid,
                'deductBalance' => (bool)$lt->deduct_balance,
                'isConvertible' => $lt->isconvertible === 'Y',
                'isFinalPayConvertible' => (bool)$lt->is_final_pay_convertible,
                'status' => $lt->active === 'Y' ? 'Active' : 'Inactive',
                'description' => $lt->accumulation ?? "Accumulated leave credits.",
                'icon' => $lt->imgicon ? 'mdi-' . str_replace('.png', '', $lt->imgicon) : 'mdi-palm-tree',
                'color' => $lt->color ?? 'teal'
            ]
        ];
    }
}
