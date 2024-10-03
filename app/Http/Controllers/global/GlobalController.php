<?php

namespace App\Http\Controllers\global;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GlobalController extends Controller
{
    public static function portalAccess(){
        $user = User::where('id', Auth::id())->first();

        if (isset($user->role_access)) {
            $access = DB::table('accesstype')
            ->select('id',
                     'employees_portal_access',
                     'manager_portal_access',
                     'hr_portal_access',
                     'tk_portal_access',
                     'payroll_portal_access',
                     'adm_portal_access',
                     DB::raw('(SELECT MAX(id) FROM accesstype) AS last_id'))
            ->where('id', $user->role_access)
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

    public static function position(){
        $position = DB::table('positions')->get();
        return !empty($position) ? $position : [];
    }

    public static function classification(){
        $classification = DB::table('units')->get();
        return !empty($classification) ? $classification : [];
    }
}
