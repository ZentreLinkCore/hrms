<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompAndBenefitsController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['empid', 'fullname', 'idlvl', 'unit_id', 'pos_id', 'hire_date', 'regular_date', 'salary'];

        $query = DB::table('vw_users_details')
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

        $compbenefits = $query->paginate($entries);

        $joblvl = GlobalController::getFilterJoblvl();
        $classifications = GlobalController::getFilterUnits();
        $positions = GlobalController::getFilterPosition();

        foreach($compbenefits as $compben) {
            if (isset($compben->idlvl)) {
                $compben->joblvl = $joblvl[$compben->idlvl];
            }
            if (isset($compben->unit_id)) {
                $compben->bunits = $classifications[$compben->unit_id];
            }
            if (isset($compben->pos_id)) {
                $compben->position = $positions[$compben->pos_id];
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $compbenefits->total(),
            'compbenefits' => $compbenefits,
            'filter' => $filter,
            'column' => count($selectedColumns),
        ]);
    }
}
