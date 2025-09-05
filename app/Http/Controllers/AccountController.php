<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\ApproverList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function index(){
        $account = DB::table('vw_accounts_details')->where('id', Auth::id())->first();

        if (isset($account->access_type_id)) {
            $access = DB::table('accesstype')
            ->select('id',
                     'employees_portal_access',
                     'manager_portal_access',
                     'hr_portal_access',
                     'tk_portal_access',
                     'payroll_portal_access',
                     'adm_portal_access')
            ->where('id', $account->access_type_id)
            ->first();

            $account->portal_access = [];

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

            foreach ($portalMap as $property => $config) {
                if (isset($access->$property) && $access->$property != 0) {
                    $account->portal_access[] = array_merge($config, [
                        'value' => $access->$property,
                    ]);
                }
            }
            
            $checkApproverAccess = ApproverList::checkApproverAccess();
            
            if(isset($checkApproverAccess) && $checkApproverAccess == true){
                $account->approver = $checkApproverAccess;
            }
            
        }

        return response()->json($account, 200, [], JSON_NUMERIC_CHECK);
    }
}
