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

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'remarks' => 'nullable|string',
            'measure' => 'required|integer|exists:prefmeasure,id',
            'value' => 'required|string|max:255',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $createdBy = auth()->id;
        $ipAddress = $request->ip();

        $measure = DB::table('prefmeasure')->where('id', $request->input('measure'))->first();
    
        $preferenceId = DB::table('preferences')->insertGetId([
            'alias' => $request->input('code'),
            'prefname' => $request->input('name'),
            'remarks' => $request->input('remarks'),
            'idmeasure' => $request->input('measure'),
            'value' => $request->input('value'),
            'flags' => 1,
            'createdby' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    
        $newPreference = DB::table('preferences')->where('id', $preferenceId)->first();

        $measureName = $measure ? $measure->measure : 'Unknown Measure';
            
        $actionString = 'Preference w/ Code : ' . $request->input('code') . 
                        ', Name : ' . $request->input('name') . 
                        ', Measure : ' . $measureName. ' Added.';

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

    public function update(Request $request) {
        $rules = [
            'id' => 'required|exists:preferences,id',
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:255',
            'measure' => 'nullable|string|max:255',
            'value' => 'nullable|numeric',
            'status' => 'required|numeric'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $createdBy = auth()->id;
        $ipAddress = $request->ip();

        // Retrieve the current values before update
        $currentData = DB::table('preferences')
            ->where('id', $request->id)
            ->first();

        $currentMeasureName = DB::table('prefmeasure')->where('id', $currentData->idmeasure)->value('measure') ?? 'Unknown Measure';
        
        $newMeasureName = DB::table('prefmeasure')->where('id', $request->input('measure'))->value('measure') ?? 'Unknown Measure';

        $actionString = '';
        $oldValue = '';
        $newValue = '';

        if ($request->code !== $currentData->alias) {
            $actionString .= 'Update Preference Code for ' . $request->input('name') . ';';
            $oldValue .= "{$currentData->alias}";
            $newValue .= "{$request->code}";
        }
        if ($request->name !== $currentData->prefname) {
            $actionString .= 'Update Preference Name for ' . $request->input('name') . ';';
            $oldValue .= "{$currentData->prefname}";
            $newValue .= "{$request->name}";
        }
        if ($request->remarks !== $currentData->remarks) {
            $actionString .= 'Update Preference Remarks for ' . $request->input('name') . ';';
            $oldValue .= "{$currentData->remarks}";
            $newValue .= "{$request->remarks}";
        }
        if ($request->filled('measure') && $request->measure != $currentData->idmeasure) {
            $actionString .= 'Update Preference Measure for ' . $request->input('name') . ';';
            $oldValue .= "{$currentMeasureName}";
            $newValue .= "{$newMeasureName}";
        }
        if ($request->value !== $currentData->value) {
            $actionString .= 'Update Preference Value for ' . $request->input('name') . ';';
            $oldValue .= "{$currentData->value}";
            $newValue .= "{$request->value}";
        }
        if ($request->status !== $currentData->flags) {
            if($request->status == 1){
                $newstat = 'Active';
            }else{
                $newstat = 'Disable';
            }

            if($currentData->flags == 1){
                $old_stat = 'Active';
            }else{
                $old_stat = 'Disable';
            }

            $actionString .= 'Update Preference Status for ' . $request->input('name') . ';';
            $oldValue .= "{$old_stat}";
            $newValue .= "{$newstat}";
        }

        $updated = DB::table('preferences')
            ->where('id', $request->id)
            ->update([
                'alias' => $request->code,
                'prefname' => $request->name,
                'remarks' => $request->remarks,
                'idmeasure' => $request->measure,
                'value' => $request->value,
                'flags' => $request->status,
                'updated_at' => now()
            ]);

        if ($updated) {
            DB::table('translog')->insert([
                'date' => now()->toDateString(),
                'time' => now()->toTimeString(),
                'module' => 'HR Access',
                'action' => $actionString,
                'oldvalue' => $oldValue,
                'newvalue' => $newValue,
                'createdby' => $createdBy,
                'ip_address' => $ipAddress,
                'mac_address' => null,
            ]);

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

    public function delete(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:preferences,id',
            'name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $createdBy = auth()->id;
        $ipAddress = $request->ip();

        $deleted = DB::table('preferences')->where('id', $request->id)->delete();

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'HR Access',
            'action' => 'Preference Name "' . $request->input('name') . '" Deleted.',
            'oldvalue' => '',
            'newvalue' => '',
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => '',
        ]);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Preference deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Preference not found or could not be deleted.',
        ], 404);
    }
}
