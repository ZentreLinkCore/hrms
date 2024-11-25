<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\Awards;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AwardsController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $title = $request->input('title');
        $from = $request->input('from');
        $to = $request->input('to');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['a.id', 'a.empid', 'a.fullname', 'a.status', 'a.idlvl', 'a.unit_id', 'a.pos_id'];

        $query = DB::table('vw_accounts_details as a')
                ->select($selectedColumns)
                ->leftJoin('accountawards as b', 'a.id', '=', 'b.idacct')
                ->where('a.id', '!=', 1)
                ->whereNotNull('title')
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
        if (!empty($title)) {
            $query->where('b.title', 'like',  '%'.$title.'%');
        };
        if (!empty($from) && isset($to)) {
            $query->whereBetween('b.date', [$from, $to]);
        };

        $award = $query->paginate($entries);

        $joblvl = GlobalController::getFilterJoblvl();
        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        foreach($award as $awards) {
            if (isset($awards->id)) {
                $awards->title = Awards::awards($awards->id);
            }

            if ($awards->status == 1) {
                $awards->status = 'Active';
            } else if ($awards->status == 2) {
                $awards->status = 'Inactive';
            } else {
                $awards->status = 'Resigned';
            }

            if (isset($awards->idlvl)) {
                $values = array_column($joblvl, 'value');
                $index = array_search($awards->idlvl, $values);
                $awards->joblvl = $joblvl[$index]['label'];
            }
            if (isset($awards->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($awards->unit_id, $values);
                $awards->unitsname = $filter['units'][$index]['label'];
            }
            if (isset($awards->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($awards->pos_id, $values);
                $awards->positionname = $filter['positions'][$index]['label'];
            }
        }

        return response()->json([
            'list' => $award->total(),
            'award' => $award,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);

    }
}
