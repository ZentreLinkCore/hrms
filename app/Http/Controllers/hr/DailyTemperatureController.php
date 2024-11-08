<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DailyTemperatureController extends Controller
{
    public function index(Request $request){
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $datefrom = $request->input('datefrom');
        $dateto = $request->input('dateto');
        $entries = $request->input('entries', 10);

        $query = DB::table('timesheet as ts')
                ->leftJoin('vw_users_details as u', 'ts.userid', '=', 'u.id')
                ->select('u.empid', 'u.fullname', 'u.unit_id', 'ts.date', 'ts.temp', 'u.pos_id')
                ->where('u.id', '!=', 1)
                ->orderBy('fullname', 'asc');

        if (isset($datefrom) && isset($dateto)) {
            // gamit para filtering
            $query->whereBetween('ts.date', [$datefrom, $dateto]);
        } else {
            // default
            $query->where('ts.date', '=', Carbon::today()->toDateString());
        }
        
        if (isset($id)) {
            $query->where('u.id', $id);
        }
        if (isset($position)) {
            $query->where('u.pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('u.unit_id', $unit);
        }
        if (isset($datefrom) && isset($dateto)) {
            $query->whereBetween('ts.date', [$datefrom, $dateto]);
        }

        $dailytemp = $query->paginate($entries);

        $columnNames = ['empid', 'fullname', 'unit_id', 'date', 'temp', 'pos_id'];

        $joblvl = GlobalController::getFilterJoblvl();
        $classifications = GlobalController::getFilterUnits();
        $positions = GlobalController::getFilterPosition();

        foreach ($dailytemp as $dailytemperature) {
            if (isset($dailytemperature->idlvl)) {
                $dailytemperature->joblvl = $joblvl[$dailytemperature->idlvl];
            }
            if (isset($dailytemperature->unit_id)) {
                $dailytemperature->bunits = $classifications[$dailytemperature->unit_id];
            }
            if (isset($dailytemperature->pos_id)) {
                $dailytemperature->position = $positions[$dailytemperature->pos_id];
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();
        
        return response()->json([
            'list' => $dailytemp->total(),
            'dailytemp' => $dailytemp,
            'filter' => $filter,
            'column' => count($columnNames),
        ], 200);
    }
}
