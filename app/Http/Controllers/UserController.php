<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(){
        $user = DB::table('vw_users_details')->where('id', Auth::id())->first();

        if (isset($user->access_type_id)) {
            $access = DB::table('accesstype')
            ->select('id',
                     'employees_portal_access',
                     'manager_portal_access',
                     'hr_portal_access',
                     'tk_portal_access',
                     'payroll_portal_access',
                     'adm_portal_access')
            ->where('id', $user->access_type_id)
            ->first();

            $user->portal_access = [];

            if (isset($access->employees_portal_access) && $access->employees_portal_access != 0) {
                $user->portal_access['employees_portal_access'] = $access->employees_portal_access;
            }
            if (isset($access->manager_portal_access) && $access->manager_portal_access != 0) {
                $user->portal_access['manager_portal_access'] = $access->manager_portal_access;
            }
            if (isset($access->hr_portal_access) && $access->hr_portal_access != 0) {
                $user->portal_access['hr_portal_access'] = $access->hr_portal_access;
            }
            if (isset($access->tk_portal_access) && $access->tk_portal_access != 0) {
                $user->portal_access['tk_portal_access'] = $access->tk_portal_access;
            }
            if (isset($access->payroll_portal_access) && $access->payroll_portal_access != 0) {
                $user->portal_access['payroll_portal_access'] = $access->payroll_portal_access;
            }
            if (isset($access->adm_portal_access) && $access->adm_portal_access != 0) {
                $user->portal_access['adm_portal_access'] = $access->adm_portal_access;
            }
        }

        return response()->json($user);
    }
}
