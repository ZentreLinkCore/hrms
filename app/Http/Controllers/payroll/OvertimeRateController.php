<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Imports\OvertimeRateImport;
use App\Models\OvertimeRate;
use App\Models\ChartofAccount;
use App\Models\TransactionClass;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class OvertimeRateController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        $otdesc = $request->input(key: 'otdesc');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','code', 'desc', 'rate', 'payregfields', 'idclass', 'coaids', 'status'];
        
        $query = DB::table('overtime_rates')
                ->select($selectedColumns)
                ->orderBy('desc');
        
        if (isset($status)) {
            // gamit para filtering
            $query->where('status', '=', $status);
        }else{
            // default
            $query->where('status', '=', 1);
        }

        if (isset($otdesc)) {
            $query->where('desc', 'like', "%$otdesc%");
        }
        
        $otrates = $query->paginate($entries);

        $filter['tclassdesc'] = GlobalController::getFilterTransClassDesc();
        $filter['coadesc'] = GlobalController::getFilterChartofAccount();

        foreach ($otrates as $overtimerates) {
            if (isset($overtimerates->idclass)) {
                $values = array_column($filter['tclassdesc'], 'value');
                $index = array_search($overtimerates->idclass, $values);
                $overtimerates->tclassdesc = $filter['tclassdesc'][$index]['label'];
            }
            if (isset($overtimerates->coaids)) {
                $values = array_column($filter['coadesc'], 'value');
                $index = array_search($overtimerates->coaids, $values);
                $overtimerates->coadesc = $filter['coadesc'][$index]['label'];
            }
            $overtimerates->statname = $overtimerates->status == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $otrates->total(),
            'overtimerates' => $otrates,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    private function validateOvertimeRate(Request $request, $id = null){
        $rules = [
            'code' => 'required|string|unique:overtime_rates,code' . ($id ? ",$id" : ''),
            'desc' => 'required|string|unique:overtime_rates,desc' . ($id ? ",$id" : ''),
        ];

        return Validator::make($request->all(), $rules);
    }

    public function store(Request $request) {
        $validator = $this->validateOvertimeRate($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $newOvertimeRate = OvertimeRate::create([
            'code' => $request->input('code'),
            'desc' => $request->input('desc'),
            'rate' => $request->input('rate'),
            'idclass' => $request->input('tclass'),
            'coaids' => $request->input('coadesc'),
            'status' => 1,
        ]);
        
        $otRateID = $newOvertimeRate->id;

        $newotrate = OvertimeRate::find($otRateID);

        GlobalController::insertTransLog('Payroll Access',
        'Added overtime rate.', '',
      'Code: ' . $request->input('code') . '| Description: ' .  $request->input('desc') . '| Rate: ' . $request->input('rate'),
        $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Overtime rate added successfully.',
            'overtimerate' => $newotrate,
        ]);
    }

    public function update(Request $request) {
        $validator = $this->validateOvertimeRate($request, $request->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $currentData = OvertimeRate::find($request->id);

        $currentCoaDesc = ChartOfAccount::find($currentData->coaids)?->desc;
        $newCoaDesc = ChartOfAccount::find($request->coadesc)?->desc;

        $currentTclassDesc = TransactionClass::find($currentData->idclass)?->desc;
        $newTclassDesc = TransactionClass::find($request->tclass)?->desc;

        $fieldsToCheck = [
            'code' => [
                'current' => $currentData->code,
                'new' => $request->code,
                'action' => "Update overtime code for \"{$request->desc}.\""
            ],
            'desc' => [
                'current' => $currentData->desc,
                'new' => $request->desc,
                'action' => "Update overtime description for \"{$request->desc}.\""
            ],
            'rate' => [
                'current' => $currentData->rate,
                'new' => $request->rate,
                'action' => "Update overtime rate for \"{$request->desc}.\""
            ],
            'coadesc' => [
                'current' => $currentCoaDesc,
                'new' => $newCoaDesc,
                'action' => "Update chart of account for \"{$request->desc}\" from overtime rates."
            ],
            'tclass' => [
                'current' => $currentTclassDesc,
                'new' => $newTclassDesc,
                'action' => "Update transaction class for \"{$request->desc}\" from overtime rate."
            ],
            'status' => [
                'current' => $currentData->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => "Update overtime status for \"{$request->desc}.\""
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

        $updated = $currentData->update([
            'code' => $request->code,
            'desc' => $request->desc,
            'rate' => $request->rate,
            'coaids' => $request->coadesc,
            'idclass' => $request->tclass,
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => $updated ? true : false,
            'message' => $updated
                ? 'Overtime rate updated successfully.'
                : 'Failed to update overtime rate. Please try again.'
        ]);
    }

    public function delete(Request $request) {
        $overtimeRate = OvertimeRate::find($request->id);

        if ($overtimeRate) {
            $overtimeRate->delete();

            GlobalController::insertTransLog(
                'Payroll Access',
                'The Overtime Rate with Description of "' . $overtimeRate->desc . '" Deleted.',
                '', '', $this->createdBy, $this->ipAddress
            );

            return response()->json([
                'success' => true,
                'message' => 'Overtime rate deleted successfully.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Overtime rate not found or could not be deleted.'
        ]);
    }

    public function uploadOvertimeRate(Request $request) {
        $file = $request->file('file');
        $import = new OvertimeRateImport();
    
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
                OvertimeRate::insert($validRows);

                foreach ($validRows as $row) {
                    GlobalController::insertTransLog(
                        'Payroll Access',
                        'The Overtime Rate with Description of "' . $row['desc'] . '" was added using file uploader.',
                        '', 'Description: "'. $row['desc'] .'", Code: "'.$row['code'].'", Rate: "'.$row['rate'].'"',
                        $this->createdBy, $this->ipAddress
                    );
                }
            }
    
            return response()->json([
                'success' => true,
                'message' => 'Overtime rate uploaded successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading file. ' . $e->getMessage(),
            ]);
        }
    }
}
