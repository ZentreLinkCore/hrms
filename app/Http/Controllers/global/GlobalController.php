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
    
    // For Search/Filtering
    public static function getFilterEmployees() {
        $employees = DB::table('vw_users_details')->select('id', 'empid', 'fullname')->get();

        $filterEmployees = [];
        if(!empty($employees)){
            foreach($employees as $emp){
                $filterEmployees[] = array(
                    'value' => $emp->empid,
                    'label' => $emp->empid.' '.$emp->fullname,
                );
            }
        }

        return $filterEmployees;
    }

    public static function getFilterPosition(){
        $position = DB::table('positions')->select('id', 'name')->get();

        $filterPosition = [];
        if(!empty($position)){
            foreach($position as $pos){
                $filterPosition[] = array(
                    'value' => $pos->id,
                    'label' => $pos->name,
                );
            }
        }

        return $filterPosition;
    }

    public static function getFilterUnits(){
        $units = DB::table('units')->select('id', 'name')->where('id', '<>', 1)->get();

        $filterUnits = [];
        if(!empty($units)){
            foreach($units as $unit){
                $filterUnits[] = array(
                    'value' => $unit->id,
                    'label' => $unit->name,
                );
            }
        }

        return $filterUnits;
    }

    public static function getFilterEmployeeStatus(){
        $empstat = DB::table('employee_status')->select('id', 'type')->get();

        $filterEmpstat = [];
        if(!empty($empstat)){
            foreach($empstat as $stat){
                $filterEmpstat[] = array(
                    'value' => $stat->id,
                    'label' => $stat->type,
                );
            }
        }

        return $filterEmpstat;
    }

    public static function getFilterJoblvl(){
        $joblvl = DB::table('joblvl')->select('id', 'type')->get();

        $filterJoblvl = [];
        if(!empty($joblvl)){
            foreach($joblvl as $lvl){
                $filterJoblvl[] = array(
                    'value' => $lvl->id,
                    'label' => $lvl->type,
                );
            }
        }

        return $filterJoblvl;
    }
}
