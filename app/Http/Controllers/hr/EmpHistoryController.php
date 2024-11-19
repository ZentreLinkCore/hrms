<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\WorkExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpHistoryController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $company = $request->input('company');
        $prev_position = $request->input('prev_position');
        $entries = $request->input('entries', 10);

        $seletedColumns = ['id', 'empid', 'fullname', 'idlvl'];

        $query = DB::table('vw_accounts_details')
                    ->select($seletedColumns)
                    ->where('id', '!=', 1)
                    ->orderBy('fullname', 'asc')
                    ->whereExists(function ($subquery) use ($company, $prev_position) {
                        $subquery->select(DB::raw(1))
                                 ->from('work_experience')
                                 ->whereColumn('work_experience.idacct', 'vw_accounts_details.id');
                                    if (isset($company)) {
                                        $subquery->where('work_experience.company', 'like', "%{$company}%");
                                    }
                                    if (isset($prev_position)) {
                                        $subquery->where('work_experience.position', 'like', "%{$prev_position}%");
                                    }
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

        $emphistory = $query->paginate($entries);

        $joblvl = GlobalController::getFilterJoblvl();
        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        foreach($emphistory as $history) {
            if (isset($history->id)) {
                $history->experience = WorkExperience::experience($history->id);
            }
            if (isset($history->idlvl)) {
                $values = array_column($joblvl, 'value');
                $index = array_search($history->idlvl, $values);
                $history->joblvl = $joblvl[$index]['label'];
            }
        }

        return response()->json([
            'list' => $emphistory->total(),
            'emphistory' => $emphistory,
            'filter' => $filter,
            'column' => count($seletedColumns),
        ]);
    }
}
