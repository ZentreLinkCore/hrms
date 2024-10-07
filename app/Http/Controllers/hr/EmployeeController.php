<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\Unit;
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
                             'emptype', 'emptype_id', 'labortype', 'laborid', 'joblvltype', 'idlvl', 'status')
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

        $unit = Unit::head($employee->unit_id);
        
        if(isset($unit->head)){
            $employee->head = $unit->head;
        }

        return response()->json([
            'employee' => $employee,
            'position' => $positions,
            'classification' => $classifications,
            'empstat' => $empstat,
            'joblvl' => $joblvl,
        ]);
    }

    public function getEmployeeMasterlist(Request $request) {
        $limit = $request->input('limit', 10);
        $offset = $request->input('offset', 0);
        $searchEmployee = $request->input('searchEmployee', '');
        $searchPosition = $request->input('searchPosition', '');
        $searchClassification = $request->input('searchClassification', '');
        // $searchJoblvl = $request->input('searchJoblvl', '');
        // $searchAccountStat = $request->input('searchAccountStat', '');
        $searchEmpType = $request->input('searchEmpType', '');
    
        $empmasterlists = DB::table('vw_users_details')
            ->where(function ($query) use ($searchEmployee) {
                if ($searchEmployee) {
                    $query->where('id',  $searchEmployee );
                }
            })
            ->where(function ($query) use ($searchPosition) {
                if ($searchPosition) {
                    $query->where('pos_id', $searchPosition);
                }
            })
            ->where(function ($query) use ($searchClassification) {
                if ($searchClassification) {
                    $query->where('unit_id', $searchClassification);
                }
            })
            ->where(function ($query) use ($searchEmpType) {
                if ($searchEmpType) {
                    $query->where('status', $searchEmpType);
                }
            })
            ->skip($offset)
            ->take($limit)
            ->get();
    
        return response()->json([
            'empmasterlist' => $empmasterlists,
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
