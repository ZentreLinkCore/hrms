<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index(){
        $employees = DB::table('vw_users_details')->select('access_type', 'empid', 'fullname', 'email', 'position', 'contact_number', 'status')->get();

        foreach ($employees as $employee) {
            if ($employee->status === 1) {
                $employee->status = 'active';
            } elseif ($employee->status === 2) {
                $employee->status = 'inactive';
            } else {
                $employee->status = 'resign';
            }
        }
        
        return response()->json([
            'employees' => $employees,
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

        $positions = GlobalController::position();
        $classifications = GlobalController::classification();

        $positionOption = [];
        foreach($positions as $position){
            $positionOption[] = array(
                'value' => $position->id,
                'label' => $position->name,
            );
        }

        $unitsOption = [];
        foreach($classifications as $classification){
            $unitsOption[] = array(
                'value' => $classification->id,
                'label' => $classification->name,
            );
        }

        return response()->json([
            'employee' => $employee,
            'position' => $positionOption,
            'classification' => $unitsOption
        ]);
    }
}
