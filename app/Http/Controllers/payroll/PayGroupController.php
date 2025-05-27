<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Imports\GenericImport;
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

    public function update(Request $request, PayGroup $payGroup) {
        $validator = $this->validatePayGroup($request, $payGroup->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $fieldsToCheck = [
            'code' => [
                'current' => $payGroup->code,
                'new' => $request->code,
                'action' => 'Code for "' . $request->group . '" Pay Group Updated.'
            ],
            'group' => [
                'current' => $payGroup->group,
                'new' => $request->group,
                'action' => 'Description of "' . $request->group . '" Pay Group Updated.'
            ],
            'period' => [
                'current' => $payGroup->period,
                'new' => $request->period,
                'action' => 'Processing Period of "' . $request->group . '" Pay Group Updated.'
            ],
            'status' => [
                'current' => $payGroup->flags == 1 ? 'Active' : 'Disable',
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

        $updated = $payGroup->update([
                'code' => $request->code,
                'group' => $request->group,
                'flags' => $request->status,
                'updated_at' => now()
            ]);

        return response()->json([
            'success' => $updated ? true : false,
            'message' => $updated
                        ? 'Pay group updated successfully.'
                        : 'Failed to update pay group. Please try again.'
        ]);
    }

    public function destroy(PayGroup $payGroup) {
        $deleted = $payGroup->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete Pay Group. Please try again.'
            ]);
        }

        GlobalController::insertTransLog('Payroll Access',
            'The Pay Group "' . $payGroup->group . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Pay Group deleted successfully.'
        ]);
    }

    public function uploadPayGroup(Request $request) {
        $existingCode = PayGroup::pluck('code')->toArray();
        $existingGroups = PayGroup::pluck('group')->toArray();
    
        $import = new GenericImport(function ($rows, $importInstance) use ($existingCode, $existingGroups) {
            $incoming = [];

            foreach($rows as $index => $row) {
                $rowNumber = $index + 2;
                $code = data_get($row, 'code');
                $payGroup = data_get($row, 'pay_group');

                if (empty($code) && empty($payGroup)) continue;

                foreach ($incoming as $existingRow) {
                    if ($existingRow['code'] === $code || $existingRow['pay_group'] === $payGroup) {
                        $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate in uploaded file");
                        continue 2;
                    }
                }

                if (in_array($code, $existingCode)) {
                    $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate code found");
                    continue;
                }
                if (in_array($payGroup, $existingGroups)) {
                    $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate pay group found");
                    continue;
                }

                $incoming[] = ['code' => $code, 'pay_group' => $payGroup];

                $importInstance->addValidRow([
                    'code' => $code,
                    'group' => $payGroup,
                    'period' => data_get($row, 'processing_type'),
                    'flags' => 1,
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

        PayGroup::insert($import->getValidRows());

        foreach ($import->getValidRows() as $payGroup) {
            GlobalController::insertTransLog(
                'Payroll Access',
                'The Pay Group with Description of "' . $payGroup['group'] . '" was imported using file uploader.',
                '',
                'Code: "' . $payGroup['code'] . '" | Processing Period: "' . $payGroup['period'] . '"',
                $this->createdBy,
                $this->ipAddress
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Pay group successfully imported.']
        );
    }
}
