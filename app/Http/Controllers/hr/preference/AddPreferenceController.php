<?php

namespace App\Http\Controllers\hr\preference;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AddPreferenceController extends Controller
{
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

        $createdBy = auth()->id();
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
}
