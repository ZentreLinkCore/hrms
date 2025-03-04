<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\TransactionClass;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransactionClassController extends Controller
{
    public function index(Request $request) {
        $desc = $request->input(key: 'desc');
        $tclass_code = $request->input(key: 'tclass_code');
        $istax = $request->input(key: 'istax');
        $transtype = $request->input(key: 'transtype');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','code', 'desc', 'istax', 'transtype', 'status'];
        
        $query = DB::table('transactionclass')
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
            $query->where('desc', 'like', "%$desc%");
        }
        if (isset($tclass_code)) {
            $query->where('id', '=', $tclass_code);
        }
        if (isset($istax)) {
            $query->where('istax', '=', $istax);
        }
        if (isset($transtype)) {
            $query->where('transtype', '=', $transtype);
        }
        
        $tclass = $query->paginate($entries);

        $filter['tclass_code'] = GlobalController::getFilterTransClassCode();

        foreach ($tclass as $transclass) {
            $transclass->taxstatname = $transclass->istax == 1 ? 'Taxable' : 'Non-taxable';
            $transclass->transtypename = $transclass->transtype == 1 ? 'Earnings' : 'Deductions';
            $transclass->statname = $transclass->status == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $tclass->total(),
            'transclass' => $tclass,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:transactionclass,code',
            'tclass_desc' => 'required|string|unique:transactionclass,desc',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $createdBy = Auth::id();
        $ipAddress = $request->ip();

        $tClassID = DB::table('transactionclass')->insertGetId([
            'code' => $request->input('code'),
            'desc' => $request->input('tclass_desc'),
            'istax' => $request->input('istax'),
            'transtype' => $request->input('transtype'),
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newtclass = TransactionClass::where('id', $tClassID)->first();

        DB::table('translog')->insert([
            'date' => Carbon::now()->toDateString(),
            'time' => Carbon::now()->toTimeString(),
            'module' => 'Payroll Access',
            'action' => 'Added new transaction class.',
            'oldvalue' => '',
            'newvalue' => 'Name: ' . $request->input('tclass_desc') .
                            ', Code: ' .  $request->input('code') .
                            ', Tax Type: ' . ($request->input('istax') == 0 ? 'Non-taxable' : 'Taxable') .
                            ', Transaction Type: ' . ($request->input('transtype') == 0 ? 'Deductions' : 'Earnings'),
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaction class added successfully.',
            'tclass' => $newtclass,
        ], 201);
    }

    public function update(Request $request) {
        $createdBy = Auth::id();
        $ipAddress = $request->ip();

        $currentData = DB::table('transactionclass')->where('id', $request->id)->first();

        $translogEntries = [];

        $fieldsToCheck = [
            'code' => [
                'current' => $currentData->code,
                'new' => $request->code,
                'action' => 'Code for "' . $request->tclass_desc . '" from Transaction Class Updated.'
            ],
            'tclass_desc' => [
                'current' => $currentData->desc,
                'new' => $request->tclass_desc,
                'action' => 'Description of "' . $request->tclass_desc . '" from Transaction Class Updated.'
            ],
            'istax' => [
                'current' => $currentData->istax == 1 ? 'Taxable' : 'Non-taxable',
                'new' => $request->istax == 1 ? 'Taxable' : 'Non-taxable',
                'action' => 'Tax Type of "' . $request->tclass_desc . '" from Transaction Class Updated.'
            ],
            'transtype' => [
                'current' => $currentData->transtype == 1 ? 'Earnings' : 'Deductions',
                'new' => $request->transtype == 1 ? 'Earnings' : 'Deductions',
                'action' => 'Transaction Type of "' . $request->tclass_desc . '" from Transaction Class Updated.'
            ],
            'status' => [
                'current' => $currentData->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status of "' . $request->tclass_desc . '" from Transaction Class Updated.'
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

        $updated = DB::table('transactionclass')
            ->where('id', $request->id)
            ->update([
                'code' => $request->code,
                'desc' => $request->tclass_desc,
                'istax' => $request->istax,
                'transtype' => $request->transtype,
                'status' => $request->status,
                'updated_at' => now()
            ]);

        if ($updated) {
            DB::table('translog')->insert($translogEntries);

            return response()->json([
                'success' => true,
                'message' => 'Transaction Class updated successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update transaction class. Please try again.'
            ], 500);
        }
    }

    public function delete(Request $request) {
        $createdBy = Auth::id();
        $ipAddress = $request->ip();

        $deleted = DB::table('transactionclass')->where('id', $request->id)->delete();

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'Payroll Access',
            'action' => 'The Transaction Class "' . $request->input('tclass_desc') . '" Deleted.',
            'oldvalue' => '',
            'newvalue' => '',
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => '',
        ]);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Transaction Class deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Transaction Class not found or could not be deleted.',
        ], 404);
    }
}
