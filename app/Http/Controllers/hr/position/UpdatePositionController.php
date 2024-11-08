<?php

namespace App\Http\Controllers\hr\position;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UpdatePositionController extends Controller
{
    public function update(Request $request) {
        $rules = [
            'id' => 'required|exists:positions,id',
            'position' => 'required|string|max:255',
            'units' => 'nullable|numeric',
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

        $createdBy = auth()->id();
        $ipAddress = $request->ip();

        $currentData = DB::table('positions')->where('id', $request->id)->first();

        $translogEntries = [];

        $fieldsToCheck = [
            'position' => [
                'current' => $currentData->name,
                'new' => $request->position,
                'action' => 'Position Name "' . $request->position . '" Updated.'
            ],
            'units' => [
                'current' => DB::table('units')->where('id', $currentData->unitid)->value('name') ?? 'Unknown Business Unit',
                'new' => DB::table('units')->where('id', $request->units)->value('name') ?? 'Unknown Business Unit',
                'action' => 'Business Unit for Position Name "' . $request->position . '" Updated.'
            ],
            'status' => [
                'current' => $currentData->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status for Position Name "' . $request->position . '" Updated.'
            ]
        ];

        foreach ($fieldsToCheck as $field => $details) {
            if ($request->has($field) && $details['new'] !== $details['current']) {
                $translogEntries[] = [
                    'date' => now()->toDateString(),
                    'time' => now()->toTimeString(),
                    'module' => 'HR Access',
                    'action' => $details['action'],
                    'oldvalue' => $details['current'],
                    'newvalue' => $details['new'],
                    'createdby' => $createdBy,
                    'ip_address' => $ipAddress,
                    'mac_address' => null,
                ];
            }
        }

        $updated = DB::table('positions')
            ->where('id', $request->id)
            ->update([
                'name' => $request->position,
                'unitid' => $request->units,
                'status' => $request->status,
                'updated_at' => now()
            ]);

        if ($updated) {
            DB::table('translog')->insert($translogEntries);

            return response()->json([
                'success' => true,
                'message' => 'Position updated successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update Position updated. Please try again.'
            ], 500);
        }
    }
}
