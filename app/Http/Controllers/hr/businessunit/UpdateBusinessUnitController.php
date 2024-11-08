<?php

namespace App\Http\Controllers\hr\businessunit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UpdateBusinessUnitController extends Controller
{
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

        $createdBy = auth()->id();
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
                'current' => DB::table('users')
                            ->where('id', $currentData->idhead)
                            ->selectRaw("CONCAT(fname, ' ', LEFT(mname, 1), '. ', lname)")
                            ->value('CONCAT(fname, \' \', LEFT(mname, 1), \'. \', lname)') ?? 'Unknown Head Name',
                'new' => DB::table('users')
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
}
