<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\SchoolBackground;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EducAttainController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $school = $request->input('school');
        $entries = $request->input('entries', 10);

<<<<<<< HEAD
        $seletedColumns = ['id', 'empid', 'fullname', 'status', 'unit_id', 'pos_id', 'site'];
=======
        $selectedColumns = ['a.id', 'a.empid', 'a.fullname', 'a.status'];

        $query = DB::table('vw_accounts_details AS a')
                ->select($selectedColumns)
                ->leftJoin('educational AS b', 'a.id', '=', 'b.idacct')
                ->where('a.id', '!=', 1)
                ->groupBy('a.id')
                ->orderBy('a.id', 'asc');
>>>>>>> 2d7dab17adef68da7dc3cb2300ca53940162a69f

        if (isset($id)) {
            $query->where('a.id', $id);
        }
        if (isset($position)) {
            $query->where('a.pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('a.unit_id', $unit);
        }
        if (!empty($school)) {
            $query->where('b.school', 'LIKE', '%'.$school.'%');
        }

        $educattain = $query->paginate($entries);

        $filter['units'] = GlobalController::getFilterUnits();
        $filter['positions'] = GlobalController::getFilterPosition();

        $sitenameList = [];

        foreach($educattain as $educdata) {
            if (isset($educdata->id)) {
                $educdata->education = SchoolBackground::education($educdata->id);
            }

            if ($educdata->status == 1) {
                $educdata->status = 'Active';
            } else if ($educdata->status == 2) {
                $educdata->status = 'Inactive';
            } else {
                $educdata->status = 'Resigned';
            }

            if (isset($educdata->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($educdata->unit_id, $values);
                $educdata->unitsname = $filter['units'][$index]['label'];
            }

            if (isset($educdata->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($educdata->pos_id, $values);
                $educdata->positionname = $filter['positions'][$index]['label'];
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();

        return response()->json([
            'educattain' => $educattain,
            'filter' => $filter,
<<<<<<< HEAD
            'column' => count($seletedColumns),
=======
            'column' => count($selectedColumns),
>>>>>>> 2d7dab17adef68da7dc3cb2300ca53940162a69f
            'sitenameList' => $sitenameList,
        ]);
    }
}