<?php

namespace App\Http\Controllers\hr\position;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DeletePositionController extends Controller
{
    public function delete(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:positions,id',
            'position' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $createdBy = auth()->id();
        $ipAddress = $request->ip();

        $deleted = DB::table('positions')->where('id', $request->id)->delete();

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'HR Access',
            'action' => 'Position Name "' . $request->input('position') . '" Deleted.',
            'oldvalue' => '',
            'newvalue' => '',
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => '',
        ]);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Position deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Position not found or could not be deleted.',
        ], 404);
    }
}
