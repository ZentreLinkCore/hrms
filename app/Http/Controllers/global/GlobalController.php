<?php

namespace App\Http\Controllers\global;

use App\Models\Account;
use App\Models\AccessType;
use Illuminate\Http\Request;
use App\Models\AccountDetailVW;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Domain\Handlers\HandleGlobal;

class GlobalController extends Controller
{
    public static function portalAccess(){
        $account = Account::where('id', Auth::id())->first();

        if (isset($account->role_access)) {
            $access = AccessType::select('id',
                     'employees_portal_access',
                     'manager_portal_access',
                     'hr_portal_access',
                     'tk_portal_access',
                     'payroll_portal_access',
                     'adm_portal_access',
                     DB::raw('(SELECT MAX(id) FROM accesstype) AS last_id'))
            ->where('id', $account->role_access)
            ->first();
        };

        $portal_access = [];

        if (isset($access->last_id)) {
            $portal_access['last_access_id'] = $access->last_id;
        }
        if (isset($access->employees_portal_access) && $access->employees_portal_access != 0) {
            $portal_access['employees_portal_access'] = $access->employees_portal_access;
        }
        if (isset($access->manager_portal_access) && $access->manager_portal_access != 0) {
            $portal_access['manager_portal_access'] = $access->manager_portal_access;
        }
        if (isset($access->hr_portal_access) && $access->hr_portal_access != 0) {
            $portal_access['hr_portal_access'] = $access->hr_portal_access;
        }
        if (isset($access->tk_portal_access) && $access->tk_portal_access != 0) {
            $portal_access['tk_portal_access'] = $access->tk_portal_access;
        }
        if (isset($access->payroll_portal_access) && $access->payroll_portal_access != 0) {
            $portal_access['payroll_portal_access'] = $access->payroll_portal_access;
        }
        if (isset($access->adm_portal_access) && $access->adm_portal_access != 0) {
            $portal_access['adm_portal_access'] = $access->adm_portal_access;
        }

        return response()->json($portal_access);
    }
    
    public function employees() {
        $employees = AccountDetailVW::leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.fname',
                'vw_accounts_details.lname',
                'vw_accounts_details.mname',
                'vw_accounts_details.profile',
                'vw_accounts_details.pos_id',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.status',
                'employee_status.type as employee_type'
            )->get();
        
        return response()->json([
            'employees' => $employees,
            'count' => count($employees)
        ]);
    }
}
