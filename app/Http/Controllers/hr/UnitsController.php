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

        $query = DB::table('vw_accounts_details')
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
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['employees'] = GlobalController::getFilterEmployees();

        foreach ($bunits as $bunit) {
            if (isset($bunit->idlvl)) {
                $values = array_column($joblvl, 'value');
                $index = array_search($bunit->idlvl, $values);
                $bunit->joblvl = $joblvl[$index]['label'];
            }
            if (isset($bunit->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($bunit->unit_id, $values);
                $bunit->unit = $filter['units'][$index]['label'];

            }
            if (isset($bunit->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($bunit->pos_id, $values);
                $bunit->position = $filter['positions'][$index]['label'];
            }
        }

        return response()->json([
            'list' => $bunits->total(),
            'bunits' => $bunits,
            'filter' => $filter,
            'column' => count($seletedColumns),
        ]);
    }
}
