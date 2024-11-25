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

        $compbenefits = $query->paginate($entries);

        $joblvl = GlobalController::getFilterJoblvl();
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['employees'] = GlobalController::getFilterEmployees();

        foreach ($compbenefits as $benefits) {
            if (isset($benefits->idlvl)) {
                $values = array_column($joblvl, 'value');
                $index = array_search($benefits->idlvl, $values);
                $benefits->joblvl = $joblvl[$index]['label'];
            }
            if (isset($benefits->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($benefits->unit_id, $values);
                $benefits->unit = $filter['units'][$index]['label'];

            }
            if (isset($benefits->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($benefits->pos_id, $values);
                $benefits->position = $filter['positions'][$index]['label'];
            }
        }

        return response()->json([
            'list' => $compbenefits->total(),
            'compbenefits' => $compbenefits,
            'filter' => $filter,
            'column' => count($selectedColumns),
        ]);
    }
}
