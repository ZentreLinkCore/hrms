<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResignedController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $resignfrom = $request->input('resignfrom');
        $resignto = $request->input('resignto');
        $perPage = $request->input('per_page', 10);

        $selectedColumns = ['empid', 'fullname', 'idlvl', 'unit_id', 'pos_id', 'hire_date', 'separation_date'];

        $query = DB::table('vw_accounts_details')
                    ->select($selectedColumns)
                    ->where('status', 3)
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
        if (isset($resignfrom) && isset($resignto)) {
            $query->whereBetween('separation_date', [$resignfrom, $resignto]);
        }

        $resigned = $query->paginate($perPage);

        $joblvl = GlobalController::getFilterJoblvl();
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['employees'] = GlobalController::getFilterEmployees();

        foreach ($resigned as $resign) {
            if (isset($resign->idlvl)) {
                $values = array_column($joblvl, 'value');
                $index = array_search($resign->idlvl, $values);
                $resign->joblvl = $joblvl[$index]['label'];
            }
            if (isset($resign->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($resign->unit_id, $values);
                $resign->unit = $filter['units'][$index]['label'];

            }
            if (isset($resign->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($resign->pos_id, $values);
                $resign->position = $filter['positions'][$index]['label'];
            }
        }

        return response()->json([
            'list' => $resigned->total(),
            'resigned' => $resigned,
            'filter' => $filter,
            'column' => count($selectedColumns),
        ]);
    }
}
