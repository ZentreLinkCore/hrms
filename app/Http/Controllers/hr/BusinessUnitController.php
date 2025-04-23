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
        $units = $request->input('units');
        $unittype = $request->input('unittype');
        $status = $request->input('status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['u.id', 'ut.type', 's.name as site', 'u.name as classification', 'u.status', 'u.unittype',
                            DB::raw("CONCAT(us.fname, ' ', LEFT(us.mname, 1), '. ', us.lname) AS idheadname"),
                            'u.idhead', 'u.site', 'u.idunder'];

        $query = DB::table('units as u')
                ->leftJoin('unittype as ut', 'u.unittype', '=', 'ut.id')
                ->leftJoin('site as s', 'u.site', '=', 's.id')
                ->leftJoin('accounts as us', 'u.idhead', '=', 'us.id')
                ->select($selectedColumns, 'u.idhead')
                ->where('u.idhead', '!=', 0)
                ->orderBy('u.id', 'asc');

        if (isset($status)) {
            // gamit para filtering
            $query->where('u.status', '=', $status);
        } else {
            // default
            $query->where('u.status', '=', 1);
        }

        if (isset($units)) {
            $query->where('u.id', '=', $units);
        }
        if (isset($unittype)) {
            $query->where('u.unittype', '=', $unittype);
        }
        
        $bunit = $query->paginate($entries);

        $filter['units'] = GlobalController::getFilterUnits();
        $filter['unittype'] = GlobalController::getFilterUnitType();
        $filter['empname'] = GlobalController::getFilterEmpname();
        $filter['site'] = GlobalController::getFilterSite();

        foreach ($bunit as $buniitem) {
            if ($buniitem->status == 1) {
                $buniitem->statusname = 'Active';
            }else{
                $buniitem->statusname = 'Disable';
            }

            if (isset($buniitem->site)) {
                $values = array_column($filter['site'], 'id');
                $index = array_search($buniitem->site, $values);
                $buniitem->sitename = $filter['site'][$index]['text'];
            }

            if (isset($buniitem->idunder)) {
                $values = array_column($filter['units'], 'id');
                $index = array_search($buniitem->idunder, $values);
                $buniitem->undername = $filter['units'][$index]['text'];
            }
        }

        // return response()->json([
        //     'list' => $bunit->total(),
        //     'businessunit' => $bunit,
        //     'filter' => $filter,
        //     'column' => count($selectedColumns)
        // ]);
        
        $units = Unit::getUnits($request);
        
        return response()->json([
            'units' => $units,
            'filter' => $filter
        ],200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'class_name' => 'required|string|max:255',
            'unittype' => 'required|integer|exists:unittype,id',
            'idhead' => 'nullable|integer|exists:accounts,id',
            'units' => 'required|integer',
            'site' => 'required|integer|exists:site,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $createdBy = auth()->id();
        $ipAddress = $request->ip();

        $businessUnitID = DB::table('units')->insertGetId([
            'name' => $request->input('class_name'),
            'unittype' => $request->input('unittype'),
            'idhead' => $request->input('idhead'),
            'idunder' => $request->input('units'),
            'site' => $request->input('site'),
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newbusinessUnit = Unit::where('id', $businessUnitID)->first();

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'HR Access',
            'action' => 'Business Unit Added.',
            'oldvalue' => '',
            'newvalue' => 'Name : ' . $request->input('class_name'),
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Business unit added successfully.',
            'businessunit' => $newbusinessUnit,
        ], 201);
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
                        $description = "$userName updated Business Unit: <br>" . implode(', ', $changes);
                        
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
