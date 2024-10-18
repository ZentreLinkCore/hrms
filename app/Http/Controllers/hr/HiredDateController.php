<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HiredDateController extends Controller
{
    public function index(Request $request){
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $hiredfrom = $request->input('hiredfrom');
        $hiredto = $request->input('hiredto');
        $entries = $request->input('entries', 10);

        $query = DB::table('vw_users_details')
                ->select('empid', 'fullname', 'hire_date', 'idlvl', 'unit_id', 'pos_id')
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
        if (isset($hiredfrom) && isset($hiredto)) {
            $query->whereBetween('hire_date', [$hiredfrom, $hiredto]);
        }

        $hireddates = $query->paginate($entries);

        $columnNames = ['empid', 'fullname', 'hire_date', 'idlvl', 'unit_id', 'pos_id'];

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
            'column' => count($columnNames),
        ], 200);
    }
}
