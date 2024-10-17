<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DailyTemperatureController extends Controller
{
    public function index(Request $request){
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $hiredfrom = $request->input('hiredfrom');
        $hiredto = $request->input('hiredto');
        $entries = $request->input('entries', 10);

        $query = DB::table('timesheet as ts')
                ->leftJoin('vw_users_details as u', 'ts.userid', '=', 'u.id')
                ->select('u.empid', 'u.fullname', 'u.unit_id', 'ts.date', 'ts.temp')
                ->where('u.id', '!=', 1)
                ->orderBy('ts.date', 'desc');

        // if (isset($id)) {
        //     $query->where('id', $id);
        // }
        // if (isset($position)) {
        //     $query->where('pos_id', $position);
        // }
        // if (isset($unit)) {
        //     $query->where('unit_id', $unit);
        // }
        // if (isset($hiredfrom) && isset($hiredto)) {
        //     $query->whereBetween('hire_date', [$hiredfrom, $hiredto]);
        // }

        $dailytemp = $query->paginate($entries);

        $joblvl = GlobalController::getFilterJoblvl();
        $classifications = GlobalController::getFilterUnits();
        $positions = GlobalController::getFilterPosition();

        foreach ($dailytemp as $dailytemperature) {
            // if (isset($dailytemperature->idlvl)) {
            //     $dailytemperature->joblvl = $joblvl[$dailytemperature->idlvl];
            // }
            if (isset($dailytemperature->unit_id)) {
                $dailytemperature->bunits = $classifications[$dailytemperature->unit_id];
            }
            // if (isset($dailytemperature->pos_id)) {
            //     $dailytemperature->position = $positions[$dailytemperature->pos_id];
            // }
        }

        // $filter['employees'] = GlobalController::getFilterEmployees();
        // $filter['positions'] = GlobalController::getFilterPosition();
        // $filter['units'] = GlobalController::getFilterUnits();
        
        return response()->json([
            'list' => $dailytemp->total(),
            'dailytemp' => $dailytemp,
            // 'filter' => $filter,
        ], 200);
    }
}
