<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index(Request $request){
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('unit');

        $query = DB::table('vw_users_details')->select('access_type', 'empid', 'fullname', 'email', 'pos_id', 'contact_number', 'status');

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
                    ->select('empid', 'fname','lname','mname','suffix','nickname','gender','bdate','birth_place','civil_status',
                             'dependents', 'spouse', 'nationality', 'religion', 'bloodtype', 'height_ft', 'height_inch', 'weight',
                             'addr_street', 'addr_area', 'addr_city', 'addr_prov', 'addr_code', 'address',
                             'per_street', 'per_area', 'per_city', 'per_prov', 'per_code', 'addr_flag',
                             'email', 'contact_number', 'emergency_name', 'emergency_number', 'unit_id', 'pos_id', 'emptype_id', 
                             'laborid', 'idlvl', 'wshift_id', 'wshifttype_id', 'hire_date', 'regular_date', 'separation_date', 'status')
                    ->where('empid', $request->empid)->first();
        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        if (!empty($employee->status) && $employee->status === 1) {
            $employee->status = 'active';
        } elseif (!empty($employee->status) && $employee->status === 2) {
            $employee->status = 'inactive';
        } else {
            $employee->status = 'resign';
        }

        $positions = GlobalController::getFilterPosition();
        $classifications = GlobalController::getFilterUnits();
        $empstat = GlobalController::getFilterEmployeeStatus();
        $joblvl = GlobalController::getFilterJoblvl();
        $wshift = GlobalController::getFilterShift();
        $laborTypes = config('const.labor_type');
        $shiftTypes = config('const.shift_type');

        $unit = Unit::head($employee->unit_id);
        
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
        
        $options = array(
            'position' => $positions,
            'classification' => $classifications,
            'empstat' => $empstat,
            'joblvl' => $joblvl,
            'wshift' => $wshift,
            'shifttype' => $shiftTypes,
            'labortypes' => $laborTypes,
        );

        return response()->json([
            'employee' => $employee,
            'options' => !empty($options) ? $options : [], 
        ]);
    }


    public function getEmployeeMasterlist(Request $request) {
        $empid = $request->input('empid');
        $position = $request->input('position');
        $unit = $request->input('unit');
        $perPage = $request->input('per_page', 10);

        $query = DB::table('vw_users_details')
                ->select('empid', 'lname', 'fname', 'mname', 'contact_number', 'status', 'idlvl');

        if (isset($empid)) {
            $query->where('empid', $empid);
        }
        if (isset($position)) {
            $query->where('pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('unit_id', $unit);
        }

        $empmasterlists = $query->paginate($perPage);

        $joblvl = GlobalController::getFilterJoblvl();
        // print_r($joblvl);

        foreach ($empmasterlists as $masterlists) {
            if (isset($masterlists->idlvl)) {
                $masterlists->joblvl = $joblvl[$masterlists->idlvl];
            }
        }
        print_r($masterlists->idlvl);

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();
    
        return response()->json([
            'list' => $empmasterlists->total(),
            'empmasterlist' => $empmasterlists,
            'filter' => $filter,
        ], 200);
    }

    public function getHiredDates(Request $request){
        $empid = $request->input('empid');
        $position = $request->input('position');
        $unit = $request->input('unit');
        $hiredfrom = $request->input('hiredfrom');
        $hiredto = $request->input('hiredto');
        $perPage = $request->input('per_page', 10);

        $query = DB::table('vw_users_details')->select('empid', 'fullname', 'hire_date');

        if (isset($empid)) {
            $query->where('empid', $empid);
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

        // dump($query->toSql());

        $hireddates = $query->paginate($perPage);
        // dump($hireddates);

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();
        
        return response()->json([
            'list' => $hireddates->total(),
            'hireddates' => $hireddates,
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
    
}
