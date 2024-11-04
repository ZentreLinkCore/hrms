<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\AccountJob;
use App\Models\SchoolBackground;
use App\Models\Unit;
use App\Models\User;
use App\Models\WorkExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request){
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('unit');

        $accesstype = !empty($request->input('accesstype')) ? $request->input('accesstype') : 1;

        $query = DB::table('vw_users_details')
                  ->select('access_type', 'profile', 'empid', 'fullname', 'email', 'pos_id', 'contact_number', 'status')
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
        
        $position = GlobalController::getFilterPosition();
        foreach ($employees as $employee) {
            if (isset($employee->pos_id)) {
                $employee->position = $position[$employee->pos_id];
            }
            if ($employee->status === 1) {
                $employee->status = 'active';
            } elseif ($employee->status === 2) {
                $employee->status = 'inactive';
            } else {
                $employee->status = 'resign';
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();
        
        return response()->json([
            'list' => $employees->total(),
            'employees' => $employees,
            'filter' => $filter,
        ], 200);
    }

    public function getEmployeeDetails(Request $request){
        $employee = DB::table('vw_users_details')
                    ->select('id','empid', 'fname','lname','mname','suffix','nickname','salutation','profile','gender','bdate','birth_place','civil_status',
                             'dependents', 'spouse', 'nationality', 'religion', 'bloodtype', 'height_ft', 'height_inch', 'weight',
                             'addr_street', 'addr_area', 'addr_city', 'addr_prov', 'addr_code', 'address',
                             'per_street', 'per_area', 'per_city', 'per_prov', 'per_code', 'addr_flag',
                             'email', 'contact_number', 'emergency_name', 'emergency_number', 'unit_id', 'pos_id', 'emptype_id', 
                             'laborid', 'idlvl', 'wshift_id', 'wshifttype_id', 'hire_date', 'regular_date', 'separation_date', 'access_type_id', 'access_type', 'site', 'status',
                             'tin_no', 'tin_date', 'sss_no', 'sss_date', 'philhealth_no', 'philhealth_date', 'hdmf_no', 'pag_ibig_date', 'bank_acc_no', 'bankid', 'passport', 'driver_licence', 'prc_licence')
                    ->where('empid', $request->empid)->first();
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

        if(isset($employee->id)){
            $background['experience'] = WorkExperience::experience($employee->id);
            $background['education'] = SchoolBackground::education($employee->id);
        }

        // Filter
        $positions = GlobalController::getFilterPosition();
        $classifications = GlobalController::getFilterUnits();
        $empstat = GlobalController::getFilterEmployeeStatus();
        $joblvl = GlobalController::getFilterJoblvl();
        $wshift = GlobalController::getFilterShift();
        $site = GlobalController::getFilterSite();
        $nationality = GlobalController::getFilterNationality();
        $acctype = GlobalController::getFilterAccType();
        $laborTypes = config('const.labor_type');
        $shiftTypes = config('const.shift_type');
        $bankTypes = config('const.bank_type');

        $unit = Unit::head($employee->unit_id);

        if(isset($employee->site)){
            $employee->site_info = DB::table('vw_site')->where('id', $employee->site)->first();
        }
        
        if(isset($unit->head)){
            $employee->head = $unit->head;
        }

        if (isset($employee->pos_id)) {
            $employee->position = $positions[$employee->pos_id];
        }

        if (isset($employee->unit_id)) {
            $employee->unit = $classifications[$employee->unit_id];
        }

        if (isset($employee->emptype_id)) {
            $employee->emptype = $empstat[$employee->emptype_id];
        }

        if (isset($employee->idlvl)) {
            $employee->joblvltype = $joblvl[$employee->idlvl];
        }

        // if (isset($employee->laborid)) {

        //     dd($employee->laborid);
        //     // $employee->labortype = $laborTypes[$employee->laborid];
        // }

        // if (isset($employee->bankid)) {
        //     $employee->banktype = $bankTypes[$employee->bankid];
        // }

        if (isset($employee->wshift_id)) {
            $employee->wshift = $wshift[$employee->wshift_id];
        }

        // if ($employee->wshifttype_id) {
        //     $employee->wshifttype = $shiftTypes[$employee->wshifttype_id];
        // }

        if (isset($employee->nationality)) {
            $employee->nationality_name = $nationality[$employee->nationality];
        }
        
        $options = array(
            'position' => $positions,
            'classification' => $classifications,
            'empstat' => $empstat,
            'joblvl' => $joblvl,
            'wshift' => $wshift,
            'shifttype' => $shiftTypes,
            'labortypes' => $laborTypes,
            'site' => $site,
            'nationality' => $nationality,
            'acctype' => $acctype,
            'banktypes' => $bankTypes,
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

        $query = DB::table('vw_users_details')
                ->select('empid', 'lname', 'fname', 'mname', 'contact_number', 'status', 'idlvl', 'gender', 'pos_id', 'hire_date', 'regular_date',
                        'separation_date', 'unit_id', 'years_of_service', 'tin_no', 'sss_no', 'philhealth_no', 'hdmf_no', 'bank_acc_no', 'emptype_id', 'status')
                ->where('id', '!=', 1);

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

        $joblvls = GlobalController::getFilterJoblvl();
        $positions = GlobalController::getFilterPosition();
        $classifications = GlobalController::getFilterUnits();
        $emp_stat = GlobalController::getFilterEmployeeStatus();

        foreach ($empmasterlists as $masterlists) {
            if (isset($masterlists->idlvl)) {
                $masterlists->joblvl = $joblvls[$masterlists->idlvl];
            }
            if (isset($masterlists->pos_id)) {
                $masterlists->position = $positions[$masterlists->pos_id];
            }
            if (isset($masterlists->unit_id)) {
                $masterlists->unit = $classifications[$masterlists->unit_id];
            }
            if (isset($masterlists->emptype_id)) {
                $masterlists->emp_stat = $emp_stat[$masterlists->emptype_id];
            }

            if ($masterlists->status == 1) {
                $masterlists->acct_stat = 'Active';
            } elseif ($masterlists->status == 2) {
                $masterlists->acct_stat = 'Inactive';
            } else {
                $masterlists->acct_stat = 'Resigned';
            }
        }

        // print_r($masterlists);

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['joblvl'] = GlobalController::getFilterJoblvl();
        $filter['emptype'] = GlobalController::getFilterEmployeeStatus();
    
        return response()->json([
            'list' => $empmasterlists->total(),
            'empmasterlists' => $empmasterlists,
            'filter' => $filter,
        ], 200);
    }

    public function getHead(Request $request){
        $head = Unit::selectRaw("CONCAT(users.fname, ' ', users.lname) as head")
                    ->leftJoin('users', 'units.idhead', '=', 'users.id')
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

            $user = User::where('empid', $empid)->first();

            if ($user) {
                $user->pic = $filename;
                $user->save();
                
                return response()->json(['success' => true, 'filename' => $filename], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Employee not found'], 404);
            }
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }

    public function updateEmployee(Request $request){
        if(isset($request->status) && $request->status == 3){
           $status = User::where('id', $request->id)->update(['status' => $request->status]);
           if($status){
                AccountJob::where('userid', $request->id)->update(['sdate' => $request->sdate]);
           }
        }

        if($request->currentTab === 'personal'){
            $validator = Validator::make($request->all(), [
                'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($request->id),],
                'empid' => ['required', 'string', Rule::unique('users', 'empid')->ignore($request->id),],
            ]);

            if($validator->fails()){
                return response()->json([
                    'validation_errors'=>$validator->messages(),
                ], 422);
            }else{
                User::where('id', $request->id)->update(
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
                    AccountJob::where('userid', $request->id)->update(['sdate' => null]);
                }
            }
        }

        if($request->currentTab === 'assignment'){
            AccountJob::where('userid', $request->id)->update(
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
            User::where('id', $request->id)->update(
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

        return response()->json([
            'status' => 200,
            'tab' => $request->currentTab,
            'message' => 'Upadated Successfully',
        ], 200);
    }
}
