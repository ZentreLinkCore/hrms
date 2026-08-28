<?php

namespace App\Actions\Access;

use App\Actions\Action;
use App\Models\Account;
use App\Models\AccessType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Exceptions\HttpResponseException;

class AssertPortalAccessAction extends Action
{
    /**
     * Assert that the authenticated user has access to the specified portal flag.
     *
     * @param string $flag
     * @throws HttpResponseException
     */
    public static function execute(string $flag = 'tk_portal_access'): void
    {
        $userId = Auth::id();
        if (!$userId) {
            throw new HttpResponseException(
                response()->json(['message' => 'Unauthenticated.'], 401)
            );
        }

        $account = Account::find($userId);
        if (!$account || empty($account->role_access)) {
            throw new HttpResponseException(
                response()->json(['message' => self::getPortalErrorMessage($flag)], 403)
            );
        }

        $access = AccessType::find($account->role_access);
        if (!$access || empty($access->{$flag}) || $access->{$flag} == 0) {
            throw new HttpResponseException(
                response()->json(['message' => self::getPortalErrorMessage($flag)], 403)
            );
        }
    }

    /**
     * Format portal specific error message
     */
    private static function getPortalErrorMessage(string $flag): string
    {
        switch ($flag) {
            case 'tk_portal_access':
                return 'You do not have Timekeeping portal access.';
            case 'manager_portal_access':
                return 'You do not have Manager portal access.';
            case 'hr_portal_access':
                return 'You do not have HR portal access.';
            case 'payroll_portal_access':
                return 'You do not have Payroll portal access.';
            case 'adm_portal_access':
                return 'You do not have Admin portal access.';
            default:
                return 'You do not have permission to access this portal.';
        }
    }
}
