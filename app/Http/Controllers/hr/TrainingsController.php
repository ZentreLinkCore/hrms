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

        $seletedColumns = ['id', 'empid', 'fullname'];

        $query = DB::table('vw_accounts_details')
                ->select($seletedColumns)
                ->where('id', '!=', 1)
                ->orderBy('fullname', 'asc')
                ->whereExists(function ($subquery) use ($description) {
                    $subquery->select(DB::raw(1))
                             ->from('trainings_or_exam')
                             ->where('type', 'training')
                             ->whereColumn('trainings_or_exam.idacct', 'vw_accounts_details.id');
                                if (isset($description)) {
                                    $subquery->where('trainings_or_exam.description', 'like', "%{$description}%");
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
        
        $training = $query->paginate($entries);

        foreach($training as $trainingdata) {
            if (isset($trainingdata->id)) {
                $trainingdata->training = TrainingModel::training($trainingdata->id);
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $training->total(),
            'training' => $training,
            'filter' => $filter,
            'column' => count($seletedColumns)
        ]);
    }
}
