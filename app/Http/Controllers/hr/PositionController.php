<?php

namespace App\Http\Controllers\hr;

use App\Models\Position;
use App\Models\Unit;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePositionRequest;
use App\Http\Controllers\global\GlobalController;
use App\Imports\GenericImport;
use App\Models\TransLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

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
        $validated = $request->validated();

        if ($validated) {
            DB::transaction(function () use ($validated, $request) {
                $position = Position::create([
                    'name' => $validated['position'],
                    'unitid' => $validated['units'],
                    'status' => 1,
                ]);
                
                $posName = Unit::find($validated['units'])?->name;
                $newValue = "Position: ".$validated['position'].", Business Unit: ".$posName."" ;

                if ($position) {
                    $userName = optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname ?? 'Unknown User';
                    $description = "$userName created Position: " . $position->name;
                    TransLog::logAction($description,'-', $newValue, 'HR Access', $request, 0);
                }
            });
            return response()->json([
                'success' => true,
                'message' => 'Position created successfully.'
            ]);
        }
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

    public function destroy(Request $request, $id) {
        DB::transaction(function () use ($request, $id) {
            $position = Position::findOrFail($id);

            $oldValues = Position::positionByID($id);
            $position->delete();

            $user = Auth::user();
            $userName = $user ? $user->fname . ' ' . $user->lname : 'Unknown User';

            $posLabel = $oldValues['name'];
            $description = "$userName deleted position → $posLabel";
            
            TransLog::logAction($description, '', '', 'HR Access', $request, 2);
        });
    }

    public function uploadPosition(Request $request) {
        $existingPosition = Position::pluck('name')->toArray();

        $import = new GenericImport(function ($rows, $importInstance) use ($existingPosition) {
            $incoming = [];

            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;
                $position = data_get($row, 'position');
                if (empty($position)) continue;

                foreach ($incoming as $existingRow) {
                    if ($existingRow['name'] === $position) {
                        $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate in uploaded file");
                        continue 2;
                    }
                }

                if (in_array($position, $existingPosition)) {
                    $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate position found");
                    continue;
                }

                $incoming[] = ['name' => $position];

                $importInstance->addValidRow([
                    'unitid' => data_get($row, 'business_unit'),
                    'name' => $position,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            }
        });

        Excel::import($import, $request->file('file'));

        if ($import->hasDuplicates()) {
            return response()->json([
                'success' => false,
                'duplicates' => $import->getDuplicateEntries(),
            ]);
        }

        Position::insert($import->getValidRows());

        foreach ($import->getValidRows() as $pos) {
            TransLog::logAction('The Position with Description of "' . $pos['name'] . '" was imported using file uploader.', 
            '', 'Position: "'.$pos['name'].'"', 'HR Access', $request, 4);
        }

        return response()->json([
            'success' => true,
            'message' => 'Position successfully imported.']
        );
    }
}
