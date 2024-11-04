<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreferencesController extends Controller
{
    public function index(Request $request) {
        $code = $request->input('code');
        $description = $request->input('description');
        $measure = $request->input('measure');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['p.alias', 'p.prefname', 'p.remarks', 'pm.measure', 'p.value'];

        $query = DB::table('preferences as p')
                ->leftJoin('prefmeasure as pm', 'p.idmeasure', '=', 'pm.id')
                ->select($selectedColumns)
                ->orderBy('p.id', 'asc');

        if (isset($description)) {
            $query->where('p.prefname', 'like', "%{$description}%");
        }
        if (isset($code)) {
            $query->where('p.alias', 'like', "%{$code}%");
        }
        if (isset($measure)) {
            $query->where('p.idmeasure', '=', $measure);
        }

        $pref = $query->paginate($entries);

        $filter['measure'] = GlobalController::getPreferencesMeasure();

        return response()->json([
            'list' => $pref->total(),
            'preferences' => $pref,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }
}
