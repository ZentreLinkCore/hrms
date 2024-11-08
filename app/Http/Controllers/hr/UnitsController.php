<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UnitsController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $entries = $request->input('entries', 10);

        $seletedColumns = ['empid', 'fullname', 'idlvl', 'unit_id', 'pos_id'];

        $query = DB::table('vw_users_details')
                    ->select($seletedColumns)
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

        $bunits = $query->paginate($entries);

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
            'column' => count($seletedColumns),
        ]);
    }
}
