<?php

namespace App\Http\Controllers\hr;

use App\Models\Position;
use App\Models\Unit;
use App\Models\TransLog;
use App\Http\Requests\StorePositionRequest;
use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChangeReqApprvController extends Controller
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

    public function update(StorePositionRequest $request, $id){
        $validated = $request->validated();

        if ($validated) {
            DB::transaction(function () use ($validated, $request, $id) {
                $position = Position::findOrFail($id);
                $oldValues = Position::findOrFail($id);

                $position->update([
                    'unitid' => $validated['units'],
                    'name' => $validated['position'],
                    'status' => $request['status'],
                ]);

                if ($position->wasChanged()) {
                    $newUnit = Unit::find($validated['units'])?->name ?? 'Unknown';
                    $oldUnit = Unit::find($oldValues->unitid)?->name ?? 'Unknown';
    
                    $changes = [
                        'Position Name "'.$validated['position'].'" Updated.' => [$oldValues->name, $validated['position']],
                        'Business unit for position name "'.$validated['position'].'" updated.' => [$oldUnit, $newUnit],
                        'Status for position name "'.$validated['position'].'" Updated.' => [
                            $oldValues->status == 1 ? 'Active' : 'Inactive',
                            $request['status'] == 1 ? 'Active' : 'Inactive'
                        ]
                    ];
    
                    foreach ($changes as $action => [$oldVal, $newVal]) {
                        if ((string) $oldVal !== (string) $newVal) {
                            TransLog::logAction($action, $oldVal, $newVal, 'HR Access', $request, 1);
                        }
                    }
                }
    
            });

            return response()->json([
                'success' => true,
                'message' => 'Position updated successfully.'
            ]);
        }
    }
}
