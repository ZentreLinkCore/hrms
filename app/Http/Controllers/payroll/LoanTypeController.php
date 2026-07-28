<?php

namespace App\Http\Controllers\payroll;

use App\Models\LoanTypes;
use Illuminate\Http\Request;
use App\Imports\GenericImport;
use App\Models\TransactionTypes;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Handlers\HandleGlobal;
use Illuminate\Support\Facades\Validator;

class LoanTypeController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        $desc = $request->input(key: 'desc');
        $loan_code = $request->input(key: 'loan_code');
        $type = $request->input(key: 'type');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','code', 'desc', 'type', 'loan_mode', 'priority', 'idtrans', 'status'];
        
        $query = DB::table('loantype')
                ->select($selectedColumns)
                ->orderBy('id');
        
        if ($request->has('status') && $request->input('status') !== null && $request->input('status') !== '') {
            $query->where('status', '=', $status);
        }

        if (isset($desc) && $desc !== '') {
            $query->where('desc', 'like', "%$desc%");
        }
        if (isset($loan_code) && $loan_code !== '') {
            $query->where('id', '=', $loan_code);
        }
        if (isset($type) && $type !== '') {
            $query->where('type', '=', $type);
        }
        
        $ltypes = $query->paginate($entries);

        $filter['trans_type'] = HandleGlobal::getFilterTransTypesCode();
        $filter['loan_code'] = HandleGlobal::getFilterLoanType();

        foreach ($ltypes as $loantype) {
            if($loantype->type == 1) {
                $loantype->typename = 'Government';
            }elseif($loantype->type == 2) {
                $loantype->typename = 'Company';
            }elseif($loantype->type == 3) {
                $loantype->typename = 'Third Party';
            }

            if (isset($loantype->idtrans)) {
                $values = array_column($filter['trans_type'], 'id');
                $index = array_search($loantype->idtrans, $values);
                if ($index !== false && isset($filter['trans_type'][$index]['name'])) {
                    $loantype->trans_type = $filter['trans_type'][$index]['name'];
                }
            }

            $loantype->statname = $loantype->status == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $ltypes->total(),
            'loantype' => $ltypes,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    public function store(Request $request) {
        $validator = $this->validateLoanType($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $newLoanType = LoanTypes::create([
            'code' => $request->input('code'),
            'desc' => $request->input('ltypes_desc'),
            'type' => $request->input('type'),
            'loan_mode' => $request->input('mode'),
            'idtrans' => $request->input('trans_type'),
            'priority' => $request->input('priority'),
            'status' => $request->input('status', 1),
        ]);
        
        $loanTypeID = $newLoanType->id;

        $newloantypes = LoanTypes::find($loanTypeID);

        $tTypesName = TransactionTypes::find($request->input('trans_type'))?->desc;
        $typeName = $request->input('type') == 1 ? 'Government' : ($request->input('type') == 2 ? 'Company' : 'Third Party');

        HandleGlobal::insertTransLog('Payroll Access',
            'Added loan type.', '',
            'Name: ' . $request->input('ltypes_desc') . '| Code: ' .  $request->input('code') .
            '| Type: ' . $typeName  . '| Loan Mode: ' . $request->input('mode') . 
            '| Transaction Type: ' . $tTypesName . '| Priority: ' .$request->input('priority'),
            $this->createdBy,
            $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Loan type added successfully.',
            'loantypes' => $newloantypes,
        ]);
    }

    public function update(Request $request, LoanTypes $loanType) {
        $validator = $this->validateLoanType($request, $loanType->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $fieldsToCheck = [
            'code' => [
                'current' => $loanType->code,
                'new' => $request->code,
                'action' => 'Code for "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'ltypes_desc' => [
                'current' => $loanType->desc,
                'new' => $request->ltypes_desc,
                'action' => 'Description of "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'type' => [
                'current' => $loanType->type == 1 ? 'Government' : ($loanType->type == 2 ? 'Company' : 'Third Party'),
                'new' => $request->type == 1 ? 'Government' : ($request->type == 2 ? 'Company' : 'Third Party'),
                'action' => 'Type of "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'mode' => [
                'current' => $loanType->loan_mode,
                'new' => $request->mode,
                'action' => 'Mode of "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'trans_type' => [
                'current' => TransactionTypes::find($loanType->idtrans)?->desc,
                'new' => TransactionTypes::find($request->trans_type)?->desc,
                'action' => 'Transaction Type of "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'priority' => [
                'current' => $loanType->priority,
                'new' => $request->priority,
                'action' => 'Priority of "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'status' => [
                'current' => $loanType->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status of "' . $request->ltypes_desc . '" from Loan Type Updated.'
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

        $updated = $loanType->update([
            'code' => $request->code,
            'desc' => $request->ltypes_desc,
            'type' => $request->type,
            'loan_mode' => $request->mode,
            'idtrans' => $request->trans_type,
            'priority' => $request->priority,
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => $updated ? true : false,
            'message' => $updated
                ? 'Loan type updated successfully.'
                : 'Failed to update loan type. Please try again.'
        ]);
    }

    private function validateLoanType(Request $request, $id = null){
        $rules = [
            'code' => 'required|string|unique:loantype,code' . ($id ? ",$id" : ''),
            'ltypes_desc' => 'required|string|unique:loantype,desc' . ($id ? ",$id" : ''),
        ];

        return Validator::make($request->all(), $rules);
    }


    public function destroy(LoanTypes $loanType) {
        $deleted = $loanType->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete loan type. Please try again.'
            ]);
        }

        HandleGlobal::insertTransLog('Payroll Access',
            'The Loan Type "' . $loanType->desc . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Loan type deleted successfully.'
        ]);
    }

    public function uploadLoanType(Request $request) {
        $existingCodes = LoanTypes::pluck('code')->toArray();
        $existingDescriptions = LoanTypes::pluck('desc')->toArray();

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
                    'type' => data_get($row, 'type'),
                    'loan_mode' => data_get($row, 'mode'),
                    'priority' => data_get($row, 'priority'),
                    'idtrans' => data_get($row, 'transaction_type'),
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

        LoanTypes::insert($import->getValidRows());

        foreach ($import->getValidRows() as $lTypes) {
            $loanType = ($lTypes['type'] == 1) ? 'Government' : (($lTypes['type'] == 2) ? 'Company' : 'Third Party');

            HandleGlobal::insertTransLog(
                'Payroll Access',
                'The Loan Type with Description of "' . $lTypes['desc'] . '" was imported using file uploader.',
                '',
                'Code: "' . $lTypes['code'] . '" | Type: "' . $loanType . '"',
                $this->createdBy,
                $this->ipAddress
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Loan type successfully imported.']
        );
    }
}
