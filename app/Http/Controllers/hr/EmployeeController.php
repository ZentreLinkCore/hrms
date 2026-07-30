<?php

namespace App\Http\Controllers\hr;

use App\Handlers\AccountDetail\HandleAccountDetails;
use App\Handlers\AccountLeave\HandleAccountLeave;
use App\Handlers\Allowance\HandleEmployeeAllowance;
use App\Handlers\Attachment\HandleAttachment;
use App\Handlers\HandleGlobal;
use App\Handlers\SalaryHistory\HandleSalaryHistory;
use App\Handlers\SchoolBackground\HandleSchoolBackground;
use App\Handlers\WorkExperience\HandleWorkExperience;
use App\Handlers\ApplicationStatus\HandleApplicationStatus;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Services\SupabaseStorageService;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Models\AccountLeave;
use App\Models\Attachment;
use App\Models\EmployeeAllowance;
use App\Models\PayPeriod;
use App\Models\SalaryAdjustmentType;
use App\Models\SchoolBackground;
use App\Models\Unit;
use App\Models\WorkExperience;
use App\Models\YtdDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request){
        
        $req = $request->all();
        $employees = HandleAccountDetails::accountDetails($req);
        
        return response()->json($employees, 200);
    }

    public function getEmployeeDetails(Request $request){
        $employee = AccountDetailVW::where('empid', $request->empid)->first();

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
            $education = new Request(['type' => 'education', 'idacct' => $employee->id]);
            $experience = new Request(['type' => 'employment', 'idacct' => $employee->id]);
            
            $background['education'] = $this->fetchTableData($education)->original['dataTable'];
            $background['experience'] = $this->fetchTableData($experience)->original['dataTable'];
        }

        // Filter
        $positions = HandleGlobal::getFilterPosition();
        $classifications = HandleGlobal::getFilterUnits();
        $empstatus = HandleGlobal::getFilterEmployeeStatus();
        $joblvl = HandleGlobal::getFilterJoblvl();
        $wshift = HandleGlobal::getFilterShift();
        $site = HandleGlobal::getFilterSite();
        $nationality = HandleGlobal::getFilterNationality();
        $acctype = HandleGlobal::getFilterAccType();
        $paygrp = HandleGlobal::getFilterPayGroup();
        $allowances    = HandleGlobal::getAllowancesType();
        $benefit_types = HandleGlobal::getBenefitTypes();
        $leaves        = HandleGlobal::getLeavesType();
        $laborTypes = config('const.labor_type');
        $shiftTypes = config('const.shift_type');
        $bankTypes = HandleGlobal::getFilterBankList();
        $paytypes = config('const.paytype');
        $govtypes = config('const.govtype');
        $allowance_method = config('const.allowance_method');
        $salary_adjustment_types = SalaryAdjustmentType::where('is_active', 1)->get();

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
            'banklist' => $bankTypes,
            'paytypes' => $paytypes,
            'basic_pay_modes' => config('const.basic_pay_mode'),
            'govtypes' => $govtypes,
            'allowances'             => $allowances,
            'benefit_types'          => $benefit_types,
            'allowance_method'       => $allowance_method,
            'leaves'                 => $leaves,
            'salary_adjustment_types' => $salary_adjustment_types,
        );

        $getallowances = HandleEmployeeAllowance::getAllowances($employee->id, $allowance_method);
        $attachments = HandleAttachment::getAttachments(array('idacct' => $employee->id, 'page' => 1));

        $cutoff = HandlePayPeriodQuery::handlePeriod($request->all());
        $date_from = is_array($cutoff) && isset($cutoff['period_start']) ? $cutoff['period_start'] : '2020-01-01';
        $date_to = is_array($cutoff) && isset($cutoff['period_end']) ? $cutoff['period_end'] : '2099-12-31';

        $applications = HandleApplicationStatus::getApplicationStatus($employee->id, [
            'date_from' => $date_from,
            'date_to' => $date_to,
            'per_page' => 10
        ]);

        return response()->json([
            'employee' => $employee,
            'options' => $options ?? [], 
            'background' => $background ?? [],
            'compensation' => $getallowances,
            'leaves' => HandleAccountLeave::getLeaves($employee->id, 'leaves_entitlement'),
            'attachments' => $attachments,
            'applications' => $applications,
            'cutoff' => $cutoff,
        ]);
    }

    public function fetchTableData(Request $request){
        $dataTable = [];
        switch ($request->type) {
            case 'allowances':
                $dataTable = HandleEmployeeAllowance::getAllowances($request->idacct, config('const.allowance_method'), $request);
                break;
            case 'leaves':
                $dataTable = HandleAccountLeave::getLeaves($request->idacct, $request->type, $request);
                break;
            case 'attachment':
                $dataTable = HandleAttachment::getAttachments($request);
                break;
            case 'education':
                $dataTable = HandleSchoolBackground::education($request);
                break;
            case 'employment':
                $dataTable = HandleWorkExperience::experience($request);
                break;
            case 'salhis':
                $dataTable = $this->showSalary($request)->original;
                break;
            default:
                return response()->json(['error' => 'Invalid request type'], 400);
        }

        return response()->json(['dataTable' => $dataTable]);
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

    public function updateProfile(Request $request, SupabaseStorageService $supabase)
    {
        $request->validate([
            'empid' => 'required|string',
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            $empid = $request->empid;
            $file = $request->file('profile_image');

            $filename = $empid . '.' . $file->getClientOriginalExtension();
            $path = "profile/{$filename}";

            // upload via the service
            $publicUrl = $supabase->upload($file, $path);

            $account = Account::where('empid', $empid)->first();

            if ($account) {
                $account->pic = $publicUrl; // saves full URL
                $account->save();

                return response()->json([
                    'success' => true,
                    'filename' => $filename,
                    'url' => $publicUrl
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Employee not found'
                ], 404);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'No file uploaded'
        ], 400);
    }

    public function updateEmployee(Request $request){
        $req = $request->all();

        if(!isset($req['id'])){
            return response()->json(['error' => 'Employee ID is required'], 400);
        }

        if(isset($req['type']) && $req['type'] === 'both') {
            $validator = Validator::make($req, [
                'email' => ['required', 'email', Rule::unique('accounts', 'email')->ignore($req['id'])],
                'empid' => ['required', 'string', Rule::unique('accounts', 'empid')->ignore($req['id'])],
            ]);

            if($validator->fails()){
                return response()->json([
                    'validation_errors'=>$validator->messages(),
                ], 422);
            }
        }

        $updateEmpDetails = HandleAccountDetails::updateEmployeeDetails($req);
        
        return response()->json($updateEmpDetails, $updateEmpDetails['status']);
    }

    public function showSalary(Request $request){
        $req = $request->all();
        // dump($req);
        $response = HandleSalaryHistory::showSalary($req);
        return response()->json($response, $response['status']);
    }

    public function showprevEmployer(Request $request){
        $prevEmployer = [];
        if($request->idacct){
            $prevEmployer = YtdDetail::select('prev_employername', 'prev_regaddr', 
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
            if($request['type'] == 'allowances'){
                $existingAllowance = EmployeeAllowance::where('idacct', $request['idacct'])
                    ->where('allowance_type_id', $request['data']['idtype'] ?? 0)
                    ->where('method', $request['data']['idmethod'] ?? 0)
                    ->first();

                if ($existingAllowance) {
                    return response()->json([
                        'status' => 409,
                        'message' => 'Duplicate allowance exists.',
                    ], 409);
                }

                DB::transaction(function () use ($request) {
                    $allowance = EmployeeAllowance::create([
                        'idacct'            => $request['idacct'],
                        'allowance_type_id' => $request['data']['idtype']  ?? 0,
                        'method'            => $request['data']['idmethod'] ?? 0,
                        'amount'            => $request['data']['amount']   ?? 0.00,
                    ]);

                    // Store periods in child table (1H=1, 2H=2)
                    $periodMap = ['1H' => 1, '2H' => 2];
                    $periods   = $request['data']['period_arr'] ?? [];
                    foreach ($periods as $p) {
                        if (isset($periodMap[$p])) {
                            DB::table('employee_allowance_periods')->insert([
                                'employee_allowance_id' => $allowance->id,
                                'period_code'           => $periodMap[$p],
                                'created_at'            => now(),
                                'updated_at'            => now(),
                            ]);
                        }
                    }
                });
            }
            
            if($request['type'] == 'leaves'){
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

            if($request['type'] == 'employment'){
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

    public function deleteRow($id, Request $request){
        $response = response()->json([
            'status' => 422,
            'message' => 'Item not found',
        ], 422);

        if(!empty($request['type']) && isset($id)){
            if($request['type'] == 'allowances'){
                DB::table('employee_allowance_periods')->where('employee_allowance_id', $id)->delete();
                EmployeeAllowance::where('id', $id)->delete();
            }
            
            if($request['type'] == 'leaves'){
                AccountLeave::where('id', $id)->delete();
            }

            if($request['type'] == 'attachment'){
                $attachment = Attachment::find($id);

                if ($attachment) {
                    Storage::disk('public')->delete('attachments/' . $attachment['filename']);
                    $attachment->delete();
                }
            }

            if($request['type'] == 'education'){
                SchoolBackground::where('id', $id)->delete();
                $request['type'] = 'Educational Background';
            } 

            if($request['type'] == 'employment'){
                WorkExperience::where('id', $id)->delete();
                $request['type'] = 'Employment History';
            }

            $response = response()->json([
                'status' => 200,
                'message' => ucfirst($request['type']).' Deleted Successfully',
            ], 200);
        }

        return $response;
    }

    public function saveBenefits(Request $request){
        $idacct       = $request->idacct;
        $benefitIds   = $request->benefit_type_ids ?? []; // array of active benefit_type_id values

        if (!$idacct) {
            return response()->json(['status' => 422, 'message' => 'Missing employee id.'], 422);
        }

        DB::transaction(function () use ($idacct, $benefitIds) {
            // Remove all existing benefits for this employee
            DB::table('employee_benefits')->where('idacct', $idacct)->delete();

            // Re-insert active ones
            foreach ($benefitIds as $benefitTypeId) {
                DB::table('employee_benefits')->insert([
                    'idacct'          => $idacct,
                    'benefit_type_id' => $benefitTypeId,
                    'status'          => 1,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }
        });

        return response()->json(['message' => 'Benefits updated successfully.'], 200);
    }

    public function showBenefits(Request $request){
        $getallowance = EmployeeAllowance::select('id', 'idtype', 'idmethod', 'amount', 'period')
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

    public function updateTableRowData($id, Request $request){

        $response = response()->json([
            'status' => 422,
            'message' => 'Item not found',
        ], 422);

        if(!empty($request['data']) && is_array($request['data'])){
            if($request['type'] == 'allowances'){
                EmployeeAllowance::where('id', $id)->update([
                    'allowance_type_id' => $request['data']['idtype']  ?? 0,
                    'method'            => $request['data']['idmethod'] ?? 0,
                    'amount'            => $request['data']['amount']   ?? 0.00,
                ]);

                // Replace period rows
                DB::table('employee_allowance_periods')->where('employee_allowance_id', $id)->delete();
                $periodMap = ['1H' => 1, '2H' => 2];
                $periods   = $request['data']['period_arr'] ?? [];
                foreach ($periods as $p) {
                    if (isset($periodMap[$p])) {
                        DB::table('employee_allowance_periods')->insert([
                            'employee_allowance_id' => $id,
                            'period_code'           => $periodMap[$p],
                            'created_at'            => now(),
                            'updated_at'            => now(),
                        ]);
                    }
                }
            }

            if($request['type'] == 'leaves'){
                AccountLeave::where('id', $id)->update([
                    'idleave'    => $request['data']['idleave'] ?? 0,
                    'entitle'    => $request['data']['entitle'] ?? 0,
                ]);
            }

            if($request['type'] == 'education'){
                SchoolBackground::where('id', $id)->update([
                    'from'      => $request['data']['from'],
                    'to'        => $request['data']['to'],
                    'lvl'       => $request['data']['lvl'],
                    'school'    => $request['data']['school'],
                ]);

                $request['type'] = 'Educational Background';
            }

            if($request['type'] == 'employment'){
                WorkExperience::where('id', $id)->update([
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

            // Clear any pre-existing duplicates of the same type
            $existings = Attachment::where('idacct', $request->id)
                ->where('doc_type', $request->doctype)
                ->get();

            foreach ($existings as $exist) {
                $oldFile = public_path($path . $exist->filename);
                if (file_exists($oldFile)) {
                    @unlink($oldFile);
                }
                $exist->delete();
            }

            // Save the new file
            $file->move(public_path($path), $filename);

            // Create exactly one row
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

    public function updateRestrictions(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'is_hold' => 'required|boolean',
            'is_suspended' => 'required|boolean',
        ]);

        $account = Account::find($request->id);
        if (!$account) {
            return response()->json(['success' => false, 'message' => 'Employee not found'], 404);
        }

        $account->is_hold = $request->is_hold ? 1 : 0;
        $account->is_suspended = $request->is_suspended ? 1 : 0;
        $account->save();

        return response()->json([
            'success' => true,
            'message' => 'Restrictions updated successfully',
            'data' => [
                'is_hold' => (bool)$account->is_hold,
                'is_suspended' => (bool)$account->is_suspended,
            ]
        ]);
    }

    public function updatePrivacyConsent(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'isprivacy' => 'required',
            'file' => 'nullable|file|max:5120', // Up to 5MB
        ]);

        $account = Account::find($request->id);
        if (!$account) {
            return response()->json(['success' => false, 'message' => 'Employee not found'], 404);
        }

        $isprivacyVal = filter_var($request->isprivacy, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
        $account->isprivacy = $isprivacyVal;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $empid = $account->empid;
            $path = 'attachments/';

            $filename = 'privacy_consent_' . $empid . '.' . $file->getClientOriginalExtension();

            // Clear old file if exists
            if ($account->privacy_filename && file_exists(public_path($path . $account->privacy_filename))) {
                @unlink(public_path($path . $account->privacy_filename));
            }

            // Save new file
            $file->move(public_path($path), $filename);
            $account->privacy_filename = $filename;
        }

        $account->save();

        return response()->json([
            'success' => true,
            'message' => 'Privacy consent updated successfully',
            'data' => [
                'isprivacy' => (bool)$account->isprivacy,
                'fileName' => $account->privacy_filename,
            ]
        ]);
    }
}
