<?php

namespace App\Http\Controllers\hr;

use App\Models\Position;
use App\Models\Unit;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePositionRequest;
use App\Http\Controllers\global\GlobalController;
use App\Models\TransLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class PositionController extends Controller
{
    public function index(Request $request) {
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['position'] = GlobalController::getFilterPosition();
        
        $positions = Position::getPosition($request);
        
        return response()->json([
            'positions' => $positions,
            'filter' => $filter
        ],200);
    }

    public function store(StorePositionRequest $request) {
        try {
            $validated = $request->validated();
    
            DB::transaction(function () use ($validated, $request) {
                $position = Position::create([
                    'name' => $validated['position'],
                    'unitid' => $validated['units'],
                    'status' => 1,
                ]);
                
                $buName = Unit::find($validated['units'])?->name;
                $newValue = "Position: " . $validated['position'] . ", Business Unit: " . $buName;
    
                if ($position) {
                    $userName = optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname ?? 'Unknown User';
                    $description = "$userName created Position: " . $position->name;
                    TransLog::logAction($description, '-', $newValue, 'HR Access', $request, 0);
                }
            });
    
            return response()->json([
                'success' => true,
                'message' => 'Position created successfully.'
            ]);
        } catch (\Exception $e) {
            // Handle the exception and return a user-friendly error message
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the position: ' . $e->getMessage()
            ], 500);
        }
    }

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

        $createdBy = auth()->id;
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

        $createdBy = auth()->id;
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
