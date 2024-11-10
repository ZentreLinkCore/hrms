<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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
                $values = array_column($filter['site'], 'value');
                $index = array_search($buniitem->site, $values);
                $buniitem->sitename = $filter['site'][$index]['label'];
            }
        }

        return response()->json([
            'list' => $bunit->total(),
            'businessunit' => $bunit,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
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

        $createdBy = auth()->id;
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

        $newbusinessUnit = DB::table('units')->where('id', $businessUnitID)->first();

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

        Return response()->json([
            'success' => true,
            'message' => 'Business unit added successfully.',
            'businessunit' => $newbusinessUnit,
        ], 201);
    }

    public function update(Request $request) {
        $rules = [
            'id' => 'required|exists:units,id',
            'unittype' => 'required|numeric',
            'units' => 'nullable|string|max:255',
            'idheadname' => 'nullable|string|max:255',
            'class_name' => 'nullable|string|max:255',
            'site' => 'nullable|string|max:255',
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

        $currentData = DB::table('units')->where('id', $request->id)->first();

        $translogEntries = [];

        $fieldsToCheck = [
            'unittype' => [
                'current' => DB::table('unittype')->where('id', $currentData->unittype)->value('type') ?? 'Unknown Type',
                'new' => DB::table('unittype')->where('id', $request->unittype)->value('type') ?? 'Unknown Type',
                'action' => 'Unit Type for Business Unit Name "' . $request->class_name . '" Updated.'
            ],
            'class_name' => [
                'current' => $currentData->name,
                'new' => $request->class_name,
                'action' => 'Business Unit Name "' . $request->class_name . '" Updated.'
            ],
            'idhead' => [
                'current' => DB::table('accounts')
                            ->where('id', $currentData->idhead)
                            ->selectRaw("CONCAT(fname, ' ', LEFT(mname, 1), '. ', lname)")
                            ->value('CONCAT(fname, \' \', LEFT(mname, 1), \'. \', lname)') ?? 'Unknown Head Name',
                'new' => DB::table('accounts')
                        ->where('id', $request->idhead)
                        ->selectRaw("CONCAT(fname, ' ', LEFT(mname, 1), '. ', lname)")
                        ->value('CONCAT(fname, \' \', LEFT(mname, 1), \'. \', lname)') ?? 'Unknown Head Name',
                'action' => 'Head for Business Unit Name "' . $request->class_name . '" Updated.'
            ],
            'units' => [
                'current' => DB::table('units')->where('id', $currentData->idunder)->value('name') ?? 'Unknown Department Under',
                'new' => DB::table('units')->where('id', $request->units)->value('name') ?? 'Unknown Department Under',
                'action' => 'Department Under for Business Unit Name "' . $request->class_name . '" Updated.'
            ],
            'status' => [
                'current' => $currentData->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status for Business Unit Name "' . $request->class_name . '" Updated.'
            ],
            'site' => [
                'current' => DB::table('site')->where('id', $currentData->site)->value('name') ?? 'Unknown Site',
                'new' => DB::table('site')->where('id', $request->site)->value('name') ?? 'Unknown Site',
                'action' => 'Site for Business Unit Name "' . $request->class_name . '" Updated.'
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

        $updated = DB::table('units')
            ->where('id', $request->id)
            ->update([
                'name' => $request->class_name,
                'idhead' => $request->idhead,
                'site' => $request->site,
                'idunder' => $request->units,
                'unittype' => $request->unittype,
                'status' => $request->status,
                'updated_at' => now()
            ]);

        if ($updated) {
            DB::table('translog')->insert($translogEntries);

            return response()->json([
                'success' => true,
                'message' => 'Business units updated successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update business units. Please try again.'
            ], 500);
        }
    }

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

        $createdBy = auth()->id;
        $ipAddress = $request->ip();

        $deleted = DB::table('units')->where('id', $request->id)->delete();

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'HR Access',
            'action' => 'Business Unit Name "' . $request->input('class_name') . '" Deleted.',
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
