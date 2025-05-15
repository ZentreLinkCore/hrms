<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\SchoolBackground;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EducAttainController extends Controller
{
    public function index(Request $request){
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('unit');
        $sort = $request->input('sort') ?? 'asc';

        $query = DB::table('vw_accounts_details')
                  ->select('access_type', 'profile', 'empid', 'fullname', 'email', 'pos_id', 'unit_id', 'contact_number', 'gender', 'status')
                  ->where('id', '!=', 1)
                  ->orderBy('vw_accounts_details.fullname', $sort);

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
            if (isset($employee->unit_id)) {
                $values = array_column($filter['units'], 'id');
                $index = array_search($employee->unit_id, $values);
                $employee->bunit = $filter['units'][$index]['text'];
            }

            if ($employee->status === 1) {
                $employee->status_str = 'Active';
            } elseif ($employee->status === 2) {
                $employee->status_str = 'Inactive';
            } else {
                $employee->status_str = 'Resigned';
            }
        }
                
        return response()->json([
            'list' => $employees->total(),
            'employees' => $employees,
            'filter' => $filter,
        ], 200);
    }
}