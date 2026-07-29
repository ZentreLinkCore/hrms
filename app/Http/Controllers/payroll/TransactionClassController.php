<?php

namespace App\Http\Controllers\payroll;

use Illuminate\Http\Request;
use App\Imports\GenericImport;
use App\Models\TransactionClass;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Handlers\HandleGlobal;
use Illuminate\Support\Facades\Validator;

class TransactionClassController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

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

        $filter['tclass_code'] = HandleGlobal::getFilterTransClassCode();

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

    private function validateTransactionClass(Request $request, $id = null){
        $rules = [
            'code' => 'required|string|unique:transactionclass,code' . ($id ? ",$id" : ''),
            'tclass_desc' => 'required|string|unique:transactionclass,desc' . ($id ? ",$id" : ''),
        ];

        return Validator::make($request->all(), $rules);
    }

    public function store(Request $request) {
        $validator = $this->validateTransactionClass($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $newTransactionType = TransactionClass::create([
            'code' => $request->input('code'),
            'desc' => $request->input('tclass_desc'),
            'istax' => $request->input('istax'),
            'transtype' => $request->input('transtype'),
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $transactionTypeID = $newTransactionType->id;

        $newtransactiontypes = TransactionClass::find($transactionTypeID);

        $taxTypeName = $request->input('istax') == 0 ? 'Non-taxable' : 'Taxable';
        $typeName = $request->input('transtype') == 0 ? 'Deductions' : 'Earnings';


        HandleGlobal::insertTransLog('Payroll Access',
        'Added new transaction class.', '',
      'Name: ' . $request->input('tclass_desc') . '| Code: ' .  $request->input('code') .
                '| Tax Type: ' . $taxTypeName  . '| Transaction Type: ' . $typeName,
    $this->createdBy,
    $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Transaction class added successfully.',
            'tclass' => $newtransactiontypes,
        ]);
    }

    public function update(Request $request, TransactionClass $transactionClass) {
        $validator = $this->validateTransactionClass($request, $transactionClass->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $fieldsToCheck = [
            'code' => [
                'current' => $transactionClass->code,
                'new' => $request->code,
                'action' => 'Code for "' . $request->tclass_desc . '" from Transaction Class Updated.'
            ],
            'tclass_desc' => [
                'current' => $transactionClass->desc,
                'new' => $request->tclass_desc,
                'action' => 'Description of "' . $request->tclass_desc . '" from Transaction Class Updated.'
            ],
            'istax' => [
                'current' => $transactionClass->istax == 1 ? 'Taxable' : 'Non-taxable',
                'new' => $request->istax == 1 ? 'Taxable' : 'Non-taxable',
                'action' => 'Tax Type of "' . $request->tclass_desc . '" from Transaction Class Updated.'
            ],
            'transtype' => [
                'current' => $transactionClass->transtype == 1 ? 'Earnings' : 'Deductions',
                'new' => $request->transtype == 1 ? 'Earnings' : 'Deductions',
                'action' => 'Transaction Type of "' . $request->tclass_desc . '" from Transaction Class Updated.'
            ],
            'status' => [
                'current' => $transactionClass->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status of "' . $request->tclass_desc . '" from Transaction Class Updated.'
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

        $updated = $transactionClass->update([
            'code' => $request->code,
            'desc' => $request->tclass_desc,
            'istax' => $request->istax,
            'transtype' => $request->transtype,
            'status' => ($request->has('status') && $request->status !== null) ? $request->status : $transactionClass->status,
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => $updated ? true : false,
            'message' => $updated
                ? 'Transaction class updated successfully.'
                : 'Failed to update transaction class. Please try again.'
        ]);
    }

    public function destroy(TransactionClass $transactionClass) {
        $deleted = $transactionClass->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete transaction class. Please try again.'
            ]);
        }

        HandleGlobal::insertTransLog('Payroll Access',
            'The Loan Type "' . $transactionClass->desc . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Transaction class deleted successfully.'
        ]);
    }

    public function uploadTransactionClass(Request $request) {
        $existingCodes = TransactionClass::pluck('code')->toArray();
        $existingDescriptions = TransactionClass::pluck('desc')->toArray();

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
                    'istax' => data_get($row, 'tax_type'),
                    'transtype' => data_get($row, 'transaction_type'),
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

        TransactionClass::insert($import->getValidRows());

        foreach ($import->getValidRows() as $transactionClass) {
            HandleGlobal::insertTransLog(
                'Payroll Access',
                'The Transaction Class with Description of "' . $transactionClass['desc'] . '" was imported using file uploader.',
                '',
                'Code: "'.$transactionClass['code'].'" | Tax Type: "'.($transactionClass['istax'] == 0 ? 'Non-taxable' : 'Taxable') .'" | Transaction Type: "'.($transactionClass['transtype'] == 0 ? 'Deduction' : 'Earnings').'"', 
                $this->createdBy,
                $this->ipAddress
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaction class successfully imported.']
        );
    }
}
