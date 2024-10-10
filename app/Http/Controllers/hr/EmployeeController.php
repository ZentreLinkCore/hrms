<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index(Request $request){
        $empid = $request->input('empid');
        $position = $request->input('position');
        $unit = $request->input('unit');

        $query = DB::table('vw_users_details')->select('access_type', 'empid', 'fullname', 'email', 'position', 'contact_number', 'status');

        if (isset($empid)) {
            $query->where('empid', $empid);
        }
        if (isset($position)) {
            $query->where('pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('unit_id', $unit);
        }

        $employees = $query->paginate(20);

        foreach ($employees as $employee) {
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
                             'email', 'contact_number', 'emergency_name', 'emergency_number', 'unit', 'unit_id', 'position', 'pos_id',
                             'status')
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

        return response()->json([
            'employee' => $employee,
            'position' => isset($positions) ? $positions : [],
            'classification' => isset($classifications) ? $classifications : [],
        ]);
    }

    public function getEmployeeMasterlist(Request $request) {
        $empid = $request->input('empid');
        $position = $request->input('position');
        $unit = $request->input('unit');
        $perPage = $request->input('per_page', 10);

        $query = DB::table('vw_users_details')->select('access_type', 'empid', 'fullname', 'email', 'position', 'contact_number', 'status');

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
        // print_r($empmasterlists);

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

        $query = DB::table('vw_users_details')->select('empid', 'fullname', 'unit', 'position', 'hire_date');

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
    
}
