<?php

namespace App\Http\Controllers\hr;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUnitRequest;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\global\GlobalController;
use App\Models\TransLog;
use Illuminate\Support\Facades\Auth;

class BusinessUnitController extends Controller
{
    public function index(Request $request) {
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['unittype'] = GlobalController::getFilterUnitType();
        $filter['empname'] = GlobalController::getFilterEmpname();
        $filter['site'] = GlobalController::getFilterSite();
        
        $units = Unit::getUnits($request);
        
        return response()->json([
            'units' => $units,
            'filter' => $filter
        ],200);
    }

    public function store(StoreUnitRequest $request) {
        $validated = $request->validated();
        if ($validated) {
            DB::transaction(function () use ($validated, $request) {
                $unit = Unit::create([
                    'name' => $validated['name'],
                    'unittype' => $validated['unittype'],
                    'idhead' => $request['idhead'],
                    'idunder' => $validated['idunder'],
                    'site' => $validated['site'],
                    'status' => $validated['status'],
                ]);
                
                $newValue = Unit::unitByID($unit->id);

                if ($unit) {
                    $userName = optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname ?? 'Unknown User';
                    $description = "$userName created Business Unit: " . $unit->name;
                    TransLog::logAction($description, null, $newValue, 'HR Access', $request, 0);
                }
            });
            return response()->json([
                'message' => 'Business Unit created successfully.'
            ], 200);
        }
    }
    
    public function update(StoreUnitRequest $request, $id) {
        
        $validated = $request->validated();

        if ($validated) {
            DB::transaction(function () use ($validated, $request, $id) {
                $unit = Unit::findOrFail($id);
                $oldValues = Unit::unitByID($id);

                $unit->update([
                    'name' => $validated['name'],
                    'unittype' => $validated['unittype'],
                    'idhead' => $request['idhead'],
                    'idunder' => $validated['idunder'],
                    'site' => $validated['site'],
                    'status' => $validated['status'],
                ]);
                
                if ($unit->wasChanged()) {
                    
                    $newValues = Unit::unitByID($id);

                    if ($oldValues !== $newValues) {
                        $changes = [];
                        
                        $arrkeys = array_keys($oldValues->getAttributes());
                    
                        foreach ($arrkeys as $arrkey) {
                            $oldValue = $oldValues[$arrkey];
                            $newValue = $newValues[$arrkey];

                            if ($oldValue != $newValue) {
                                $fieldMapping = [
                                    'name' => $newValues['type'] === 'Division' ? 'Division name' : 
                                            ($newValues['type'] === 'Department' ? 'Department name' : 'Section name'),
                                    'type' => 'Unit type',
                                    'head' => 'Head',
                                    'site' => 'Site',
                                    'under' => 'Department under',
                                ];

                                $fieldName = $fieldMapping[$arrkey] ?? ucfirst(str_replace('_', ' ', $arrkey));
                                $changes[] = "$fieldName changed from '$oldValue' to '$newValue'";
                            }
                        }
                    
                        $userName = optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname ?? 'Unknown User';
                        $description = "$userName updated Business Unit: <br>" . implode('<br> ', $changes);
                        
                        TransLog::logAction($description, $oldValues, $newValues, 'HR Access', $request, 1);
                    }
                }
            });
            
            return response()->json([
                'message' => 'Business Unit updated successfully.'
            ], 200);
        }
    }

    public function destroy(Request $request, $id) {
        DB::transaction(function () use ($request, $id) {
            $unit = Unit::findOrFail($id); // or Unit::where('id', $id)->firstOrFail();

            $oldValues = Unit::unitByID($id);
            $unit->delete();

            // Build log message
            $user = Auth::user();
            $userName = $user ? $user->fname . ' ' . $user->lname : 'Unknown User';

            $unitLabel = $oldValues['type'] . ': ' . $oldValues['name'];
            $description = "$userName deleted Business Unit → $unitLabel";
            
            TransLog::logAction($description, $oldValues, null, 'HR Access', $request, 2);
        });
    }
}
