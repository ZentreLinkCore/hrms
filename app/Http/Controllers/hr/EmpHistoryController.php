<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpHistoryController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $entries = $request->input('entries', 10);

        $seletedColumns = ['id', 'empid', 'fullname', 'idlvl'];

        $query = DB::table('vw_users_details')
                    ->select($seletedColumns)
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

        $emphistory = $query->paginate($entries);

        $joblvl = GlobalController::getFilterJoblvl();

        foreach($emphistory as $emphistorydata) {
            if (isset($emphistorydata->idlvl)) {
                $emphistorydata->joblvl = $joblvl[$emphistorydata->idlvl];
            }
            if (isset($emphistorydata->id)) {
                $empHistory = DB::table('work_experience')
                              ->select('position', 'company', 'address', 'from', 'to')
                              ->where('userid', $emphistorydata->id)
                              ->get();
        
                $emphistorydata->emphist_data = $empHistory->isNotEmpty() ? $empHistory : collect([]);
            }else{
                $emphistorydata->emphist_data = collect([]);
            }
        }

        // print_r($educdata);

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $emphistory->total(),
            'emphistory' => $emphistory,
            'filter' => $filter,
            'column' => count($seletedColumns),
        ]);
    }
}
