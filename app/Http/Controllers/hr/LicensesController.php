<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\LicensesModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LicensesController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $type = $request->input('type');
        $number = $request->input('number');
        $entries = $request->input('entries', 10);

        $seletedColumns = ['id', 'empid', 'fullname', 'idlvl', 'status', 'unit_id', 'pos_id'];

        $query = DB::table('vw_accounts_details')
                ->select($seletedColumns)
                ->where('id', '!=', 1)
                ->orderBy('fullname', 'asc')
                ->whereExists(function ($subquery) use ($type, $number) {
                    $subquery->select(DB::raw(1))
                             ->from('licenses')
                             ->whereColumn('licenses.idacct', 'vw_accounts_details.id');
                             if (isset($type)) {
                                $subquery->where('licenses.type', 'like', "%{$type}%");
                             };
                             if (isset($number)) {
                                $subquery->where('licenses.number', 'like', "%{$number}%");
                             };
                });
        
        if (isset($id)) {
            $query->where('id', $id);
        }
        if (isset($position)) {
            $query->where('pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('unit_id', $unit);
        }
        
        $licenses = $query->paginate($entries);
        
        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        foreach($licenses as $list) {
            if (isset($list->id)) {
                $list->license = LicensesModel::licenses($list->id);
            }

            if ($list->status == 1) {
                $list->status = 'Active';
            } else if ($list->status == 2) {
                $list->status = 'Inactive';
            } else {
                $list->status = 'Resigned';
            }

            if (isset($list->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($list->unit_id, $values);
                $list->unitsname = $filter['units'][$index]['label'];
            }
            if (isset($list->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($list->pos_id, $values);
                $list->positionname = $filter['positions'][$index]['label'];
            }

        }

        return response()->json([
            'list' => $licenses->total(),
            'licenses' => $licenses,
            'filter' => $filter,
            'column' => count($seletedColumns)
        ]);
    }
}
