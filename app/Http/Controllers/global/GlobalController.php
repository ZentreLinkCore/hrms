<?php

namespace App\Http\Controllers\global;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GlobalController extends Controller
{
    public static function portalAccess(){
        $account = Account::where('id', Auth::id())->first();

        if (isset($account->role_access)) {
            $access = DB::table('accesstype')
            ->select('id',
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
    
    // For Search/Filtering
    public static function getFilterEmployees() {
        $employees = DB::table('vw_accounts_details')
                      ->select('id', 'empid', 'fullname')
                      ->where('id', '!=', 1)
                      ->get();

        $filterEmployees = [];
        if(!empty($employees)){
            foreach($employees as $emp){
                $filterEmployees[] = array(
                    'value'=>$emp->id,
                    'label'=>$emp->empid.' '.$emp->fullname
                );
            }
        }

        return $filterEmployees;
    }

    public static function getFilterEmpname() {
        $empname = DB::table('accounts')
                      ->select('id', DB::raw("CONCAT(fname, ' ', LEFT(mname, 1), '. ', lname) AS empname"))
                      ->where('id', '!=', 1)
                      ->get();

        $filterEmpname = [];
        if(!empty($empname)){
            foreach($empname as $empitem){
                $filterEmpname[] = array(
                    'value'=>$empitem->id,
                    'label'=>$empitem->empname
                );
            }
        }

        return $filterEmpname;
    }

    public static function getFilterPosition(){
        $position = DB::table('positions')->select('id', 'name')->get();

        $filterPosition = [];
        if(!empty($position)){
            foreach($position as $pos){
                $filterPosition[] = array(
                    'value' => $pos->id,
                    'label' => $pos->name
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
                    'label' => $unit->name
                );
            }
        }

        return $filterUnits;
    }

    public static function getFilterUnitType(){
        $unitypes = DB::table('unittype')->select('id', 'type')->get();

        $filterUnitTypes = [];
        if(!empty($unitypes)){
            foreach($unitypes as $unittype){
                $filterUnitTypes[] = array(
                    'value' => $unittype->id,
                    'label' => $unittype->type
                );
            }
        }

        return $filterUnitTypes;
    }

    public static function getFilterEmployeeStatus(){
        $empstat = DB::table('employee_status')->select('id', 'type')->get();

        $filterEmpstat = [];
        if(!empty($empstat)){
            foreach($empstat as $stat){
                $filterEmpstat[] = array(
                    'value' => $stat->id,
                    'label' => $stat->type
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
                    'label' => $lvl->type
                );
            }
        }

        return $filterJoblvl;
    }

    public static function getFilterShift(){
        $shift = DB::table('shift')->select('id', 'type')->get();

        $filterShift = [];
        if(!empty($shift)){
            foreach($shift as $type){
                $filterShift[] = array(
                    'value' => $type->id,
                    'label' => $type->type
                );
            }
        }

        return $filterShift;
    }

    public static function getFilterSite(){
        $site = DB::table('site')->select('id', 'name')->get();

        $filterSite = [];
        if(!empty($site)){
            foreach($site as $type){
                $filterSite[] = array(
                    'value' => $type->id,
                    'label' => $type->name
                );
            }
        }

        return $filterSite;
    }

    public static function getFilterNationality(){
        $nationality = DB::table('nationality')->select('id', 'name')->get();

        $filterNationality = [];
        if(!empty($nationality)){
            foreach($nationality as $type){
                $filterNationality[] = array(
                    'value' => $type->id,
                    'label' => $type->name
                );
            }
        }

        return $filterNationality;
    }

    public static function getFilterAccType(){
        $acctype = DB::table('accesstype')->select('id', 'type')->where('id', '!=', 1)->get();

        $FilterAccType = [];
        if(!empty($acctype)){
            foreach($acctype as $type){
                $FilterAccType[] = array(
                    'value' => $type->id,
                    'label' => $type->type
                );
            }
        }

        return $FilterAccType;
    }

    public static function getFilterPayGroup(){
        $paygrp = DB::table('paygroup')->select('id', 'group')->where('flags', '=', 1)->get();

        $filterPayGroup = [];
        if(!empty($paygrp)){
            foreach($paygrp as $grp){
                $filterPayGroup[] = array(
                    'value' => $grp->id,
                    'label' => $grp->group
                );
            }
        }

        return $filterPayGroup;
    }

    public static function getPreferencesMeasure(){
        $prefmeasure = DB::table('prefmeasure')->select('id', 'measure')->get();

        $filterPrefMeasure = [];
        if(!empty($prefmeasure)){
            foreach($prefmeasure as $pref){
                $filterPrefMeasure[] = array(
                    'value' => $pref->id,
                    'label' => $pref->measure
                );
            }
        }

        return $filterPrefMeasure;
    }
    
    public static function getAllowancesType(){
        $allowancetype = DB::table('allowances_type')->select('id', 'type')->get();

        $filterAllowanceType = [];
        if(!empty($allowancetype)){
            foreach($allowancetype as $type){
                $filterAllowanceType[] = array(
                    'value' => $type->id,
                    'label' => $type->type
                );
            }
        }

        return $filterAllowanceType;
    }
    
    public static function getLeavesType(){
        $leavestype = Leave::select('id', 'type')->get();

        $filterLeaveType = [];
        if(!empty($leavestype)){
            foreach($leavestype as $type){
                $filterLeaveType[] = array(
                    'value' => $type->id,
                    'label' => $type->type
                );
            }
        }

        return $filterLeaveType;
    }

    public static function getFilterCompanyIndustry(){
        $compindustry = DB::table('company_industry')->select('id', 'industry')->get();

        $filterCompIndustry = [];
        if(!empty($compindustry)){
            foreach($compindustry as $industry){
                $filterCompIndustry[] = array(
                    'value' => $industry->id,
                    'label' => $industry->industry
                );
            }
        }

        return $filterCompIndustry;
    }

    public static function getFilterChartofAccount(){
        $chartofaccount = DB::table('chartofaccounts')->select('id', 'desc')->where('status', '=', 1)->get();

        $filterChartofAccount = [];
        if(!empty($chartofaccount)){
            foreach($chartofaccount as $coa){
                $filterChartofAccount[] = array(
                    'value' => $coa->id,
                    'label' => $coa->desc
                );
            }
        }

        return $filterChartofAccount;
    }

    public static function getFilterSAPCodes(){
        $sapcode = DB::table('sapcodes')->select('id', 'desc')->get();

        $filterSAPCodes = [];
        if(!empty($sapcode)){
            foreach($sapcode as $sapc){
                $filterSAPCodes[] = array(
                    'value' => $sapc->id,
                    'label' => $sapc->desc
                );
            }
        }

        return $filterSAPCodes;
    }

    public static function getFilterTransClassCode(){
        $transclasscode = DB::table('transactionclass')->select('id', 'code')->get();

        $filterTransClassCode = [];
        if(!empty($transclasscode)){
            foreach($transclasscode as $tclasscode){
                $filterTransClassCode[] = array(
                    'value' => $tclasscode->id,
                    'label' => $tclasscode->code
                );
            }
        }

        return $filterTransClassCode;
    }

    public static function getFilterTransClassDesc(){
        $transclassdesc = DB::table('transactionclass')->select('id', 'desc')->where('status', '=', 1)->get();

        $filterTransClassDesc = [];
        if(!empty($transclassdesc)){
            foreach($transclassdesc as $tclassdesc){
                $filterTransClassDesc[] = array(
                    'value' => $tclassdesc->id,
                    'label' => $tclassdesc->desc
                );
            }
        }

        return $filterTransClassDesc;
    }

    public static function getFilterTransTypesCode(){
        $transtypescode = DB::table('transactiontype')
                        ->select('id', 'code', 'desc')
                        ->where('status', '=', 1)
                        ->get();

        $filterTransTypesCode = [];
        if(!empty($transtypescode)){
            foreach($transtypescode as $ttypescode){
                $filterTransTypesCode[] = array(
                    'value' => $ttypescode->id,
                    'label' => $ttypescode->code,
                    'name' => $ttypescode->desc
                );
            }
        }

        return $filterTransTypesCode;
    }

    public static function getFilterLoanType(){
        $loantypescode = DB::table('loantype')
                        ->select('id', 'code', 'desc')
                        ->where('status', '=', 1)
                        ->get();

        $filterLoanTypesCode = [];
        if(!empty($loantypescode)){
            foreach($loantypescode as $ltypescode){
                $filterLoanTypesCode[] = array(
                    'value' => $ltypescode->id,
                    'label' => $ltypescode->code,
                    'name' => $ltypescode->desc
                );
            }
        }

        return $filterLoanTypesCode;
    }

    public static function getFilterBankList(){
        $banklist = DB::table('banklist')
                        ->select('id', 'acronym', 'bank')
                        ->where('status', '=', 1)
                        ->get();

        $filterBankSetup = [];
        if(!empty($banklist)){
            foreach($banklist as $blist){
                $filterBankSetup[] = array(
                    'value' => $blist->id,
                    'label' => $blist->acronym,
                    'name' => $blist->bank
                );
            }
        }

        return $filterBankSetup;
    }

    // Insert Translogs
    public static function insertTransLog($module, $action, $oldvalue, $newvalue, $createdBy, $ipAddress) {
        DB::table('translog')->insert([
            'date' => Carbon::now()->toDateString(),
            'time' => Carbon::now()->toTimeString(),
            'module' => $module,
            'action' => $action,
            'oldvalue' => $oldvalue,
            'newvalue' => $newvalue,
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => null,
        ]);
    }
}
