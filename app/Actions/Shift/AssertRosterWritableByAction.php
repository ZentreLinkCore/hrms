<?php

namespace App\Actions\Shift;

use App\Actions\Action;
use App\Models\Account;
use App\Models\AccessType;
use App\Models\AccountDetailVW;
use App\Queries\Team\GetManagedEmployeesQuery;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class AssertRosterWritableByAction extends Action
{
    /**
     * Assert that the authenticated user is authorized to write/modify duty roster for the target employee.
     *
     * @param int $targetEmployeeId
     * @throws HttpResponseException
     */
    public static function execute(int $targetEmployeeId): void
    {
        $userId = Auth::id();
        if (!$userId) {
            throw new HttpResponseException(
                response()->json(['message' => 'Unauthenticated.'], 401)
            );
        }

        // Timekeeping, HR, or Admin role with portal access can manage
        $account = Account::find($userId);
        if ($account && !empty($account->role_access)) {
            $access = AccessType::find($account->role_access);
            if ($access && (
                (int) $access->adm_portal_access === 1 ||
                (int) $access->hr_portal_access === 1 ||
                (int) $access->tk_portal_access === 1
            )) {
                return;
            }
        }

        // Check if caller heads the target employee's unit (directly or via parent unit)
        $managedUnitIds = GetManagedEmployeesQuery::managedUnitIds((int) $userId);
        
        $employee = AccountDetailVW::where('id', $targetEmployeeId)
            ->orWhere('empid', $targetEmployeeId)
            ->first();

        if (!$employee) {
            throw new HttpResponseException(
                response()->json(['success' => false, 'message' => 'Employee not found.'], 404)
            );
        }

        $employeeUnitId = $employee->unit_id ? (int) $employee->unit_id : 0;

        if (!in_array($employeeUnitId, $managedUnitIds)) {
            $fallbackManaged = GetManagedEmployeesQuery::managedUnitIds((int) $userId, ['fallback_to_own_unit' => true]);
            if (!in_array($employeeUnitId, $fallbackManaged)) {
                throw new HttpResponseException(
                    response()->json([
                        'success' => false,
                        'message' => 'You are not authorized to modify the duty roster for this employee.'
                    ], 403)
                );
            }
        }
    }
}
