<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Imports\PayGroupImport;
use App\Models\PayGroup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class PayGroupController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        $group = $request->input(key: 'group');
        $period = $request->input(key: 'period');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','code', 'group', 'period', 'flags'];
        
        $query = DB::table('paygroup')
                ->select($selectedColumns)
                ->orderBy('id');
        
        if (isset($status)) {
            // gamit para filtering
            $query->where('flags', '=', $status);
        }else{
            // default
            $query->where('flags', '=', 1);
        }

        if (isset($group)) {
            $query->where('id', '=', $group);
        }
        if (isset($period)) {
            $query->where('period', 'like', "%$period%");
        }
        
        $paygrp = $query->paginate($entries);

        $filter['pay_grp'] = GlobalController::getFilterPayGroup();

        foreach ($paygrp as $paygroup) {
            $paygroup->statname = $paygroup->flags == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $paygrp->total(),
            'paygroup' => $paygrp,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    private function validatePayGroup(Request $request, $id = null){
        $rules = [
            'code' => 'required|string|unique:paygroup,code' . ($id ? ",$id" : ''),
            'group' => 'required|string|unique:paygroup,group' . ($id ? ",$id" : ''),
        ];

        return Validator::make($request->all(), $rules);
    }

    public function store(Request $request) {
        $validator = $this->validatePayGroup($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $newPayGroup = PayGroup::create([
            'code' => $request->input('code'),
            'group' => $request->input('group'),
            'period' => $request->input('period'),
            'status' => 1,
        ]);
        
        $payGroupID = $newPayGroup->id;

        $newpaygroup = PayGroup::find($payGroupID);

        GlobalController::insertTransLog('Payroll Access',
        'Added pay group.', '',
      'Code: ' . $request->input('code') . '| Group: ' .  $request->input('group') . '| Period: ' . $request->input('period'),
        $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Pay group added successfully.',
            'paygroup' => $newpaygroup,
        ], 201);
    }

    public function update(Request $request) {
        $validator = $this->validatePayGroup($request, $request->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $currentData = DB::table('paygroup')->where('id', $request->id)->first();

        $fieldsToCheck = [
            'code' => [
                'current' => $currentData->code,
                'new' => $request->code,
                'action' => 'Code for "' . $request->group . '" Pay Group Updated.'
            ],
            'group' => [
                'current' => $currentData->group,
                'new' => $request->group,
                'action' => 'Description of "' . $request->group . '" Pay Group Updated.'
            ],
            'period' => [
                'current' => $currentData->period,
                'new' => $request->period,
                'action' => 'Processing Period of "' . $request->group . '" Pay Group Updated.'
            ],
            'status' => [
                'current' => $currentData->flags == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status of "' . $request->group . '" Pay Group Updated.'
            ]
        ];

        foreach ($fieldsToCheck as $field => $details) {
            if ($request->has($field) && (string) $details['new'] !== (string) $details['current']) {
                GlobalController::insertTransLog(
                    'Payroll Access',
                    $details['action'],
                    $details['current'],
                    $details['new'],
                    $this->createdBy,
                    $this->ipAddress
                );
            }
        }

        $updated = DB::table('paygroup')
            ->where('id', $request->id)
            ->update([
                'code' => $request->code,
                'group' => $request->group,
                'flags' => $request->status,
                'updated_at' => now()
            ]);

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Pay group updated successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update pay group. Please try again.'
            ]);
        }
    }

    public function delete(Request $request) {
        $deleted = DB::table('paygroup')->where('id', $request->id)->delete();

        GlobalController::insertTransLog('Payroll Access',
            'The Pay Group "' . $request->group . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Pay group deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Pay group not found or could not be deleted.',
        ]);
    }

    public function uploadPayGroup(Request $request) {
        $file = $request->file('file');
        $import = new PayGroupImport();
    
        try {
            Excel::import($import, $file);

            if ($import->hasDuplicates()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Some entries already exist. No data was inserted.',
                    'duplicates' => $import->getDuplicateEntries(),
                ]);
            }

            $validRows = $import->getValidRows();

            if (!empty($validRows)) {
                PayGroup::insert($validRows);

                foreach ($validRows as $row) {
                    GlobalController::insertTransLog(
                        'Payroll Access',
                        'The Pay Group "' . $row['group'] . '" was added with code "' . $row['code'] . '" using file uploader.',
                        '', '', $this->createdBy, $this->ipAddress
                    );
                }
            }
    
            return response()->json([
                'success' => true,
                'message' => 'Pay group uploaded successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading file. ' . $e->getMessage(),
            ]);
        }
    }
}
