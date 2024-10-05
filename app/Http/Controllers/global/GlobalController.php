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

    
    // For Search/Filtering
    public static function getEmployeeNames() {
        $employees = DB::table('users')
            ->select('id', 'empid', 'lname', 'fname', DB::raw('LEFT(mname, 1) AS mname'), DB::raw("IFNULL(suffix, '') AS suffix"))
            ->get();

        $employeeNames = $employees->map(function ($employee) {
            return [
                'value' => $employee->id,
                'label' => $employee->lname . ', ' . $employee->fname . ' ' . $employee->mname . '.',
            ];
        })->all();

        return response()->json([
            'employeeNames' => $employeeNames,
        ], 200);
    }

    public static function getPosition() {
        $positions = DB::table('positions')
            ->get();

        $positions = $positions->map(function ($position) {
            return [
                'value' => $position->id,
                'label' => $position->name,
            ];
        })->all();

        return response()->json([
            'position' => $positions,
        ], 200);
    }

    public static function getClassification() {
        $classification = DB::table('units')
            ->get();

        $classification = $classification->map(function ($classification) {
            return [
                'value' => $classification->id,
                'label' => $classification->name,
            ];
        })->all();

        return response()->json([
            'classification' => $classification,
        ], 200);
    }

    public static function getJoblvl() {
        $joblvl = DB::table('joblvl')
            ->get();

        $joblvl = $joblvl->map(function ($jo) {
            return [
                'value' => $jo->id,
                'label' => $jo->type,
            ];
        })->all();

        return response()->json([
            'joblvl' => $joblvl,
        ], 200);
    }

    public static function getEmpStat() {
        $employeestatus = DB::table('employee_status')
            ->get();

        $employeestatus = $employeestatus->map(function ($empstat) {
            return [
                'value' => $empstat->id,
                'label' => $empstat->type,
            ];
        })->all();

        return response()->json([
            'employeeStatus' => $employeestatus,
        ], 200);
    }
}
