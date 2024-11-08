<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PositionController extends Controller
{
    public function index(Request $request) {
        $position = $request->input('position');
        $status = $request->input('status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id', 'unitid', 'name', 'status'];

        $query = DB::table('positions')->orderBy('id', 'asc');

        if (isset($status)) {
            // gamit para filtering
            $query->where('status', '=', $status);
        } else {
            // default
            $query->where('status', '=', 1);
        }

        // filtering
        if (isset($position)) {
            $query->where('id', '=', $position);
        }

        $position = $query->paginate($entries);

        $filter['position'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        foreach ($position as $pos_item) {
            if (isset($pos_item->unitid)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($pos_item->unitid, $values);
                $pos_item->unitname = $filter['units'][$index]['label'];
            }

            if ($pos_item->status == 1) {
                $pos_item->statusname = 'Active';
            }else{
                $pos_item->statusname = 'Disable';
            }
        }

        return response()->json([
            'list' => $position->total(),
            'position' => $position,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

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

        $createdBy = auth()->id;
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
