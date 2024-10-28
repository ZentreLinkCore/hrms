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

        $query = DB::table('vw_users_details')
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
        $classifications = GlobalController::getFilterUnits();
        $positions = GlobalController::getFilterPosition();

        foreach($resigned as $resignee) {
            if (isset($resignee->idlvl)) {
                $resignee->joblvl = $joblvl[$resignee->idlvl];
            }
            if (isset($resignee->unit_id)) {
                $resignee->bunits = $classifications[$resignee->unit_id];
            }
            if (isset($resignee->pos_id)) {
                $resignee->position = $positions[$resignee->pos_id];
            }
        }

        $filter['employees'] = GlobalController::getFilterResignee();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $resigned->total(),
            'resigned' => $resigned,
            'filter' => $filter,
            'column' => count($selectedColumns),
        ]);
    }
}
