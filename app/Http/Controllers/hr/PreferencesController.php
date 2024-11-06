<?php

namespace App\Http\Controllers\hr;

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

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'measure' => 'required|integer|exists:prefmeasure,id',
            'value' => 'required|string|max:255',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $createdBy = auth()->id();
        $ipAddress = $request->ip();

        $measure = DB::table('prefmeasure')->where('id', $request->input('measure'))->first();
    
        $preferenceId = DB::table('preferences')->insertGetId([
            'alias' => $request->input('code'),
            'prefname' => $request->input('name'),
            'remarks' => $request->input('description'),
            'idmeasure' => $request->input('measure'),
            'value' => $request->input('value'),
            'flags' => 1,
            'createdby' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    
        $newPreference = DB::table('preferences')->where('id', $preferenceId)->first();

        $measureName = $measure ? $measure->measure : 'Unknown Measure';
        $actionString = 'Add Preference - Code : ' . $request->input('code') . 
                        ', Preference Name : ' . $request->input('name') . 
                        ', Measure : ' . $measureName;

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'HR Access',
            'action' => $actionString,
            'oldvalue' => '',
            'newvalue' => 'Code : ' . $request->input('code'),
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => null,
        ]); 
    
        return response()->json([
            'success' => true,
            'message' => 'Preference added successfully.',
            'preference' => $newPreference,
        ], 201);
    }

    public function update(Request $request)
    {
        $rules = [
            'id' => 'required|exists:preferences,id',
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'measure' => 'nullable|string|max:255',
            'value' => 'nullable|numeric',
            'status' => 'required|boolean'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $createdBy = auth()->id();
        $ipAddress = $request->ip();

        $measure = DB::table('prefmeasure')->where('id', $request->input('measure'))->first();

        $updated = DB::table('preferences')
            ->where('id', $request->id)
            ->update([
                'alias' => $request->code,
                'prefname' => $request->name,
                'remarks' => $request->description,
                'idmeasure' => $request->measure,
                'value' => $request->value,
                'flags' => $request->status
            ]);

            $measureName = $measure ? $measure->measure : 'Unknown Measure';
            $actionString = 'Update Preference - Code : ' . $request->input('code') . 
                            ', Preference Name : ' . $request->input('name') . 
                            ', Measure : ' . $measureName;
            $actionString = 'Update Preference - Preference Name : ' . $request->input('name');
    
            DB::table('translog')->insert([
                'date' => now()->toDateString(),
                'time' => now()->toTimeString(),
                'module' => 'HR Access',
                'action' => $actionString,
                'oldvalue' => '',
                'newvalue' => 'Code : ' . $request->input('code'),
                'createdby' => $createdBy,
                'ip_address' => $ipAddress,
                'mac_address' => null,
            ]); 

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Preference updated successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update preference. Please try again.'
            ], 500);
        }
    }
}
