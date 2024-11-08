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
        $employees = DB::table('vw_users_details')
                      ->select('id', 'empid', 'fullname')
                      ->where('id', '!=', 1)
                      ->get();

        $filterEmployees = [];
        if(!empty($employees)){
            foreach($employees as $emp){
                $filterEmployees[$emp->id] = $emp->empid.' '.$emp->fullname;
            }
        }

        return $filterEmployees;
    }

    public static function getFilterEmpname() {
        $empname = DB::table('users')
                      ->select('id', DB::raw("CONCAT(fname, ' ', LEFT(mname, 1), '. ', lname) AS empname"))
                      ->where('id', '!=', 1)
                      ->get();

        $filterEmpname = [];
        if(!empty($empname)){
            foreach($empname as $empitem){
                $filterEmpname[$empitem->id] = $empitem->empname;
            }
        }

        return $filterEmpname;
    }

    public static function getFilterResignee() {
        $resignee = DB::table('vw_users_details')->select('id', 'empid', 'fullname')->where('status', 3)->get();

        $filterResignee = [];
        if(!empty($resignee)){
            foreach($resignee as $emp){
                $filterResignee[$emp->id] = $emp->empid.' '.$emp->fullname;
            }
        }

        return $filterResignee;
    }

    public static function getFilterPosition(){
        $position = DB::table('positions')->select('id', 'name')->get();

        $filterPosition = [];
        if(!empty($position)){
            foreach($position as $pos){
                $filterPosition[$pos->id] = $pos->name;
            }
        }

        return $filterPosition;
    }

    public static function getFilterUnits(){
        $units = DB::table('units')->select('id', 'name')->where('id', '<>', 1)->get();

        $filterUnits = [];
        if(!empty($units)){
            foreach($units as $unit){
                $filterUnits[$unit->id] = $unit->name;
            }
        }

        return $filterUnits;
    }

    public static function getFilterUnitType(){
        $unitypes = DB::table('unittype')->select('id', 'type')->get();

        $filterUnitTypes = [];
        if(!empty($unitypes)){
            foreach($unitypes as $unittype){
                $filterUnitTypes[$unittype->id] = $unittype->type;
            }
        }

        return $filterUnitTypes;
    }

    public static function getFilterEmployeeStatus(){
        $empstat = DB::table('employee_status')->select('id', 'type')->get();

        $filterEmpstat = [];
        if(!empty($empstat)){
            foreach($empstat as $stat){
                $filterEmpstat[$stat->id] = $stat->type;
            }
        }

        return $filterEmpstat;
    }

    public static function getFilterJoblvl(){
        $joblvl = DB::table('joblvl')->select('id', 'type')->get();

        $filterJoblvl = [];
        if(!empty($joblvl)){
            foreach($joblvl as $lvl){
                $filterJoblvl[$lvl->id] = $lvl->type;
            }
        }

        return $filterJoblvl;
    }

    public static function getFilterShift(){
        $shift = DB::table('shift')->select('id', 'type')->get();

        $filterShift = [];
        if(!empty($shift)){
            foreach($shift as $type){
                $filterShift[$type->id] = $type->type;
            }
        }

        return $filterShift;
    }

    public static function getFilterSite(){
        $site = DB::table('site')->select('id', 'name')->get();

        $filterSite = [];
        if(!empty($site)){
            foreach($site as $type){
                $filterSite[$type->id] = $type->name;
            }
        }

        return $filterSite;
    }

    public static function getFilterNationality(){
        $nationality = DB::table('nationality')->select('id', 'name')->get();

        $filterNationality = [];
        if(!empty($nationality)){
            foreach($nationality as $type){
                $filterNationality[$type->id] = $type->name;
            }
        }

        return $filterNationality;
    }

    public static function getFilterAccType(){
        $acctype = DB::table('accesstype')->select('id', 'type')->where('id', '!=', 1)->get();

        $FilterAccType = [];
        if(!empty($acctype)){
            foreach($acctype as $type){
                $FilterAccType[$type->id] = $type->type;
            }
        }

        return $FilterAccType;
    }

    public static function getFilterPayGroup(){
        $paygrp = DB::table('paygroup')->select('id', 'group')->get();

        $filterPayGroup = [];
        if(!empty($paygrp)){
            foreach($paygrp as $grp){
                $filterPayGroup[$grp->id] = $grp->group;
            }
        }

        return $filterPayGroup;
    }

    public static function getPreferencesMeasure(){
        $prefmeasure = DB::table('prefmeasure')->select('id', 'measure')->get();

        $filterPrefMeasure = [];
        if(!empty($prefmeasure)){
            foreach($prefmeasure as $pref){
                $filterPrefMeasure[$pref->id] = $pref->measure;
            }
        }

        return $filterPrefMeasure;
    }
}
