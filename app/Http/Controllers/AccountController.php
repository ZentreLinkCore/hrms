<?php

namespace App\Http\Controllers;

use App\Models\Account;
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

            if (isset($access->employees_portal_access) && $access->employees_portal_access != 0) {
                $account->portal_access['employees_portal_access'] = $access->employees_portal_access;
            }
            if (isset($access->manager_portal_access) && $access->manager_portal_access != 0) {
                $account->portal_access['manager_portal_access'] = $access->manager_portal_access;
            }
            if (isset($access->hr_portal_access) && $access->hr_portal_access != 0) {
                $account->portal_access['hr_portal_access'] = $access->hr_portal_access;
            }
            if (isset($access->tk_portal_access) && $access->tk_portal_access != 0) {
                $account->portal_access['tk_portal_access'] = $access->tk_portal_access;
            }
            if (isset($access->payroll_portal_access) && $access->payroll_portal_access != 0) {
                $account->portal_access['payroll_portal_access'] = $access->payroll_portal_access;
            }
            if (isset($access->adm_portal_access) && $access->adm_portal_access != 0) {
                $account->portal_access['adm_portal_access'] = $access->adm_portal_access;
            }
        }

        return response()->json($account);
    }
}
