<?php

namespace App\Http\Controllers\hr\position;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PositionController extends Controller
{
    public function index(Request $request) {
        $position = $request->input('position');
        $status = $request->input('status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id', 'unitid', 'name', 'status'];

        $query = DB::table('positions')->orderBy('id', 'asc');

        if (isset($status)) {
            // gamit para filtering
            $query->where('status', '=', $status);
        } else {
            // default
            $query->where('status', '=', 1);
        }

        // filtering
        if (isset($position)) {
            $query->where('id', '=', $position);
        }

        $position = $query->paginate($entries);

        $units = GlobalController::getFilterUnits();

        foreach ($position as $pos_item) {
            if (isset($pos_item->unitid)) {
                $pos_item->unitname = $units[$pos_item->unitid];
            }

            if ($pos_item->status == 1) {
                $pos_item->statusname = 'Active';
            }else{
                $pos_item->statusname = 'Disable';
            }
        }

        $filter['position'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $position->total(),
            'position' => $position,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }
}
