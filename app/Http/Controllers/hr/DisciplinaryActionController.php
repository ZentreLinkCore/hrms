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

        $seletedColumns = ['id', 'empid', 'fullname'];

        $query = DB::table('vw_accounts_details')
                ->select($seletedColumns)
                ->where('id', '!=', 1)
                ->orderBy('fullname', 'asc')
                ->whereExists(function ($subquery) use ($type, $from, $to) {
                    $subquery->select(DB::raw(1))
                             ->from('accountdiscipaction')
                             ->whereColumn('accountdiscipaction.idacct', 'vw_accounts_details.id');
                             if (isset($type)) {
                                $subquery->where('accountdiscipaction.discip_action', 'like', "%{$type}%");
                             };
                             if (isset($from) && isset($to)) {
                                $subquery->whereBetween('accountdiscipaction.sdate', [$from, $to]);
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

        $discaction = $query->paginate($entries);

        foreach($discaction as $list) {
            if (isset($list->id)) {
                $list->action = DisciplinaryActionModel::discipaction($list->id);
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $discaction->total(),
            'd_action' => $discaction,
            'filter' => $filter,
            'column' => count($seletedColumns)
        ]);
    }
}
