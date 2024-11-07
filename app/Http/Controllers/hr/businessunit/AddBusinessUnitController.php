<?php

namespace App\Http\Controllers\hr\businessunit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AddBusinessUnitController extends Controller
{
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'class_name' => 'required|string|max:255',
            'unittype' => 'required|integer|exists:unittype,id',
            'idhead' => 'nullable|integer|exists:users,id',
            'units' => 'required|integer',
            'site' => 'required|integer|exists:site,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $createdBy = auth()->id();
        $ipAddress = $request->ip();

        $businessUnitID = DB::table('units')->insertGetId([
            'name' => $request->input('class_name'),
            'unittype' => $request->input('unittype'),
            'idhead' => $request->input('idhead'),
            'idunder' => $request->input('units'),
            'site' => $request->input('site'),
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newbusinessUnit = DB::table('units')->where('id', $businessUnitID)->first();

        $actionString = 'Add Business Units - Name : ' . $request->input('class_name');

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'HR Access',
            'action' => $actionString,
            'oldvalue' => '',
            'newvalue' => 'Name : ' . $request->input('class_name'),
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => null,
        ]); 

        Return response()->json([
            'success' => true,
            'message' => 'Business unit added successfully.',
            'businessunit' => $newbusinessUnit,
        ], 201);
    }
}
