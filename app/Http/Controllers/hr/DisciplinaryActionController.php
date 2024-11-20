<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\DisciplinaryActionModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisciplinaryActionController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $type = $request->input('type');
        $from = $request->input('from');
        $to = $request->input('to');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['a.id', 'a.empid', 'a.fullname', 'a.status', 'a.idlvl', 'a.unit_id', 'a.pos_id'];

        $query = DB::table('vw_accounts_details AS a')
                ->select($selectedColumns)
                ->leftJoin('accountdiscipaction AS b', 'a.id', '=', 'b.idacct')
                ->where('a.id', '!=', 1)
                ->whereNotNull('discip_action')
                ->groupBy('a.id', 'a.idlvl', 'a.unit_id', 'a.pos_id')
                ->orderBy('fullname', 'asc');

        if (isset($id)) {
            $query->where('a.id', $id);
        }
        if (isset($position)) {
            $query->where('a.pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('a.unit_id', $unit);
        }
        if (!empty($type)) {
            $query->where('b.discip_action', 'like',  '%'.$type.'%');
        };
        if (!empty($from) && isset($to)) {
            $query->whereBetween('b.sdate', [$from, $to]);
        };

        $discaction = $query->paginate($entries);
        
        $joblvl = GlobalController::getFilterJoblvl();
        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        foreach($discaction as $list) {
            if (isset($list->id)) {
                $list->action = DisciplinaryActionModel::discipaction($list->id);
            }

            if ($list->status == 1) {
                $list->status = 'Active';
            } else if ($list->status == 2) {
                $list->status = 'Inactive';
            } else {
                $list->status = 'Resigned';
            }

            if (isset($list->idlvl)) {
                $values = array_column($joblvl, 'value');
                $index = array_search($list->idlvl, $values);
                $list->joblvl = $joblvl[$index]['label'];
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
            'list' => $discaction->total(),
            'd_action' => $discaction,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }
}
