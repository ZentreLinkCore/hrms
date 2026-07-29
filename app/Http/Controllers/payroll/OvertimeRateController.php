<?php

namespace App\Http\Controllers\payroll;

use App\Models\OvertimeRate;
use Illuminate\Http\Request;
use App\Imports\GenericImport;
use App\Models\ChartofAccount;
use Illuminate\Validation\Rule;
use App\Models\TransactionClass;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Handlers\HandleGlobal;
use Illuminate\Support\Facades\Validator;

class OvertimeRateController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        $otdesc = $request->input('search') ?? $request->input('otdesc');
        $status = $request->input('status');
        $entries = $request->input('per_page') ?? $request->input('entries', 10);

        $selectedColumns = ['id','code', 'desc', 'rate', 'payregfields', 'idclass', 'coaids', 'status'];
        
        $query = DB::table('overtime_rates')
                ->select($selectedColumns)
                ->orderBy('code', 'asc');
        
        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            $query->where('status', '=', $status);
        }

        if (!empty($otdesc)) {
            $query->where(function($q) use ($otdesc) {
                $q->where('desc', 'like', '%' . $otdesc . '%')
                  ->orWhere('code', 'like', '%' . $otdesc . '%');
            });
        }
        
        $otrates = $query->paginate($entries);

        $filter['tclassdesc'] = HandleGlobal::getFilterTransClassDesc();
        $filter['coadesc'] = HandleGlobal::getFilterChartofAccount();

        foreach ($otrates as $overtimerates) {
            if (isset($overtimerates->idclass)) {
                $values = array_column($filter['tclassdesc'], 'id');
                $index = array_search($overtimerates->idclass, $values);
                if ($index !== false && isset($filter['tclassdesc'][$index])) {
                    $overtimerates->tclassdesc = $filter['tclassdesc'][$index]['text'];
                }
            }
            if (isset($overtimerates->coaids)) {
                $values = array_column($filter['coadesc'], 'id');
                $index = array_search($overtimerates->coaids, $values);
                if ($index !== false && isset($filter['coadesc'][$index])) {
                    $overtimerates->coadesc = $filter['coadesc'][$index]['text'];
                }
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
            'code' => [
                'required',
                'string',
                Rule::unique('overtime_rates', 'code')->ignore($id)
            ],
            'desc' => [
                'required',
                'string',
                Rule::unique('overtime_rates', 'desc')->ignore($id)
            ]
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

        HandleGlobal::insertTransLog('Payroll Access',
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

    public function update(Request $request, OvertimeRate $overtimeRate) {
        $validator = $this->validateOvertimeRate($request, $overtimeRate->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $currentCoaDesc = ChartOfAccount::find($overtimeRate->coaids)?->desc;
        $newCoaDesc = ChartOfAccount::find($request->coadesc)?->desc;

        $currentTclassDesc = TransactionClass::find($overtimeRate->idclass)?->desc;
        $newTclassDesc = TransactionClass::find($request->tclass)?->desc;

        $fieldsToCheck = [
            'code' => [
                'current' => $overtimeRate->code,
                'new' => $request->code,
                'action' => "Update overtime code for \"{$request->desc}.\""
            ],
            'desc' => [
                'current' => $overtimeRate->desc,
                'new' => $request->desc,
                'action' => "Update overtime description for \"{$request->desc}.\""
            ],
            'rate' => [
                'current' => $overtimeRate->rate,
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
                'current' => $overtimeRate->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => "Update overtime status for \"{$request->desc}.\""
            ]
        ];

        foreach ($fieldsToCheck as $field => $details) {
            if ($request->has($field) && (string) $details['new'] !== (string) $details['current']) {
                HandleGlobal::insertTransLog(
                    'Payroll Access',
                    $details['action'],
                    $details['current'],
                    $details['new'],
                    $this->createdBy,
                    $this->ipAddress
                );
            }
        }

        $updated = $overtimeRate->update([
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

    public function destroy(OvertimeRate $overtimeRate) {
        $deleted = $overtimeRate->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete Overtime Rate. Please try again.'
            ]);
        }

        HandleGlobal::insertTransLog(
            'Payroll Access',
            'The Overtime Rate with Description of "' . $overtimeRate->desc . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Overtime Rate deleted successfully.'
        ]);
    }

    public function uploadOvertimeRate(Request $request) {
        $existingCodes = OvertimeRate::pluck('code')->toArray();
        $existingDescriptions = OvertimeRate::pluck('desc')->toArray();

        $import = new GenericImport(function ($rows, $importInstance) use ($existingCodes, $existingDescriptions) {
            $incoming = [];

            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;
                $code = data_get($row, 'code');
                $desc = data_get($row, 'description');

                if (empty($code) && empty($desc)) continue;

                foreach ($incoming as $existingRow) {
                    if ($existingRow['code'] === $code || $existingRow['desc'] === $desc) {
                        $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate in uploaded file");
                        continue 2;
                    }
                }

                if (in_array($code, $existingCodes)) {
                    $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate code found");
                    continue;
                }
                if (in_array($desc, $existingDescriptions)) {
                    $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate description found");
                    continue;
                }

                $incoming[] = ['code' => $code, 'desc' => $desc];

                $importInstance->addValidRow([
                    'code' => $code,
                    'desc' => $desc,
                    'rate' => data_get($row, 'rate'),
                    'idclass' => data_get($row, 'transaction_class'),
                    'coaids' => data_get($row, 'chart_of_account'),
                    'status' => 1,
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

        OvertimeRate::insert($import->getValidRows());

        foreach ($import->getValidRows() as $otRate) {
            HandleGlobal::insertTransLog(
                'Payroll Access',
                'The Overtime with Description of "' . $otRate['desc'] . '" was imported using file uploader.',
                '',
                'Code: "' . $otRate['code'] . '" | Rate: "' . $otRate['rate'] . '"',
                $this->createdBy,
                $this->ipAddress
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Overtime rate successfully imported.']
        );
    }
}
