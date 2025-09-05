<?php

namespace App\Http\Controllers;

use App\Models\AccessType;
use App\Models\ApproverList;
use App\Models\AccountDetailVW;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function index()
    {
        // Fetch the account from the view
        $account = AccountDetailVW::where('id', Auth::id())->first();

        if ($account && isset($account->access_type_id)) {
            // Get access type details
            $access = AccessType::select(
                'id',
                'employees_portal_access',
                'manager_portal_access',
                'hr_portal_access',
                'tk_portal_access',
                'payroll_portal_access',
                'adm_portal_access'
            )
            ->where('id', $account->access_type_id)
            ->first();

            // Prepare portal access array
            $portalMap = [
                'employees_portal_access' => [
                    'text' => 'Employee',
                    'icon' => 'bx bx-user',
                    'color' => 'warning',
                    'dashboardPath' => '/employee/dashboard',
                ],
                'manager_portal_access' => [
                    'text' => 'Manager',
                    'icon' => 'bx bx-briefcase',
                    'color' => 'danger',
                    'dashboardPath' => '/manager/dashboard',
                ],
                'hr_portal_access' => [
                    'text' => 'HR',
                    'icon' => 'bx bx-group',
                    'color' => 'success',
                    'dashboardPath' => '/hr/dashboard',
                ],
                'tk_portal_access' => [
                    'text' => 'Timekeeping',
                    'icon' => 'bx bx-time-five',
                    'color' => 'primary',
                    'dashboardPath' => '/timekeeping/dashboard',
                ],
                'payroll_portal_access' => [
                    'text' => 'Payroll',
                    'icon' => 'bx bx-money',
                    'color' => 'info',
                    'dashboardPath' => '/payroll/dashboard',
                ],
                'adm_portal_access' => [
                    'text' => 'Admin',
                    'icon' => 'bx bx-cog',
                    'color' => 'info',
                    'dashboardPath' => '/admin/dashboard',
                ],
            ];

            // Build the portal_access array
            $portalAccess = [];
            if ($access) {
                foreach ($portalMap as $property => $config) {
                    if (isset($access->$property) && $access->$property != 0) {
                        $portalAccess[] = array_merge($config, [
                            'value' => $access->$property,
                        ]);
                    }
                }
            }

            // Assign portal_access to the account object
            $account->portal_access = $portalAccess;

            // Check approver access
            $checkApproverAccess = ApproverList::checkApproverAccess();
            if ($checkApproverAccess) {
                $account->approver = $checkApproverAccess;
            }
        }

        return response()->json($account);
    }
}
