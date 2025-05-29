<?php

namespace App\Http\Controllers\admin;

use App\Models\Preferences;
use App\Models\PreferenceMeasure;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePreferenceRequest;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\TransLog;

class PreferencesController extends Controller
{
    public function index(Request $request) {
        $filter['measure'] = GlobalController::getPreferencesMeasure();
        
        $preference = Preferences::getPreference($request);
        
        return response()->json([
            'preference' => $preference,
            'filter' => $filter
        ],200);
    }

    public function store(StorePreferenceRequest $request) {
        $validated = $request->validated();

        if ($validated) {
            DB::transaction(function () use ($validated, $request) {
                $preference = Preferences::create([
                    'alias' => $validated['code'],
                    'prefname' => $validated['description'],
                    'remarks' => $validated['remarks'],
                    'idmeasure' => $validated['measure'],
                    'value' => $validated['value'],
                    'createdby' => Auth::id(),
                    'flags' => 1,
                ]);
                
                $newValue = "Preference: ".$validated['description'].", Code: ".$validated['code']."" ;

                if ($preference) {
                    $userName = optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname ?? 'Unknown User';
                    $description = "$userName created preference: " . $preference->prefname;
                    TransLog::logAction($description,'-', $newValue, 'Admin Access', $request, 0);
                }
            });
            return response()->json([
                'success' => true,
                'message' => 'Preference created successfully.'
            ]);
        }
    }

    public function update(StorePreferenceRequest $request, $id){
        $validated = $request->validated();

        if ($validated) {
            DB::transaction(function () use ($validated, $request, $id) {
                $preference = Preferences::findOrFail($id);
                $oldValues = Preferences::findOrFail($id);

                $preference->update([
                    'alias' => $validated['code'],
                    'prefname' => $validated['description'],
                    'remarks' => $validated['remarks'],
                    'idmeasure' => $validated['measure'],
                    'value' => $validated['value'],
                    'createdby' => Auth::id(),
                    'flags' => $request['status'],
                ]);

                if ($preference->wasChanged()) {
                    $newMeasure = PreferenceMeasure::find($validated['measure'])?->measure ?? 'Unknown';
                    $oldMeasure = PreferenceMeasure::find($oldValues->idmeasure)?->measure ?? 'Unknown';

                    $newStatus = $request['status'] == 1 ? 'Active' : 'Inactive';
                    $oldStatus = $oldValues->flags == 1 ? 'Active' : 'Inactive';
    
                    $changes = [
                        'Preference Code for "'.$validated['code'].'" Updated.' => [$oldValues->alias, $validated['code']],
                        'Preference Description for "'.$validated['description'].'" Updated.' => [$oldValues->prefname, $validated['description']],
                        'Preference Remarks for "'.$validated['remarks'].'" Updated.' => [$oldValues->remarks, $validated['remarks']],
                        'Measure from preference name "'.$oldValues->prefname.'" updated.' => [$oldMeasure, $newMeasure],
                        'Preference Value for "'.$validated['value'].'" Updated.' => [$oldValues->value, $validated['value']],
                        'Status for preference name "'.$oldValues->prefname.'" Updated.' => [$oldStatus, $newStatus]
                    ];
    
                    foreach ($changes as $action => [$oldVal, $newVal]) {
                        if ((string) $oldVal !== (string) $newVal) {
                            TransLog::logAction($action, $oldVal, $newVal, 'Admin Access', $request, 1);
                        }
                    }
                }
    
            });

            return response()->json([
                'success' => true,
                'message' => 'Preference updated successfully.'
            ]);
        }
    }

    public function destroy(Request $request, $id) {
        DB::transaction(function () use ($request, $id) {
            $position = Preferences::findOrFail($id);

            $oldValues = Preferences::preferenceByID($id);
            $position->delete();

            $user = Auth::user();
            $userName = $user ? $user->fname . ' ' . $user->lname : 'Unknown User';

            $prefLabel = $oldValues['prefname'];
            $description = "$userName deleted preference → $prefLabel";
            
            TransLog::logAction($description, '', '', 'Admin Access', $request, 2);
        });
    }
}
