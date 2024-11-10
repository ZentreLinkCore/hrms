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
                ->leftJoin('vw_accounts_details as u', 'ts.idacct', '=', 'u.id')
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
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['employees'] = GlobalController::getFilterEmployees();

        foreach ($dailytemp as $temp) {
            if (isset($temp->idlvl)) {
                $values = array_column($joblvl, 'value');
                $index = array_search($temp->idlvl, $values);
                $temp->joblvl = $joblvl[$index]['label'];
            }
            if (isset($temp->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($temp->unit_id, $values);
                $temp->unit = $filter['units'][$index]['label'];

            }
            if (isset($temp->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($temp->pos_id, $values);
                $temp->position = $filter['positions'][$index]['label'];
            }
        }
        
        return response()->json([
            'list' => $dailytemp->total(),
            'dailytemp' => $dailytemp,
            'filter' => $filter,
            'column' => count($columnNames),
        ], 200);
    }
}
