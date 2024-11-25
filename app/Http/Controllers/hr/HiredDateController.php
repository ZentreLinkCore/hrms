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

        $selectedColumns = ['empid', 'fullname', 'hire_date', 'idlvl', 'unit_id', 'pos_id'];

        $query = DB::table('vw_accounts_details')
                ->select($selectedColumns)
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
        if (isset($hiredfrom) && isset($hiredto)) {
            $query->whereBetween('hire_date', [$hiredfrom, $hiredto]);
        }

        $hireddates = $query->paginate($entries);

        $joblvl = GlobalController::getFilterJoblvl();
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['employees'] = GlobalController::getFilterEmployees();

        foreach ($hireddates as $hireddate) {
            if (isset($hireddate->idlvl)) {
                $values = array_column($joblvl, 'value');
                $index = array_search($hireddate->idlvl, $values);
                $hireddate->joblvl = $joblvl[$index]['label'];
            }
            if (isset($hireddate->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($hireddate->unit_id, $values);
                $hireddate->unit = $filter['units'][$index]['label'];

            }
            if (isset($hireddate->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($hireddate->pos_id, $values);
                $hireddate->position = $filter['positions'][$index]['label'];
            }
        }
        
        return response()->json([
            'list' => $hireddates->total(),
            'hireddates' => $hireddates,
            'filter' => $filter,
            'column' => count($selectedColumns),
        ], 200);
    }
}
