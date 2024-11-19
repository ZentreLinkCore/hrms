<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\ExamsTakenModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamsTakenController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $description = $request->input('description');
        $entries = $request->input('entries', 10);

        $seletedColumns = ['id', 'empid', 'fullname', 'idlvl', 'status', 'unit_id', 'pos_id'];

        $query = DB::table('vw_accounts_details')
                ->select($seletedColumns)
                ->where('id', '!=', 1)
                ->orderBy('fullname', 'asc')
                ->whereExists(function ($subquery) use ($description) {
                    $subquery->select(DB::raw(1))
                             ->from('trainings_or_exam')
                             ->where('type', 'exam')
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
        
        $exam = $query->paginate($entries);

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        foreach($exam as $examtaken) {
            if (isset($examtaken->id)) {
                $examtaken->exam = ExamsTakenModel::examtaken($examtaken->id);
            }
<<<<<<< HEAD

            if ($examtaken->status == 1) {
                $examtaken->status = 'Active';
            } else if ($examtaken->status == 2) {
                $examtaken->status = 'Inactive';
            } else {
                $examtaken->status = 'Resigned';
            }

            if (isset($examtaken->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($examtaken->unit_id, $values);
                $examtaken->unitsname = $filter['units'][$index]['label'];
            }
            if (isset($examtaken->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($examtaken->pos_id, $values);
                $examtaken->positionname = $filter['positions'][$index]['label'];
            }
        }

        // print_r($exam);
=======

            if ($examtaken->status == 1) {
                $examtaken->status = 'Active';
            } else if ($examtaken->status == 2) {
                $examtaken->status = 'Inactive';
            } else {
                $examtaken->status = 'Resigned';
            }

            if (isset($examtaken->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($examtaken->unit_id, $values);
                $examtaken->unitsname = $filter['units'][$index]['label'];
            }
            if (isset($examtaken->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($examtaken->pos_id, $values);
                $examtaken->positionname = $filter['positions'][$index]['label'];
            }
        }
>>>>>>> 2d7dab17adef68da7dc3cb2300ca53940162a69f

        return response()->json([
            'list' => $exam->total(),
            'exams_taken' => $exam,
            'filter' => $filter,
            'column' => count($seletedColumns)
        ]);
    }
}
