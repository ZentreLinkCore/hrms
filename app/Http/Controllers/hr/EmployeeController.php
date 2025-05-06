<?php

namespace App\Http\Controllers\hr;

use App\Models\Unit;
use App\Models\Leave;
use App\Models\Account;
use App\Models\Allowance;
use App\Models\PayPeriod;
use App\Models\YtdDetail;
use App\Models\AccountJob;
use App\Models\Attachment;
use App\Models\AccountLeave;
use Illuminate\Http\Request;
use App\Models\SalaryHistory;
use App\Models\WorkExperience;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use App\Models\SchoolBackground;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Spatie\Backup\Events\DumpingDatabase;
use App\Http\Controllers\global\GlobalController;

class EmployeeController extends Controller
{
    public function index(Request $request){
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('unit');
        $sort = $request['sort'];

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
        if(!is_null($sort)){
            $query->orderBy('lname', $sort);
        }

        $employees = $query->paginate(9);
        
        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        foreach ($employees as $employee) {
            if (isset($employee->pos_id)) {
                $values = array_column($filter['positions'], 'id');
                $index = array_search($employee->pos_id, $values);
                $employee->position = $filter['positions'][$index]['text'];
            }

            if ($employee->status === 1) {
                $employee->status_str = 'active';
            } elseif ($employee->status === 2) {
                $employee->status_str = 'inactive';
            } else {
                $employee->status_str = 'resign';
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
            $education = new Request(['type' => 'educational_background', 'idacct' => $employee->id]);
            $experience = new Request(['type' => 'employment_history', 'idacct' => $employee->id]);
            
            $background['education'] = $this->fetchTableData($education)->original['dataTable'];
            $background['experience'] = $this->fetchTableData($experience)->original['dataTable'];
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
        $allowances = GlobalController::getAllowancesType();
        $leaves = GlobalController::getLeavesType();
        $laborTypes = config('const.labor_type');
        $shiftTypes = config('const.shift_type');
        $bankTypes = config('const.bank_type');
        $paytypes = config('const.paytype');
        $govtypes = config('const.govtype');
        $allowance_method = config('const.allowance_method');

        $unit = Unit::head($employee->unit_id);

        if(isset($employee->site)){
            $employee->site_info = DB::table('vw_site')->where('id', $employee->site)->first();
        }
        
        if(isset($unit->head)){
            $employee->head = $unit->head;
        }

        if (isset($employee->pos_id)) {
            $values = array_column($positions, 'id');
            $index = array_search($employee->pos_id, $values);
            $employee->position = $positions[$index]['text'];
        }

        if (isset($employee->unit_id)) {
            $values = array_column($classifications, 'id');
            $index = array_search($employee->unit_id, $values);
            $employee->unit = $classifications[$index]['text'];
        }

        if (isset($employee->emptype_id)) {
            $values = array_column($empstatus, 'id');
            $index = array_search($employee->emptype_id, $values);
            $employee->emptype = $empstatus[$index]['text'];
        }

        if (isset($employee->idlvl)) {
            $values = array_column($joblvl, 'id');
            $index = array_search($employee->idlvl, $values);
            $employee->joblvltype = $joblvl[$index]['text'];
        }

        if (isset($employee->laborid)) {
            $values = array_column($laborTypes, 'id');
            $index = array_search($employee->laborid, $values);
            $employee->labortype = $laborTypes[$index]['text'];
        }

        if (isset($employee->bankid)) {
            $values = array_column($bankTypes, 'id');
            $index = array_search($employee->bankid, $values);
            $employee->banktype = $bankTypes[$index]['text'];
        }

        if ($employee->wshifttype_id) {
            $values = array_column($shiftTypes, 'id');
            $index = array_search($employee->wshifttype_id, $values);
            $employee->wshifttype = $shiftTypes[$index]['text'];
        }

        if (isset($employee->nationality)) {
            $values = array_column($nationality, 'id');
            $index = array_search($employee->nationality, $values);
            $employee->nationality_name = $nationality[$index]['text'];
        }

        if (isset($employee->idpaygrp)) {
            $values = array_column($paygrp, 'id');
            $index = array_search($employee->idpaygrp, $values);
            $employee->paygrp = $paygrp[$index]['text'];
        }
        
        if (isset($employee->idbasicpay)) {
            $values = array_column($paytypes, 'id');
            $index = array_search($employee->idbasicpay, $values);
            $employee->basicpay = $paytypes[$index]['text'];
        }
        
        if (isset($employee->idabsences)) {
            $values = array_column($paytypes, 'id');
            $index = array_search($employee->idabsences, $values);
            $employee->absences = $paytypes[$index]['text'];
        }
        
        if (isset($employee->idlates)) {
            $values = array_column($paytypes, 'id');
            $index = array_search($employee->idlates, $values);
            $employee->lates = $paytypes[$index]['text'];
        }
        
        if (isset($employee->idundertime)) {
            $values = array_column($paytypes, 'id');
            $index = array_search($employee->idundertime, $values);
            $employee->undertime = $paytypes[$index]['text'];
        }
        
        if (isset($employee->sss_type_id)) {
            $values = array_column($govtypes, 'id');
            $index = array_search($employee->sss_type_id, $values);
            $employee->sss_type = $govtypes[$index]['text'];
        }
        
        if (isset($employee->ibig_type_id)) {
            $values = array_column($govtypes, 'id');
            $index = array_search($employee->ibig_type_id, $values);
            $employee->ibig_type = $govtypes[$index]['text'];
        }
        
        if (isset($employee->philhealth_type_id)) {
            $values = array_column($govtypes, 'id');
            $index = array_search($employee->philhealth_type_id, $values);
            $employee->philhealth_type = $govtypes[$index]['text'];
        }
        
        $employee->sss_type_arr = isset($employee->sss_period_type) ? json_decode($employee->sss_period_type) : [];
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

        $employee->ibig_type_arr = isset($employee->ibig_period_type) ? json_decode($employee->ibig_period_type) : [];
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

        $employee->philhealth_type_arr = isset($employee->philhealth_period_type) ? json_decode($employee->philhealth_period_type) : [];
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

        $employee->internal_revenue_type_arr = isset($employee->internal_revenue_period_type) ? json_decode($employee->internal_revenue_period_type) : [];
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
            'allowances' => $allowances,
            'allowance_method' => $allowance_method,
            'leaves' => $leaves,
        );

        $getallowances = Allowance::getAllowances($employee->id, $allowance_method);
        $attachments = Attachment::getAttachments(array('idacct' => $employee->id, 'page' => 1));

        return response()->json([
            'employee' => $employee,
            'options' => $options ?? [], 
            'background' => $background,
            'allowances' => $getallowances,
            'leaves' => AccountLeave::getLeaves($employee->id, 'leaves_entitlement'),
            'attachments' => $attachments,
        ]);
    }

    public function fetchTableData(Request $request){
        $dataTable = [];
        switch ($request->type) {
            case 'allowances':
                $dataTable = Allowance::getAllowances($request->idacct, config('const.allowance_method'), $request);
                break;
            case 'leaves_entitlement':
                $dataTable = AccountLeave::getLeaves($request->idacct, $request->type, $request);
                break;
            case 'attachments':
                $dataTable = Attachment::getAttachments($request);
                break;
            case 'educational_background':
                $dataTable = SchoolBackground::education($request);
                break;
            case 'employment_history':
                $dataTable = WorkExperience::experience($request);
                break;
            case 'salhis':
                $dataTable = $this->showSalary($request)->original;
                break;
            default:
                return response()->json(['error' => 'Invalid request type'], 400);
        }

        return response()->json(['dataTable' => $dataTable]);
    }


    public function employeeMasterlist(Request $request) {
        $search = $request->input('search');
        $entries = $request->input('entries', 10);

        $query = DB::table('vw_accounts_details')
                ->select('empid', 'lname', 'fname', 'mname', 'contact_number', 'status', 'idlvl', 'gender', 'pos_id', 'idpaygrp', 'hire_date', 'regular_date',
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
        $filter['paygroup'] = GlobalController::getFilterPayGroup();

        foreach ($empmasterlists as $masterlists) {
            if (isset($masterlists->idlvl)) {
                $values = array_column($filter['joblvl'], 'id');
                $index = array_search($masterlists->idlvl, $values);
                $masterlists->joblvl = $filter['joblvl'][$index]['text'];
            }
            if (isset($masterlists->pos_id)) {
                $values = array_column($filter['positions'], 'id');
                $index = array_search($masterlists->pos_id, $values);
                $masterlists->position = $filter['positions'][$index]['text'];

            }
            if (isset($masterlists->unit_id)) {
                $values = array_column($filter['units'], 'id');
                $index = array_search($masterlists->unit_id, $values);
                $masterlists->unit = $filter['units'][$index]['text'];
            }
            if (isset($masterlists->emptype_id)) {
                $values = array_column($filter['emptype'], 'id');
                $index = array_search($masterlists->emptype_id, $values);
                $masterlists->emp_stat = $filter['emptype'][$index]['text'];
            }
            if (isset($masterlists->idpaygrp)) {
                $values = array_column($filter['paygroup'], 'id');
                $index = array_search($masterlists->idpaygrp, $values);
                $masterlists->paygroup = $filter['paygroup'][$index]['text'];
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
           
           return response()->json([
               'status' => 200,
               'message' => 'Status Updated Successfully',
           ], 200);
        }

        if($request->data['currentTab'] === 'personal'){
            $validator = Validator::make($request->data, [
                'email' => ['required', 'email', Rule::unique('accounts', 'email')->ignore($request->data['id'])],
                'empid' => ['required', 'string', Rule::unique('accounts', 'empid')->ignore($request->data['id'])],
            ]);

            if($validator->fails()){
                return response()->json([
                    'validation_errors'=>$validator->messages(),
                ], 422);
            }else{
                Account::where('id', $request->data['id'])->update(
                    [
                        'empid'             => isset($request->data['empid']) ? $request->data['empid'] : null, 
                        'fname'             => isset($request->data['fname']) ? $request->data['fname'] : null, 
                        'lname'             => isset($request->data['lname']) ? $request->data['lname'] : null,
                        'mname'             => isset($request->data['mname']) ? $request->data['mname'] : null,
                        'suffix'            => isset($request->data['suffix']) ? $request->data['suffix'] : null,
                        'nickname'          => isset($request->data['nickname']) ? $request->data['nickname'] : null,
                        'salutation'        => isset($request->data['salutation']) ? $request->data['salutation'] : null,
                        'gender'            => isset($request->data['gender']) ? $request->data['gender'] : null,
                        'bdate'             => isset($request->data['bdate']) ? $request->data['bdate'] : null,
                        'birth_place'       => isset($request->data['birth_place']) ? $request->data['birth_place'] : null,
                        'civil_status'      => isset($request->data['civil_status']) ? $request->data['civil_status'] : null,
                        'dependents'        => isset($request->data['dependents']) ? $request->data['dependents'] : null,
                        'spouse'            => isset($request->data['spouse']) ? $request->data['spouse'] : null,
                        'nationality'       => isset($request->data['nationality']) ? $request->data['nationality'] : null,
                        'religion'          => isset($request->data['religion']) ? $request->data['religion'] : null,
                        'bloodtype'         => isset($request->data['bloodtype']) ? $request->data['bloodtype'] : null,
                        'height_ft'         => isset($request->data['height_ft']) ? $request->data['height_ft'] : null,
                        'height_inch'       => isset($request->data['height_inch']) ? $request->data['height_inch'] : null,
                        'weight'            => isset($request->data['weight']) ? $request->data['weight'] : null,
                        'addr_street'       => isset($request->data['addr_street']) ? $request->data['addr_street'] : null,
                        'addr_area'         => isset($request->data['addr_area']) ? $request->data['addr_area'] : null,
                        'addr_city'         => isset($request->data['addr_city']) ? $request->data['addr_city'] : null,
                        'addr_prov'         => isset($request->data['addr_prov']) ? $request->data['addr_prov'] : null,
                        'addr_code'         => isset($request->data['addr_code']) ? $request->data['addr_code'] : null,
                        'addr_flag'         => isset($request->data['addr_flag']) ? $request->data['addr_flag'] : null,
                        'per_street'        => $request->data['addr_flag'] ? $request->data['addr_street'] : $request->data['per_street'],
                        'per_area'          => $request->data['addr_flag'] ? $request->data['addr_area'] : $request->data['per_area'],
                        'per_city'          => $request->data['addr_flag'] ? $request->data['addr_city'] : $request->data['per_city'],
                        'per_prov'          => $request->data['addr_flag'] ? $request->data['addr_prov'] : $request->data['per_prov'],
                        'per_code'          => $request->data['addr_flag'] ? $request->data['addr_code'] : $request->data['per_code'],
                        'email'             => isset($request->data['email']) ? $request->data['email'] : null,
                        'cnumber'           => isset($request->data['contact_number']) ? $request->data['contact_number'] : null,
                        'emergency_number'  => isset($request->data['emergency_number']) ? $request->data['emergency_number'] : null,
                        'emergency_name'    => isset($request->data['emergency_name']) ? $request->data['emergency_name'] : null,
                        'status'            => isset($request->data['status']) ? $request->data['status'] : null,
                        'role_access'       => isset($request->data['access_type_id']) ? $request->data['access_type_id'] : null,
                    ]
                );

                if($request->data['status'] !== 3){
                    AccountJob::where('idacct', $request->data['id'])->update(['sdate' => null]);
                }

                $response = array(
                    'status' => 200,
                    'tab' => $request->data['currentTab'],
                    'message' => 'Updated Successfully',
                );
            }
        }

        if($request->data['currentTab'] === 'assignment'){
            AccountJob::where('idacct', $request->data['id'])->update(
                [
                    'unitid'            => isset($request->data['unit_id']) ? $request->data['unit_id'] : null,
                    'posid'             => isset($request->data['pos_id']) ? $request->data['pos_id'] : null,
                    'empstat'           => isset($request->data['emptype_id']) ? $request->data['emptype_id'] : null,
                    'joblvlid'          => isset($request->data['idlvl']) ? $request->data['idlvl'] : null,
                    'wshift'            => isset($request->data['wshift_id']) ? $request->data['wshift_id'] : null,
                    'laborid'           => isset($request->data['laborid']) ? $request->data['laborid'] : null,
                    'wshifttype'        => isset($request->data['wshifttype_id']) ? $request->data['wshifttype_id'] : null,
                    'hdate'             => isset($request->data['hire_date']) ? $request->data['hire_date'] : null,
                    'rdate'             => isset($request->data['regular_date']) ? $request->data['regular_date'] : null,
                    'sdate'             => isset($request->data['separation_date']) ? $request->data['separation_date'] : null,
                    'site'              => isset($request->data['site']) ? $request->data['site'] : null,
                ]
            );

            $response = array(
                'status' => 200,
                'tab' => $request->data['currentTab'],
                'message' => 'Updated Successfully',
            );
        }

        if($request->data['currentTab'] === 'id_numbers'){
            Account::where('id', $request->data['id'])->update(
                [
                    'tin'               => isset($request->data['tin_no']) ? $request->data['tin_no'] : null,
                    'sss'               => isset($request->data['sss_no']) ? $request->data['sss_no'] : null,
                    'philhealth'        => isset($request->data['philhealth_no']) ? $request->data['philhealth_no'] : null,
                    'pag_ibig'          => isset($request->data['hdmf_no']) ? $request->data['hdmf_no'] : null,
                    'tin_date'          => isset($request->data['tin_date']) ? $request->data['tin_date'] : null,
                    'sss_date'          => isset($request->data['sss_date']) ? $request->data['sss_date'] : null,
                    'philhealth_date'   => isset($request->data['philhealth_date']) ? $request->data['philhealth_date'] : null,
                    'pag_ibig_date'     => isset($request->data['pag_ibig_date']) ? $request->data['pag_ibig_date'] : null,
                    'bankid'            => isset($request->data['bankid']) ? $request->data['bankid'] : null,
                    'bank_account'      => isset($request->data['bank_acc_no']) ? $request->data['bank_acc_no'] : null,
                    'passport'          => isset($request->data['passport']) ? $request->data['passport'] : null,
                    'driver_licence'    => isset($request->data['driver_licence']) ? $request->data['driver_licence'] : null,
                    'prc_licence'       => isset($request->data['prc_licence']) ? $request->data['prc_licence'] : null,
                ]
            );

            $response = array(
                'status' => 200,
                'tab' => $request->data['currentTab'],
                'message' => 'Updated Successfully',
            );
        }
        
        if($request->data['currentTab'] === 'compensation'){
            $checkCurrentSalary = AccountJob::select('salary', 'hdate')->where('idacct', $request->data['id'])->first();            
            $effectiveDate = Carbon::parse($request->data['salary_effective_date']);
            $status = $effectiveDate->lessThan(now()) ? 1 : 2;

            if ($checkCurrentSalary->salary !== $request->data['salary'] && $request->data['salary'] !== '••••••••••') {            
                DB::transaction(function () use ($request, $checkCurrentSalary, $effectiveDate, $status) {
                    // Check if salary history exists
                    $checksalhis = SalaryHistory::where('idacct', $request->data['id'])->exists();
            
                    // Insert the current salary into history if no previous record exists
                    if (!$checksalhis) {
                        SalaryHistory::create([
                            'idacct' => $request->data['id'],
                            'amount' => $checkCurrentSalary->salary,
                            'effective_date' => $checkCurrentSalary->hdate,
                            'status' => $status == 2 ? 1 : 0,
                        ]);
                    }
            
                    // Insert new salary into history
                    $lastInsertedId = SalaryHistory::create([
                        'idacct' => $request->data['id'],
                        'amount' => $request->data['salary'],
                        'effective_date' => $request->data['salary_effective_date'],
                        'status' => $status,
                    ])->id;
            
                    // Update previous salary history records to status 0 if the new record is active
                    if ($status == 1) {
                        SalaryHistory::where('idacct', $request->data['id'])
                            ->where('id', '<>', $lastInsertedId)
                            ->update(['status' => 0]);
                    }
                });
            }
            
            $updatingCompesation = AccountJob::where('idacct', $request->data['id'])->update(
                [
                    'salary'                        => isset($request->data['salary']) && $request->data['salary'] !== '••••••••••' && $status === 1 ? $request->data['salary'] : $checkCurrentSalary->salary,
                    'paygrpid'                      => isset($request->data['idpaygrp']) ? $request->data['idpaygrp'] : null,
                    'sc_stat'                       => isset($request->data['sc_stat']) ? $request->data['sc_stat'] : null,
                    'cba'                           => isset($request->data['cba']) ? $request->data['cba'] : null,
                    'payrelease'                    => isset($request->data['payrelease']) ? $request->data['payrelease'] : null,
                    'basicpay'                      => isset($request->data['idbasicpay']) ? $request->data['idbasicpay'] : null,
                    'absences'                      => isset($request->data['idabsences']) ? $request->data['idabsences'] : null,
                    'lates'                         => isset($request->data['idlates']) ? $request->data['idlates'] : null,
                    'undertime'                     => isset($request->data['idundertime']) ? $request->data['idundertime'] : null,
                    'sss_type'                      => isset($request->data['sss_type_id']) ? $request->data['sss_type_id'] : null,
                    'ibig_type'                     => isset($request->data['ibig_type_id']) ? $request->data['ibig_type_id'] : null,
                    'internal_revenue'              => isset($request->data['internal_revenue']) ? $request->data['internal_revenue'] : null,
                    'philhealth_type'               => isset($request->data['philhealth_type_id']) ? $request->data['philhealth_type_id'] : null,
                    'sss_period_type'               => isset($request->data['sss_type_arr']) && is_array($request->data['sss_type_arr']) ? json_encode($request->data['sss_type_arr']) : null,
                    'ibig_period_type'              => isset($request->data['ibig_type_arr']) && is_array($request->data['ibig_type_arr']) ? json_encode($request->data['ibig_type_arr']) : null,
                    'philhealth_period_type'        => isset($request->data['philhealth_type_arr']) && is_array($request->data['philhealth_type_arr']) ? json_encode($request->data['philhealth_type_arr']) : null,
                    'internal_revenue_period_type'  => isset($request->data['internal_revenue_type_arr']) && is_array($request->data['internal_revenue_type_arr']) ? json_encode($request->data['internal_revenue_type_arr']) : null,
                    'sss_amount'                    => isset($request->data['sss_amount']) ? $request->data['sss_amount'] : null,
                    'ibig_amount'                   => isset($request->data['ibig_amount']) ? $request->data['ibig_amount'] : null,
                    'philhealth_amount'             => isset($request->data['philhealth_amount']) ? $request->data['philhealth_amount'] : null,
                    'prev_employer'                 => isset($request->data['prev_employer']) && $request->data['prev_employer'] ? 1 : 0,
                ]
            );

            if($updatingCompesation){
                $response = array(
                    'status' => 200,
                    'tab' => $request->data['currentTab'],
                    'message' => 'Updated Successfully',
                );

                if(isset($request->data['prev_employer']) && $request->data['prev_employer']){
                    $checkBIRAttachment = DB::table('attachments')
                            ->where('idacct', $request->data['id'])
                            ->where('doc_type', 'BIR 2316')->first();

                    if(isset($checkBIRAttachment) && $checkBIRAttachment){

                        $checkytddetail = YtdDetail::where('idacct', $request->data['id'])->exists();

                        if($checkytddetail){
                            YtdDetail::where('idacct', $request->data['id'])->update([
                                'prev_employername'         => isset($request->prev['employer']) ? $request->prev['employer'] : null,
                                'prev_regaddr'              => isset($request->prev['registered_address']) ? $request->prev['registered_address'] : null,
                                'prev_tin'                  => isset($request->prev['tin']) ? $request->prev['tin'] : null,
                                'prev_code'                 => isset($request->prev['zip_code']) ? $request->prev['zip_code'] : null,
                                'prev_gross_amount'         => isset($request->prev['gross']) ? $request->prev['gross'] : 0.00000,
                                'prev_taxincome'            => isset($request->prev['taxable']) ? $request->prev['taxable'] : 0.00000,
                                'prev_nontaxincome'         => isset($request->prev['nontax']) ? $request->prev['nontax'] : 0.00000,
                                'prev_additional_exclusion' => isset($request->prev['additional']) ? $request->prev['additional'] : 0.00000,
                                'prev_13th_month_pay'       => isset($request->prev['month13th']) ? $request->prev['month13th'] : 0.00000,
                                'prev_deminimis'            => isset($request->prev['deminimis']) ? $request->prev['deminimis'] : 0.00000,
                                'prev_wtax'                 => isset($request->prev['taxwithheld']) ? $request->prev['taxwithheld'] : 0.00000,
                            ]);
                        }else{
                            YtdDetail::create([
                                'idacct'                    =>$request->data['id'],
                                'idpaygrp'                  =>$request->data['idpaygrp'],
                                'type'                      =>'Local Employee',
                                'prev_employername'         => isset($request->prev['employer']) ? $request->prev['employer'] : null,
                                'prev_regaddr'              => isset($request->prev['registered_address']) ? $request->prev['registered_address'] : null,
                                'prev_tin'                  => isset($request->prev['tin']) ? $request->prev['tin'] : null,
                                'prev_code'                 => isset($request->prev['zip_code']) ? $request->prev['zip_code'] : null,
                                'prev_gross_amount'         => isset($request->prev['gross']) ? $request->prev['gross'] : 0.00000,
                                'prev_taxincome'            => isset($request->prev['taxable']) ? $request->prev['taxable'] : 0.00000,
                                'prev_nontaxincome'         => isset($request->prev['nontax']) ? $request->prev['nontax'] : 0.00000,
                                'prev_additional_exclusion' => isset($request->prev['additional']) ? $request->prev['additional'] : 0.00000,
                                'prev_13th_month_pay'       => isset($request->prev['month13th']) ? $request->prev['month13th'] : 0.00000,
                                'prev_deminimis'            => isset($request->prev['deminimis']) ? $request->prev['deminimis'] : 0.00000,
                                'prev_wtax'                 => isset($request->prev['taxwithheld']) ? $request->prev['taxwithheld'] : 0.00000,
                            ]);
                        }
                    }else{
                        $response['attachment_flag'] = 0;
                        $response['tab'] = 'attachment';
                    }
                }else{
                    YtdDetail::where('idacct', $request->data['id'])->update([
                        'prev_employername'=> null,
                        'prev_regaddr' => null,
                        'prev_tin' => null,
                        'prev_code' => null,
                        'prev_gross_amount' => 0.00000,
                        'prev_taxincome' => 0.00000,
                        'prev_nontaxincome' => 0.00000,
                        'prev_additional_exclusion' => 0.00000,
                        'prev_13th_month_pay' => 0.00000,
                        'prev_deminimis' => 0.00000,
                        'prev_wtax' => 0.00000,
                    ]);
                }
            }
        }

        return response()->json($response, 200);
    }

    public function showSalary(Request $request){
        $account = AccountJob::select('salary', 'hdate')->where('idacct', $request->idacct)->first();

        if (empty($account->salary)) {
            return response()->json([
                'status' => 422,
                'message' => 'Salary is empty',
            ], 422);
        }

        $hashedSalary = Hash::make('admin123');
        if(isset($account->salary) && !Hash::check($request->password, $hashedSalary) && empty($request->type)){
            $response = response()->json([
                'message' => 'Unauthorized Access',
            ], 422);
        }else{
            $getSalaryHistory = SalaryHistory::getSalaryHistory($request);
            foreach ($getSalaryHistory['data'] as $value) {
                if( $value['status'] == 1){
                    $effectiveDate = $value['effective_date'];
                };
            }

            $response = response()->json([
                'salary_history' => $getSalaryHistory,
                'salary' => number_format((float)$account->salary, 2, '.', ','),
                'effective_date' => date("F j, Y", strtotime($effectiveDate ?? $account->hdate)),
                'message' => 'Access granted.',
            ], 200);
        }

        return $response;
    }

    public function showprevEmployer(Request $request){
        $prevEmployer = [];
        if($request->idacct){
            $prevEmployer = DB::table('ytd_details')
                ->select('prev_employername', 'prev_regaddr', 
                    'prev_tin', 'prev_code', 'prev_gross_amount', 
                    'prev_taxincome', 'prev_nontaxincome', 'prev_additional_exclusion',
                    'prev_13th_month_pay', 'prev_deminimis', 'prev_wtax')
                ->where('idacct', $request->idacct)
                ->first();
        }

        return response()->json($prevEmployer);
    }

    public function addTableRow(Request $request){
                
        $response = response()->json([
            'status' => 422,
            'message' => 'Item not found',
        ], 422);

        if(!empty($request['data']) && is_array($request['data']) && isset($request['idacct']) && isset($request['type'])){
            if($request['type'] == 'allowance'){                
                $existingAllowance = Allowance::where('idacct', $request['idacct'])
                    ->where('idtype', $request['data']['idtype'] ?? 0)
                    ->where('idmethod', $request['data']['idmethod'] ?? 0)
                    ->first();

                if ($existingAllowance) {
                    return response()->json([
                        'status' => 409,
                        'message' => 'Duplicate allowance exists.',
                    ], 409);
                }

                DB::transaction(function () use ($request) {
                    Allowance::create([
                        'idacct' => $request['idacct'],
                        'idtype' => $request['data']['idtype'] ?? 0,
                        'idmethod' => $request['data']['idmethod'] ?? 0,
                        'amount' => $request['data']['amount'] ?? 0.00,
                        'period' => isset($request['data']['period_arr']) && is_array($request['data']['period_arr'])
                            ? json_encode($request['data']['period_arr'])
                            : null,
                    ]);
                });
            }
            
            if($request['type'] == 'leave'){
                $existingLeaves = AccountLeave::where('idacct', $request['idacct'])
                    ->where('idleave', $request['data']['idleave'] ?? 0)
                    ->first();

                if ($existingLeaves) {
                    return response()->json([
                        'status' => 409,
                        'message' => 'Duplicate Leave Entry.',
                    ], 409);
                }

                DB::transaction(function () use ($request) {
                    AccountLeave::create([
                        'idacct' => $request['idacct'],
                        'idleave' => $request['data']['idleave'] ?? 0,
                        'entitle' => $request['data']['entitle'] ?? 0,
                    ]);
                });
            }
            
            if($request['type'] == 'education'){
                DB::transaction(function () use ($request) {
                    SchoolBackground::create([
                        'idacct'=>$request['idacct'],
                        'from'=>$request['data']['from'],
                        'to'=>$request['data']['to'],
                        'lvl'=>$request['data']['lvl'],
                        'school'=>$request['data']['school']
                    ]);
                });
                
                $request['type'] = 'Educational Background';
            }

            if($request['type'] == 'experience'){
                DB::transaction(function () use ($request) {
                    WorkExperience::create([
                        'idacct'=>$request['idacct'],
                        'from'=>$request['data']['from'],
                        'to'=>$request['data']['to'],
                        'company'=>$request['data']['company'],
                        'address' => $request['data']['address'],
                        'position' => $request['data']['position'],
                    ]);
                });
                $request['type'] = 'Employment History';
            }

            $response = response()->json([
                'status' => 200,
                'message' => ucfirst($request['type']).' Submitted Successfully',
            ], 200);
        }
        
        if(isset($request['type']) && $request['type'] && (binary)($request['file'])){
            if($request['type'] == 'attachment'){
                
                $request->validate([
                    'doctype' => 'required|string',
                    'file' => 'required|file|max:2048',
                ]);
        
                if ($request->hasFile('file')) {
                    
                    $file = $request->file('file');                    
                    $empid = $request['empid'];
                    
                    $formattedDoctype = strtolower(str_replace(' ', '_', $request['doctype']));
                    $path = 'attachments/';
        
                    $filename = $formattedDoctype . '_' . $empid . '.' . $file->getClientOriginalExtension();
                    
                    $file->storeAs($path, $filename, 'public');
                    
                    $attachment = Attachment::create([
                        'idacct' => $request['id'],
                        'doc_type' => $request['doctype'],
                        'filename' => $filename,
                    ]);
        
                    $response = response()->json([
                        'success' => true,
                        'message' => 'File uploaded successfully',
                        'attachment' => $attachment,
                    ]);
                }else{
                    $response = response()->json(['success' => false, 'message' => 'No file uploaded'], 400);   
                }
            }
        }

        return $response;
    }

    public function deleteRow(Request $request){
        $response = response()->json([
            'status' => 422,
            'message' => 'Item not found',
        ], 422);

        if(!empty($request['type']) && isset($request['id'])){
            if($request['type'] == 'allowance'){
                Allowance::where('id', $request['id'])->delete();
            }
            
            if($request['type'] == 'leave'){
                AccountLeave::where('id', $request['id'])->delete();
            }

            if($request['type'] == 'attachment'){
                $attachment = Attachment::find($request['id']);

                if ($attachment) {
                    Storage::disk('public')->delete('attachments/' . $attachment['filename']);
                    $attachment->delete();
                }
            }

            if($request['type'] == 'education'){
                SchoolBackground::where('id', $request['id'])->delete();
                $request['type'] = 'Educational Background';
            } 

            if($request['type'] == 'experience'){
                WorkExperience::where('id', $request['id'])->delete();
                $request['type'] = 'Employment History';
            }

            $response = response()->json([
                'status' => 200,
                'message' => ucfirst($request['type']).' Deleted Successfully',
            ], 200);
        }

        return $response;
    }

    public function showBenefits(Request $request){
        $getallowance = Allowance::select('id', 'idtype', 'idmethod', 'amount', 'period')
            ->where('id', $request->id)->first();

        if(!empty($getallowance->period)){
            $getallowance->period = isset($getallowance->period) ? json_decode($getallowance->period) : [];
        }

        return response()->json([
            'allowance'=> $getallowance,
        ], 200);
    }
    
    public function showLeaves(Request $request){        
        $getleave = AccountLeave::select('id', 'idleave', 'entitle')
            ->where('id', $request->id)->first();

        return response()->json([
            'leaves'=> $getleave,
        ], 200);
    }

    public function updateTableRowData(Request $request){

        $response = response()->json([
            'status' => 422,
            'message' => 'Item not found',
        ], 422);

        if(!empty($request['data']) && is_array($request['data'])){
            if($request['type'] == 'allowance'){
                Allowance::where('id', $request['data']['id'])->update([
                    'idtype'    => $request['data']['idtype'] ?? 0 ,
                    'idmethod'  => $request['data']['idmethod'] ?? 0 ,
                    'amount'    => $request['data']['amount'] ?? 0.00 ,
                    'period'    => isset($request['data']['period_arr']) && is_array($request['data']['period_arr']) 
                                   ? json_encode($request['data']['period_arr']) 
                                   : null,
                ]);
            }

            if($request['type'] == 'leave'){
                AccountLeave::where('id', $request['data']['id'])->update([
                    'idleave'    => $request['data']['idleave'] ?? 0,
                    'entitle'    => $request['data']['entitle'] ?? 0,
                ]);
            }

            if($request['type'] == 'education'){
                SchoolBackground::where('id', $request['data']['id'])->update([
                    'from'      => $request['data']['from'],
                    'to'        => $request['data']['to'],
                    'lvl'       => $request['data']['lvl'],
                    'school'    => $request['data']['school'],
                ]);

                $request['type'] = 'Educational Background';
            }

            if($request['type'] == 'experience'){
                WorkExperience::where('id', $request['data']['id'])->update([
                    'from'      => $request['data']['from'],
                    'to'        => $request['data']['to'],
                    'company'   => $request['data']['company'],
                    'address'   => $request['data']['address'],
                    'position'  => $request['data']['position'],
                ]);

                $request['type'] = 'Employment History';
            }

            $response = response()->json([
                'status' => 200,
                'message' => ucfirst($request['type']).' Updated Successfully',
            ], 200);
        }

        return $response;
    }
    
    public function submitEducation(Request $request){
        
        $response = response()->json([
            'message'=> 'Request data is empty',
        ], 422);

        if(is_array($request->data)){            
            DB::transaction(function () use ($request) {
                
                SchoolBackground::create([
                    'idacct'=>$request['idacct'],
                    'from'=>$request['data']['from'],
                    'to'=>$request['data']['to'],
                    'lvl'=>$request['data']['lvl'],
                    'school'=>$request['data']['school']
                ]);
            });
            
            $response = response()->json([
                'message'=> 'Your data has been saved successfully',
            ], 200);
        }

        
        return $response;
    }

    public function uploadAttachment(Request $request){
        $request->validate([
            'doctype' => 'required|string',
            'file' => 'required|file|max:2048',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $empid = $request->empid;
            $formattedDoctype = strtolower(str_replace(' ', '_', $request->doctype));
            $path = 'attachments/';

            $filename = $formattedDoctype . '_' . $empid . '.' . $file->getClientOriginalExtension();

            $file->move(public_path($path), $filename);

            $attachment = Attachment::create([
                'idacct' => $request->id,
                'doc_type' => $request->doctype,
                'filename' => $filename,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'attachment' => $attachment,
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }
    
    public function deleteAttachment($id){
        $attachment = Attachment::find($id);

        if ($attachment) {
            $path = 'attachments/';
            $filename = $attachment->filename;

            if (file_exists(public_path($path . $filename))) {
                unlink(public_path($path . $filename));
            }

            $attachment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Attachment deleted successfully',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Attachment not found',
        ], 404);
    }
}
