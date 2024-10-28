<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BirthdateController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input(key: 'position');
        $unit = $request->input('units');
        $bdatefrom = $request->input('bdatefrom');
        $bdateto = $request->input('bdateto');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['empid', 'fullname', 'idlvl', 'unit_id', 'pos_id', 'bdate'];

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
        if (isset($bdatefrom) && isset($bdateto)) {
            $query->whereBetween('bdate', [$bdatefrom, $bdateto]);
        }

        $birthdates = $query->paginate($entries);

        $joblvl = GlobalController::getFilterJoblvl();
        $classifications = GlobalController::getFilterUnits();
        $positions = GlobalController::getFilterPosition();

        foreach($birthdates as $birthdate) {
            if (isset($birthdate->idlvl)) {
                $birthdate->joblvl = $joblvl[$birthdate->idlvl];
            }
            if (isset($birthdate->unit_id)) {
                $birthdate->bunit = $classifications[$birthdate->unit_id];
            }
            if (isset($birthdate->pos_id)) {
                $birthdate->position = $positions[$birthdate->pos_id];
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $birthdates->total(),
            'birthdate' => $birthdates,
            'filter' => $filter,
            'column' => count($selectedColumns),
        ]);
    }
}
