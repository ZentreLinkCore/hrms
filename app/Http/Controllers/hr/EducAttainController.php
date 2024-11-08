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

        $seletedColumns = ['id', 'empid', 'fullname'];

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

        foreach($educattain as $educdata) {
            if (isset($educdata->id)) {
                $educdata->education = SchoolBackground::education($educdata->id);
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $educattain->total(),
            'educattain' => $educattain,
            'filter' => $filter,
            'column' => count($seletedColumns),
        ]);
    }
}
