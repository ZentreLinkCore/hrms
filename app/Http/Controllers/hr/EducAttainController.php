<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\SchoolBackground;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function PHPUnit\Framework\isNull;

class EducAttainController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $school = $request->input('school');
        $entries = $request->input('entries', 10);

        $seletedColumns = ['id', 'empid', 'fullname', 'status', 'unit_id', 'pos_id', 'site'];

        $query = DB::table('vw_users_details')
                    ->select($seletedColumns)
                    ->where('id', '!=', 1)
                    ->orderBy('fullname', 'asc')
                    ->whereExists(function ($subquery) use ($school) {
                        $subquery->select(DB::raw(1))
                                 ->from('educational')
                                 ->whereColumn('educational.userid', 'vw_users_details.id');
                                    if (isset($school)) {
                                        $subquery->where('educational.school', 'like', "%{$school}%");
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

        $educattain = $query->paginate($entries);

        $filter['units'] = GlobalController::getFilterUnits();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['site'] = GlobalController::getFilterSite();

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

            if (isset($educdata->site)) {
                $values = array_column($filter['site'], 'value');
                $index = array_search($educdata->site, $values);
                $sitenameList[] = $filter['site'][$index]['label'];
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();

        return response()->json([
            'list' => $educattain->total(),
            'educattain' => $educattain,
            'filter' => $filter,
            'column' => count($seletedColumns),
            'sitenameList' => $sitenameList,
        ]);
    }
}
