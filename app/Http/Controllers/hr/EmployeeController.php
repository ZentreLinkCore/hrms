<?php

namespace App\Http\Controllers\hr;

use App\Models\Unit;
use App\Models\Account;
use App\Models\PayPeriod;
use App\Models\AccountJob;
use Illuminate\Http\Request;
use App\Models\WorkExperience;
use Illuminate\Validation\Rule;
use App\Models\SchoolBackground;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\global\GlobalController;
use App\Models\SalaryHistory;
use Spatie\Backup\Events\DumpingDatabase;

class EmployeeController extends Controller
{
    public function index(Request $request){
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('unit');

        $accesstype = !empty($request->input('accesstype')) ? $request->input('accesstype') : 1;

        $query = DB::table('vw_accounts_details')
                  ->select('access_type', 'profile', 'empid', 'fullname', 'email', 'pos_id', 'contact_number', 'gender', 'status')
                  ->where('id', '!=', 1)
                  ->where('status', $accesstype);

        if (isset($id)) {
            $query->where('id', $id);
        }
        if (isset($position)) {
            $query->where('pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('unit_id', $unit);
        }

        $employees = $query->paginate(20);
        
        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        foreach ($employees as $employee) {
            if (isset($employee->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($employee->pos_id, $values);
                $employee->position = $filter['positions'][$index]['label'];
            }

            if ($employee->status === 1) {
                $employee->status = 'active';
            } elseif ($employee->status === 2) {
                $employee->status = 'inactive';
            } else {
                $employee->status = 'resign';
            }
        }
                
        return response()->json([
            'list' => $employees->total(),
            'employees' => $employees,
            'filter' => $filter,
        ], 200);
    }

    public function getEmployeeDetails(Request $request){
        $employee = DB::table('vw_accounts_details')->where('empid', $request->empid)->first();
        
        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        if (!empty($employee->status) && $employee->status === 1) {
            $employee->status_str = 'active';
        } elseif (!empty($employee->status) && $employee->status === 2) {
            $employee->status_str = 'inactive';
        } else {
            $employee->status_str = 'resign';
        }

        if(!empty($employee->salary)){
            $employee->salary = substr(Hash::make($employee->salary), 0, 10);
        }

        if(isset($employee->id)){
            $background['experience'] = WorkExperience::experience($employee->id);
            $background['education'] = SchoolBackground::education($employee->id);
        }

        // Filter
        $positions = GlobalController::getFilterPosition();
        $classifications = GlobalController::getFilterUnits();
        $empstatus = GlobalController::getFilterEmployeeStatus();
        $joblvl = GlobalController::getFilterJoblvl();
        $wshift = GlobalController::getFilterShift();
        $site = GlobalController::getFilterSite();
        $nationality = GlobalController::getFilterNationality();
        $acctype = GlobalController::getFilterAccType();
        $paygrp = GlobalController::getFilterPayGroup();
        $laborTypes = config('const.labor_type');
        $shiftTypes = config('const.shift_type');
        $bankTypes = config('const.bank_type');
        $paytypes = config('const.paytype');
        $govtypes = config('const.govtype');

        $unit = Unit::head($employee->unit_id);

        if(isset($employee->site)){
            $employee->site_info = DB::table('vw_site')->where('id', $employee->site)->first();
        }
        
        if(isset($unit->head)){
            $employee->head = $unit->head;
        }

        if (isset($employee->pos_id)) {
            $values = array_column($positions, 'value');
            $index = array_search($employee->pos_id, $values);
            $employee->position = $positions[$index]['label'];
        }

        if (isset($employee->unit_id)) {
            $values = array_column($classifications, 'value');
            $index = array_search($employee->unit_id, $values);
            $employee->unit = $classifications[$index]['label'];
        }

        if (isset($employee->emptype_id)) {
            $values = array_column($empstatus, 'value');
            $index = array_search($employee->emptype_id, $values);
            $employee->emptype = $empstatus[$index]['label'];
        }

        if (isset($employee->idlvl)) {
            $values = array_column($joblvl, 'value');
            $index = array_search($employee->idlvl, $values);
            $employee->joblvltype = $joblvl[$index]['label'];
        }

        if (isset($employee->laborid)) {
            $values = array_column($laborTypes, 'value');
            $index = array_search($employee->laborid, $values);
            $employee->labortype = $laborTypes[$index]['label'];
        }

        if (isset($employee->bankid)) {
            $values = array_column($bankTypes, 'value');
            $index = array_search($employee->bankid, $values);
            $employee->banktype = $bankTypes[$index]['label'];
        }

        if (isset($employee->wshift_id)) {
            $values = array_column($wshift, 'value');
            $index = array_search($employee->wshift_id, $values);
            $employee->wshift = $wshift[$index]['label'];
        }

        if ($employee->wshifttype_id) {
            $values = array_column($shiftTypes, 'value');
            $index = array_search($employee->wshifttype_id, $values);
            $employee->wshifttype = $shiftTypes[$index]['label'];
        }

        if (isset($employee->nationality)) {
            $values = array_column($nationality, 'value');
            $index = array_search($employee->nationality, $values);
            $employee->nationality_name = $nationality[$index]['label'];
        }

        if (isset($employee->idpaygrp)) {
            $values = array_column($paygrp, 'value');
            $index = array_search($employee->idpaygrp, $values);
            $employee->paygrp = $paygrp[$index]['label'];
        }
        
        if (isset($employee->idbasicpay)) {
            $values = array_column($paytypes, 'value');
            $index = array_search($employee->idbasicpay, $values);
            $employee->basicpay = $paytypes[$index]['label'];
        }
        
        if (isset($employee->idabsences)) {
            $values = array_column($paytypes, 'value');
            $index = array_search($employee->idabsences, $values);
            $employee->absences = $paytypes[$index]['label'];
        }
        
        if (isset($employee->idlates)) {
            $values = array_column($paytypes, 'value');
            $index = array_search($employee->idlates, $values);
            $employee->lates = $paytypes[$index]['label'];
        }
        
        if (isset($employee->idundertime)) {
            $values = array_column($paytypes, 'value');
            $index = array_search($employee->idundertime, $values);
            $employee->undertime = $paytypes[$index]['label'];
        }
        
        if (isset($employee->sss_type_id)) {
            $values = array_column($govtypes, 'value');
            $index = array_search($employee->sss_type_id, $values);
            $employee->sss_type = $govtypes[$index]['label'];
        }
        
        if (isset($employee->ibig_type_id)) {
            $values = array_column($govtypes, 'value');
            $index = array_search($employee->ibig_type_id, $values);
            $employee->ibig_type = $govtypes[$index]['label'];
        }
        
        if (isset($employee->philhealth_type_id)) {
            $values = array_column($govtypes, 'value');
            $index = array_search($employee->philhealth_type_id, $values);
            $employee->philhealth_type = $govtypes[$index]['label'];
        }
        
        $employee->sss_type_arr = $employee->sss_period_type !== 'null' ? json_decode($employee->sss_period_type) : [];
        if(!empty($employee->sss_type_arr) && is_array($employee->sss_type_arr)){
            $sss_period_type = [];
            if (in_array(1, $employee->sss_type_arr)) {
                $sss_period_type[] = '1st half';
            }
            if (in_array(2, $employee->sss_type_arr)) {
                $sss_period_type[] = '2nd half';
            }

            $employee->sss_period_type = implode(' and ', $sss_period_type);
        }

        $employee->ibig_type_arr = $employee->ibig_period_type !== 'null' ? json_decode($employee->ibig_period_type) : [];
        if(!empty($employee->ibig_type_arr) && is_array($employee->ibig_type_arr)){
            $ibig_period_type = [];
            if (in_array(1, $employee->ibig_type_arr)) {
                $ibig_period_type[] = '1st half';
            }
            if (in_array(2, $employee->ibig_type_arr)) {
                $ibig_period_type[] = '2nd half';
            }

            $employee->ibig_period_type = implode(' and ', $ibig_period_type);
        }

        $employee->philhealth_type_arr = $employee->philhealth_period_type !== 'null' ? json_decode($employee->philhealth_period_type) : [];
        if(!empty($employee->philhealth_type_arr) && is_array($employee->philhealth_type_arr)){
            $philhealth_period_type = [];
            if (in_array(1, $employee->philhealth_type_arr)) {
                $philhealth_period_type[] = '1st half';
            }
            if (in_array(2, $employee->philhealth_type_arr)) {
                $philhealth_period_type[] = '2nd half';
            }

            $employee->philhealth_period_type = implode(' and ', $philhealth_period_type);
        }

        $employee->internal_revenue_type_arr = $employee->internal_revenue_period_type !== 'null' ? json_decode($employee->internal_revenue_period_type) : [];
        if(!empty($employee->internal_revenue_type_arr) && is_array($employee->internal_revenue_type_arr)){
            $internal_revenue_period_type = [];
            if (in_array(1, $employee->internal_revenue_type_arr)) {
                $internal_revenue_period_type[] = '1st half';
            }
            if (in_array(2, $employee->internal_revenue_type_arr)) {
                $internal_revenue_period_type[] = '2nd half';
            }

            $employee->internal_revenue_period_type = implode(' and ', $internal_revenue_period_type);
        }
        
        $employee->remaining_period = PayPeriod::whereRaw("status = 0 AND year_end = '2024'")->count();
        
        $options = array(
            'position' => $positions,
            'classification' => $classifications,
            'empstat' => $empstatus,
            'joblvl' => $joblvl,
            'wshift' => $wshift,
            'shifttype' => $shiftTypes,
            'labortypes' => $laborTypes,
            'site' => $site,
            'nationality' => $nationality,
            'acctype' => $acctype,
            'paygrp' => $paygrp,
            'banktypes' => $bankTypes,
            'paytypes' => $paytypes,
            'govtypes' => $govtypes,
        );

        return response()->json([
            'employee' => $employee,
            'options' => !empty($options) ? $options : [], 
            'background' => $background
        ]);
    }

    public function getEmployeeMasterlist(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('unit');
        $joblvl = $request->input('joblvl');
        $empstat = $request->input('empstat');
        $emptype = $request->input('emptype');
        $entries = $request->input('entries', 10);

        $query = DB::table('vw_accounts_details')
                ->select('empid', 'lname', 'fname', 'mname', 'contact_number', 'status', 'idlvl', 'gender', 'pos_id', 'hire_date', 'regular_date',
                        'separation_date', 'unit_id', 'years_of_service', 'tin_no', 'sss_no', 'philhealth_no', 'hdmf_no', 'bank_acc_no', 'emptype_id', 'status')
                ->where('id', '!=', 1)
                ->orderBy('fullname', 'asc');

        if (isset($id)) {
            $query->where('id', $id);
        }
        if (isset($position)) {
            $query->where('pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('unit_id', $unit);
        }
        if (isset($joblvl)) {
            $query->where('idlvl', $joblvl);
        }
        if (isset($empstat)) {
            $query->where('status', $empstat);
        }
        if (isset($emptype)) {
            $query->where('emptype_id', $emptype);
        }

        $empmasterlists = $query->paginate($entries);

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['joblvl'] = GlobalController::getFilterJoblvl();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['emptype'] = GlobalController::getFilterEmployeeStatus();

        foreach ($empmasterlists as $masterlists) {
            if (isset($masterlists->idlvl)) {
                $values = array_column($filter['joblvl'], 'value');
                $index = array_search($masterlists->idlvl, $values);
                $masterlists->joblvl = $filter['joblvl'][$index]['label'];
            }
            if (isset($masterlists->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($masterlists->pos_id, $values);
                $masterlists->position = $filter['positions'][$index]['label'];

            }
            if (isset($masterlists->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($masterlists->unit_id, $values);
                $masterlists->unit = $filter['units'][$index]['label'];
            }
            if (isset($masterlists->emptype_id)) {
                $values = array_column($filter['emptype'], 'value');
                $index = array_search($masterlists->emptype_id, $values);
                $masterlists->emp_stat = $filter['emptype'][$index]['label'];
            }

            if ($masterlists->status == 1) {
                $masterlists->acct_stat = 'Active';
            } elseif ($masterlists->status == 2) {
                $masterlists->acct_stat = 'Inactive';
            } else {
                $masterlists->acct_stat = 'Resigned';
            }
        }
    
        return response()->json([
            'list' => $empmasterlists->total(),
            'empmasterlists' => $empmasterlists,
            'filter' => $filter,
        ], 200);
    }

    public function getHead(Request $request){
        $head = Unit::selectRaw("CONCAT(accounts.fname, ' ', accounts.lname) as head")
                    ->leftJoin('accounts', 'units.idhead', '=', 'accounts.id')
                    ->where('units.id', $request->id)
                    ->first();
        return response()->json($head);
    }

    public function site(Request $request){
        $site = DB::table('vw_site')->where('id', $request->id)->first();
        return response()->json($site);
    }

    public function updateProfile(Request $request){
        $request->validate([
            'empid' => 'required|string',
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            $empid = $request->empid;

            $file = $request->file('profile_image');

            $path = 'assets/images/profile/';

            $filename = $empid . '.' . $file->getClientOriginalExtension();

            $file->move(public_path($path), $filename);

            $account = Account::where('empid', $empid)->first();

            if ($account) {
                $account->pic = $filename;
                $account->save();
                
                return response()->json(['success' => true, 'filename' => $filename], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Employee not found'], 404);
            }
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }

    public function updateEmployee(Request $request){
        if(isset($request->status) && $request->status == 3){
           $status = Account::where('id', $request->id)->update(['status' => $request->status]);
           if($status){
                AccountJob::where('idacct', $request->id)->update(['sdate' => $request->sdate]);
           }
        }

        if($request->currentTab === 'personal'){
            $validator = Validator::make($request->all(), [
                'email' => ['required', 'email', Rule::unique('accounts', 'email')->ignore($request->id),],
                'empid' => ['required', 'string', Rule::unique('accounts', 'empid')->ignore($request->id),],
            ]);

            if($validator->fails()){
                return response()->json([
                    'validation_errors'=>$validator->messages(),
                ], 422);
            }else{
                Account::where('id', $request->id)->update(
                    [
                        'empid' => $request->empid, 
                        'fname' => $request->fname, 
                        'lname' => $request->lname,
                        'mname' => $request->mname,
                        'suffix' => $request->suffix,
                        'nickname' => $request->nickname,
                        'salutation' => $request->salutation,
                        'gender' => $request->gender,
                        'bdate' => $request->bdate,
                        'birth_place' => $request->birth_place,
                        'civil_status' => $request->civil_status,
                        'dependents' => $request->dependents,
                        'spouse' => $request->spouse,
                        'nationality' => $request->nationality,
                        'religion' => $request->religion,
                        'bloodtype' => $request->bloodtype,
                        'height_ft' => $request->height_ft,
                        'height_inch' => $request->height_inch,
                        'weight' => $request->weight,
                        'addr_street' => $request->addr_street,
                        'addr_area' => $request->addr_area,
                        'addr_city' => $request->addr_city,
                        'addr_prov' => $request->addr_prov,
                        'addr_code' => $request->addr_code,
                        'addr_flag' => $request->addr_flag,
                        'per_street' => $request->addr_flag ? $request->addr_street : $request->per_street,
                        'per_area' => $request->addr_flag ? $request->addr_area : $request->per_area,
                        'per_city' => $request->addr_flag ? $request->addr_city : $request->per_city,
                        'per_prov' => $request->addr_flag ? $request->addr_prov : $request->per_prov,
                        'per_code' => $request->addr_flag ? $request->addr_code : $request->per_code,
                        'email' => $request->email,
                        'cnumber' => $request->contact_number,
                        'emergency_number' => $request->emergency_number,
                        'emergency_name' => $request->emergency_name,
                        'status' => $request->status,
                        'role_access' => $request->access_type_id,
                    ]
                );

                if($request->status !== 3){
                    AccountJob::where('idacct', $request->id)->update(['sdate' => null]);
                }
            }
        }

        if($request->currentTab === 'assignment'){
            AccountJob::where('idacct', $request->id)->update(
                [
                    'unitid' => $request->unit_id,
                    'posid' => $request->pos_id,
                    'empstat' => $request->emptype_id,
                    'joblvlid' => $request->idlvl,
                    'wshift' => $request->wshift_id,
                    'laborid' => $request->laborid,
                    'wshifttype' => $request->wshifttype_id,
                    'hdate' => $request->hire_date,
                    'rdate' => $request->regular_date,
                    'sdate' => $request->separation_date,
                    'site' => $request->site,
                ]
            );
        }

        if($request->currentTab === 'id_numbers'){
            Account::where('id', $request->id)->update(
                [
                    'tin'               => $request->tin_no,
                    'sss'               => $request->sss_no,
                    'philhealth'        => $request->philhealth_no,
                    'pag_ibig'          => $request->hdmf_no,
                    'tin_date'          => $request->tin_date,
                    'sss_date'          => $request->sss_date,
                    'philhealth_date'   => $request->philhealth_date,
                    'pag_ibig_date'     => $request->pag_ibig_date,
                    'bankid'            => $request->bankid,
                    'bank_account'      => $request->bank_acc_no,
                    'passport'          => $request->passport,
                    'driver_licence'    => $request->driver_licence,
                    'prc_licence'       => $request->prc_licence,
                ]
            );
        }
        
        if($request->currentTab === 'compensation'){
            $checkCurrentSalary = AccountJob::select('salary')->where('idacct', $request->id)->first();
            
           if($checkCurrentSalary->salary !== $request->salary && $request->salary !== '••••••••••'){
                $lastInsertedId = DB::table('salary_history')->insertGetId([
                    'idacct' => $request->id,
                    'amount' => $request->salary,
                    'effective_date' => $request->salary_effective_date,
                    'status' => 1,
                ]);
                if($lastInsertedId){
                    DB::table('salary_history')->whereRaw("idacct = {$request->id} AND id <> {$lastInsertedId}")->update(
                        [
                            'status' => 0,                        
                        ]
                    );
                }
           }
            
            AccountJob::where('idacct', $request->id)->update(
                [
                    'salary' => $request->salary !== '••••••••••' ? $request->salary : $checkCurrentSalary->salary,
                    'paygrpid' => $request->idpaygrp,
                    'sc_stat' => $request->sc_stat,
                    'cba' => $request->cba,
                    'payrelease' => $request->payrelease,
                    'basicpay' => $request->idbasicpay,
                    'absences' => $request->idabsences,
                    'lates' => $request->idlates,
                    'undertime' => $request->idundertime,
                    'sss_type' => $request->sss_type_id,
                    'ibig_type' => $request->ibig_type_id,
                    'internal_revenue' => $request->internal_revenue,
                    'philhealth_type' => $request->philhealth_type_id,
                    'sss_period_type' => json_encode($request->sss_type_arr),
                    'ibig_period_type' => json_encode($request->ibig_type_arr),
                    'philhealth_period_type' => json_encode($request->philhealth_type_arr),
                    'internal_revenue_period_type' => json_encode($request->internal_revenue_type_arr),
                    'sss_amount' => $request->sss_amount,
                    'ibig_amount' => $request->ibig_amount,
                    'philhealth_amount' => $request->philhealth_amount,
                    'prev_employeer' => $request->prev_employeer,
                ]
            );
        }

        return response()->json([
            'status' => 200,
            'tab' => $request->currentTab,
            'message' => 'Upadated Successfully',
        ], 200);
    }

    public function showSalary(Request $request){
        $account = AccountJob::select('salary')->where('idacct', $request->idacct)->first();

        if (empty($account->salary)) {
            return response()->json([
                'status' => 422,
                'message' => 'Salary is empty',
            ], 422);
        }

        $hashedSalary = Hash::make('admin123');
        if(isset($account->salary) && !Hash::check($request->password, $hashedSalary)) {
            $response = response()->json([
                'message' => 'Unauthorized Access',
            ], 422);
        }else{
            $response = response()->json([
                'salary' => $account->salary,
                'message' => 'Access granted.',
            ], 200);
        }

        return $response;
    }

    public function deleteBackground(Request $request){
        $response = response()->json([
            'status' => 422,
            'message' => 'Item not found',
        ], 422);

        if(!empty($request->type) && isset($request->ids)){
            if($request->type == 'education'){
                SchoolBackground::where('id', $request->ids)->delete();
            }
            if($request->type == 'experience'){
                WorkExperience::where('id', $request->ids)->delete();
            }


            $response = response()->json([
                'status' => 200,
                'message' => 'Deleted Successfully',
            ], 200);

        }

        return $response;
    }
    
    public function submitEducation(Request $request){
        
        $response = response()->json([
            'message'=> 'Request data is empty',
        ], 422);

        if(is_array($request->data)){
            foreach ($request->data as $item) {
                if (isset($item['id'])) {      
                    SchoolBackground::where('id', $item['id'])->update([
                        'from' => $item['from'],
                        'to' => $item['to'],
                        'lvl' => $item['lvl'],
                        'school' => $item['school']
                    ]);
                } else {
                    SchoolBackground::create([
                        'idacct'=>$request->idacct,
                        'from'=>$item['from'],
                        'to'=>$item['to'],
                        'lvl'=>$item['lvl'],
                        'school'=>$item['school']
                    ]);
                }
            }   
            
             $response = response()->json([
                'message'=> 'Your data has been saved successfully',
            ], 200);
        }

        
        return $response;
    }

    public function submitExperience(Request $request){
        
        $response = response()->json([
            'message'=> 'Request data is empty',
        ], 422);

        if(is_array($request->data)){
            foreach ($request->data as $item) {
                if (isset($item['id'])) {      
                    WorkExperience::where('id', $item['id'])->update([
                        'from' => $item['from'],
                        'to' => $item['to'],
                        'company' => $item['company'],
                        'address' => $item['address'],
                        'position' => $item['position'],
                    ]);
                } else {
                    WorkExperience::create([
                        'idacct'=>$request->idacct,
                        'from'=>$item['from'],
                        'to'=>$item['to'],
                        'company'=>$item['company'],
                        'address' => $item['address'],
                        'position' => $item['position'],
                    ]);
                }
            }   
            
             $response = response()->json([
                'message'=> 'Your data has been saved successfully',
            ], 200);
        }

        
        return $response;
    }
}
