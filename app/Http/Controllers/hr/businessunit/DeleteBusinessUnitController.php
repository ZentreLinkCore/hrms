<?php

namespace App\Http\Controllers\hr\businessunit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DeleteBusinessUnitController extends Controller
{
    public function delete(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:units,id',
            'class_name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $createdBy = auth()->id();
        $ipAddress = $request->ip();
        $actionString = 'Delete Business Unit Name: ' . $request->input('class_name');

        $deleted = DB::table('units')->where('id', $request->id)->delete();

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'HR Access',
            'action' => $actionString,
            'oldvalue' => '',
            'newvalue' => '',
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => '',
        ]);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Business unit deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Business unit not found or could not be deleted.',
        ], 404);
    }
}
