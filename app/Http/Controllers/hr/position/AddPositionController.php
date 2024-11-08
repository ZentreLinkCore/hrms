<?php

namespace App\Http\Controllers\hr\position;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AddPositionController extends Controller
{
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'position' => 'required|string|max:255',
            'units' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $createdBy = auth()->id();
        $ipAddress = $request->ip();

        $positionID = DB::table('positions')->insertGetId([
            'name' => $request->input('position'),
            'unitid' => $request->input('units'),
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newposition = DB::table('positions')->where('id', $positionID)->first();

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'HR Access',
            'action' => 'Position Added.',
            'oldvalue' => '',
            'newvalue' => 'Name : ' . $request->input('position'),
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => null,
        ]);

        Return response()->json([
            'success' => true,
            'message' => 'Position added successfully.',
            'position' => $newposition,
        ], 201);
    }
}
