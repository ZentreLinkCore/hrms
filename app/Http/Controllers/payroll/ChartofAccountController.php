<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\ChartofAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChartofAccountController extends Controller
{
    public function index(Request $request) {
        $desc = $request->input(key: 'desc');
        $type = $request->input(key: 'type');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','code', 'desc', 'type', 'status'];
        
        $query = DB::table('chartofaccounts')
                ->select($selectedColumns)
                ->orderBy('id');
        
        if (isset($status)) {
            // gamit para filtering
            $query->where('status', '=', $status);
        }else{
            // default
            $query->where('status', '=', 1);
        }

        if (isset($desc)) {
            $query->where('id', '=', $desc);
        }
        if (isset($type)) {
            $query->where('type', 'like', "%$type%");
        }
        
        $coa = $query->paginate($entries);

        $filter['coa_desc'] = GlobalController::getFilterChartofAccount();

        foreach ($coa as $chartoa) {
            $chartoa->statname = $chartoa->status == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $coa->total(),
            'coa' => $coa,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    public function store(Request $request) {
        $createdBy = Auth::id();
        $ipAddress = $request->ip();

        $coaID = DB::table('chartofaccounts')->insertGetId([
            'code' => $request->input('code'),
            'desc' => $request->input('coa_desc'),
            'type' => $request->input('type'),
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newchartoa = ChartofAccount::where('id', $coaID)->first();

        DB::table('translog')->insert([
            'date' => Carbon::now()->toDateString(),
            'time' => Carbon::now()->toTimeString(),
            'module' => 'Payroll Access',
            'action' => 'Added new chart of account.',
            'oldvalue' => '',
            'newvalue' => 'Name: ' . $request->input('coa_desc') . ', Code: ' .  $request->input('code') . ', Type: ' . $request->input('type'),
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Chart of account added successfully.',
            'coa' => $newchartoa,
        ], 201);
    }

    public function update(Request $request) {
        $createdBy = Auth::id();
        $ipAddress = $request->ip();

        $currentData = DB::table('chartofaccounts')->where('id', $request->id)->first();

        $translogEntries = [];

        $fieldsToCheck = [
            'code' => [
                'current' => $currentData->code,
                'new' => $request->code,
                'action' => 'Code for "' . $request->coa_desc . '" from Chart of Account Updated.'
            ],
            'coa_desc' => [
                'current' => $currentData->desc,
                'new' => $request->coa_desc,
                'action' => 'Description of "' . $request->coa_desc . '" from Chart of Account Updated.'
            ],
            'type' => [
                'current' => $currentData->type,
                'new' => $request->type,
                'action' => 'Type of "' . $request->coa_desc . '" from Chart of Account Updated.'
            ],
            'status' => [
                'current' => $currentData->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status of "' . $request->coa_desc . '" from Chart of Account Updated.'
            ]
        ];

        foreach ($fieldsToCheck as $field => $details) {
            if ($request->has($field) && $details['new'] !== $details['current']) {
                $translogEntries[] = [
                    'date' => now()->toDateString(),
                    'time' => now()->toTimeString(),
                    'module' => 'Payroll Access',
                    'action' => $details['action'],
                    'oldvalue' => $details['current'],
                    'newvalue' => $details['new'],
                    'createdby' => $createdBy,
                    'ip_address' => $ipAddress,
                    'mac_address' => null,
                ];
            }
        }

        $updated = DB::table('chartofaccounts')
            ->where('id', $request->id)
            ->update([
                'code' => $request->code,
                'desc' => $request->coa_desc,
                'type' => $request->type,
                'status' => $request->status,
                'updated_at' => now()
            ]);

        if ($updated) {
            DB::table('translog')->insert($translogEntries);

            return response()->json([
                'success' => true,
                'message' => 'Chart of account updated successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update chart of account. Please try again.'
            ], 500);
        }
    }

    public function delete(Request $request) {
        $createdBy = Auth::id();
        $ipAddress = $request->ip();

        $deleted = DB::table('chartofaccounts')->where('id', $request->id)->delete();

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'Payroll Access',
            'action' => 'The Chart of Account "' . $request->input('coa_desc') . '" Deleted.',
            'oldvalue' => '',
            'newvalue' => '',
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => '',
        ]);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Chart of Account deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Chart of Account not found or could not be deleted.',
        ], 404);
    }

    public function sapcode(Request $request) {
        // $desc = $request->input(key: 'desc');
        // $type = $request->input(key: 'type');
        // $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','sapcodes', 'desc', 'coaid', 'status'];
        
        $query = DB::table('sapcodes')
                ->select($selectedColumns)
                ->orderBy('id');
        
        // if (isset($status)) {
        //     // gamit para filtering
        //     $query->where('status', '=', $status);
        // }else{
        //     // default
        //     $query->where('status', '=', 1);
        // }

        // if (isset($desc)) {
        //     $query->where('id', '=', $desc);
        // }
        // if (isset($type)) {
        //     $query->where('type', 'like', "%$type%");
        // }
        
        $sapcode = $query->paginate($entries);

        $filter['coa_desc'] = GlobalController::getFilterChartofAccount();

        foreach ($sapcode as $sap) {
            if (isset($sap->coaid)) {
                $values = array_column($filter['coa_desc'], 'value');
                $index = array_search($sap->coaid, $values);
                $sap->coa_desc = $filter['coa_desc'][$index]['label'];
            }

            $sap->statname = $sap->status == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $sapcode->total(),
            'sapcode' => $sapcode,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    
}
