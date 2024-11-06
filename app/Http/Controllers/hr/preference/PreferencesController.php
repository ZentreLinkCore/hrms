<?php

namespace App\Http\Controllers\hr\preference;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PreferencesController extends Controller
{
    public function index(Request $request) {
        $code = $request->input('code');
        $description = $request->input('description');
        $measure = $request->input('measure');
        $status = $request->input('status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['p.id', 'p.alias', 'p.prefname', 'p.remarks', 'pm.measure', 'p.idmeasure', 'p.value', 'p.flags'];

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
        if (isset($status)) {
            $query->where('p.flags', '=', $status);
        }

        $pref = $query->paginate($entries);

        foreach ($pref as $prefdata) {
            if ($prefdata->flags == 1) {
                $prefdata->status = 'Active';
            }else{
                $prefdata->status = 'Disable';
            }
        }

        $filter['measure'] = GlobalController::getPreferencesMeasure();

        return response()->json([
            'list' => $pref->total(),
            'preferences' => $pref,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }
}
