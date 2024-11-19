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
        if (isset($bdatefrom) && isset($bdateto)) {
            $query->whereBetween('bdate', [$bdatefrom, $bdateto]);
        }

        $birthdates = $query->paginate($entries);

        $joblvl = GlobalController::getFilterJoblvl();
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['employees'] = GlobalController::getFilterEmployees();

        foreach ($birthdates as $birthdate) {
            if (isset($birthdate->idlvl)) {
                $values = array_column($joblvl, 'value');
                $index = array_search($birthdate->idlvl, $values);
                $birthdate->joblvl = $joblvl[$index]['label'];
            }
            if (isset($birthdate->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($birthdate->unit_id, $values);
                $birthdate->unit = $filter['units'][$index]['label'];

            }
            if (isset($birthdate->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($birthdate->pos_id, $values);
                $birthdate->position = $filter['positions'][$index]['label'];
            }
        }

        return response()->json([
            'list' => $birthdates->total(),
            'birthdate' => $birthdates,
            'filter' => $filter,
            'column' => count($selectedColumns),
        ]);
    }
}
