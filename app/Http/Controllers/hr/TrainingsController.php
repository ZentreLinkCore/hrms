<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\TrainingModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainingsController extends Controller
{
    public function index(Request $request){
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $description = $request->input('description');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['a.id', 'a.empid', 'a.fullname', 'a.status', 'a.idlvl', 'a.unit_id', 'a.pos_id'];

        $query = DB::table('vw_accounts_details AS a')
                ->select($selectedColumns)
                ->leftJoin('trainings_or_exam AS b', 'a.id', '=', 'b.idacct')
                ->where('a.id', '!=', 1)
                ->where('b.type', '=', 'training')
                ->whereNotNull('b.issueorg')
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
        if (!empty($description)) {
            $query->where('b.description', 'LIKE', '%'.$description.'%');
        };
        
        $training = $query->paginate($entries);

        $joblvl = GlobalController::getFilterJoblvl();
        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        foreach($training as $trainingdata) {
            if (isset($trainingdata->id)) {
                $trainingdata->training = TrainingModel::training($trainingdata->id);
            }

            if ($trainingdata->status == 1) {
                $trainingdata->status = 'Active';
            } else if ($trainingdata->status == 2) {
                $trainingdata->status = 'Inactive';
            } else {
                $trainingdata->status = 'Resigned';
            }

            if (isset($trainingdata->idlvl)) {
                $values = array_column($joblvl, 'value');
                $index = array_search($trainingdata->idlvl, $values);
                $trainingdata->joblvl = $joblvl[$index]['label'];
            }
            if (isset($trainingdata->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($trainingdata->unit_id, $values);
                $trainingdata->unitsname = $filter['units'][$index]['label'];
            }
            if (isset($trainingdata->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($trainingdata->pos_id, $values);
                $trainingdata->positionname = $filter['positions'][$index]['label'];
            }
        }

        return response()->json([
            'list' => $training->total(),
            'training' => $training,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }
}
