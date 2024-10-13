<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\Unit;
use App\Models\User;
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
                             'laborid', 'idlvl', 'wshift_id', 'wshifttype_id', 'hire_date', 'regular_date', 'separation_date', 'access_type_id', 'access_type', 'site', 'status')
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

        if (isset($employee->laborid)) {
            $employee->labortype = $laborTypes[$employee->laborid];
        }

        if (isset($employee->wshift_id)) {
            $employee->wshift = $wshift[$employee->wshift_id];
        }

        if ($employee->wshifttype_id) {
            $employee->wshifttype = $shiftTypes[$employee->wshifttype_id];
        }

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
        );

        return response()->json([
            'employee' => $employee,
            'options' => !empty($options) ? $options : [], 
        ]);
    }


    public function getEmployeeMasterlist(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('unit');
        $joblvl = $request->input('joblvl');
        $emptype = $request->input('emptype');
        $perPage = $request->input('per_page', 10);

        $query = DB::table('vw_users_details')
                ->select('empid', 'lname', 'fname', 'mname', 'contact_number', 'status', 'idlvl', 'gender', 'pos_id', 'hire_date', 'regular_date',
                        'separation_date', 'unit_id', 'years_of_service', 'tin_no', 'sss_no', 'philhealth_no', 'hdmf_no', 'bank_acc_no', 'emptype_id', 'status');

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
        if (isset($emptype)) {
            $query->where('emptype_id', $emptype);
        }


        $empmasterlists = $query->paginate($perPage);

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

    public function getHiredDates(Request $request){
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('unit');
        $hiredfrom = $request->input('hiredfrom');
        $hiredto = $request->input('hiredto');
        $perPage = $request->input('per_page', 10);

        $query = DB::table('vw_users_details')->select('empid', 'fullname', 'hire_date', 'idlvl', 'unit_id', 'pos_id');

        if (isset($id)) {
            $query->where('id', $id);
        }
        if (isset($position)) {
            $query->where('pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('unit_id', $unit);
        }
        if (isset($hiredfrom) && isset($hiredto)) {
            $query->whereBetween('hire_date', [$hiredfrom, $hiredto]);
        }

        $hireddates = $query->paginate($perPage);

        $joblvl = GlobalController::getFilterJoblvl();
        $classifications = GlobalController::getFilterUnits();
        $positions = GlobalController::getFilterPosition();

        foreach ($hireddates as $hireddate) {
            if (isset($hireddate->idlvl)) {
                $hireddate->joblvl = $joblvl[$hireddate->idlvl];
            }
            if (isset($hireddate->unit_id)) {
                $hireddate->unit = $classifications[$hireddate->unit_id];
            }
            if (isset($hireddate->pos_id)) {
                $hireddate->position = $positions[$hireddate->pos_id];
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();
        
        return response()->json([
            'list' => $hireddates->total(),
            'hireddates' => $hireddates,
            'filter' => $filter,
        ], 200);
    }

    public function getBirthdate(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('unit');
        $bdatefrom = $request->input('bdatefrom');
        $bdateto = $request->input('bdateto');
        $perPage = $request->input('per_page', 10);

        $query = DB::table('vw_users_details')->select('empid', 'fullname', 'idlvl', 'unit_id', 'pos_id', 'bdate');
        if (isset($id)) {
            $query->where('id', $id);
        }
        if (isset($position)) {
            $query->where('pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('unit_id', $unit);
        }
        if (isset($bdatefrom) && isset($bdateto)) {
            $query->whereBetween('bdate', [$bdatefrom, $bdateto]);
        }

        $birthdates = $query->paginate($perPage);

        $joblvl = GlobalController::getFilterJoblvl();
        $classifications = GlobalController::getFilterUnits();
        $positions = GlobalController::getFilterPosition();

        foreach($birthdates as $birthdate) {
            if (isset($birthdate->idlvl)) {
                $birthdate->joblvl = $joblvl[$birthdate->idlvl];
            }
            if (isset($birthdate->unit_id)) {
                $birthdate->bunit = $classifications[$birthdate->unit_id];
            }
            if (isset($birthdate->pos_id)) {
                $birthdate->position = $positions[$birthdate->pos_id];
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $birthdates->total(),
            'birthdate' => $birthdates,
            'filter' => $filter,
        ]);
    }
    
    public function getContacts(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('unit');
        $perPage = $request->input('per_page', 10);

        $query = DB::table('vw_users_details')
                    ->select('empid', 'fullname', 'idlvl', 'unit_id', 'pos_id', 'address', 'contact_number', 'email');
        if (isset($id)) {
            $query->where('id', $id);
        }
        if (isset($position)) {
            $query->where('pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('unit_id', $unit);
        }

        $contacts = $query->paginate($perPage);

        $joblvl = GlobalController::getFilterJoblvl();
        $classifications = GlobalController::getFilterUnits();
        $positions = GlobalController::getFilterPosition();

        foreach($contacts as $contact) {
            if (isset($contact->idlvl)) {
                $contact->joblvl = $joblvl[$contact->idlvl];
            }
            if (isset($contact->unit_id)) {
                $contact->bunit = $classifications[$contact->unit_id];
            }
            if (isset($contact->pos_id)) {
                $contact->position = $positions[$contact->pos_id];
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $contacts->total(),
            'contact' => $contacts,
            'filter' => $filter,
        ]);
    }

    public function getBUnits(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('unit');
        $perPage = $request->input('per_page', 10);

        $query = DB::table('vw_users_details')
                    ->select('empid', 'fullname', 'idlvl', 'unit_id', 'pos_id');
        if (isset($id)) {
            $query->where('id', $id);
        }
        if (isset($position)) {
            $query->where('pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('unit_id', $unit);
        }

        $bunits = $query->paginate($perPage);

        $joblvl = GlobalController::getFilterJoblvl();
        $classifications = GlobalController::getFilterUnits();
        $positions = GlobalController::getFilterPosition();

        foreach($bunits as $bunit) {
            if (isset($bunit->idlvl)) {
                $bunit->joblvl = $joblvl[$bunit->idlvl];
            }
            if (isset($bunit->unit_id)) {
                $bunit->bunit = $classifications[$bunit->unit_id];
            }
            if (isset($bunit->pos_id)) {
                $bunit->position = $positions[$bunit->pos_id];
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $bunits->total(),
            'bunits' => $bunits,
            'filter' => $filter,
        ]);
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
            }
        }

        return response()->json([
            'status' => 200,
            'tab' => $request->currentTab,
            'message' => 'Upadated Successfully',
        ], 200);
    }
}
