<?php

namespace App\Http\Controllers\payroll;

use Illuminate\Http\Request;
use App\Imports\GenericImport;
use App\Models\ChartofAccount;
use App\Models\TransactionClass;
use App\Models\TransactionTypes;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Handlers\HandleGlobal;
use Illuminate\Support\Facades\Validator;

class TransactionTypesController extends Controller
{
    protected $createdBy;
    protected $ipAddress;
    protected $entryTypeMapping;


    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
        $this->entryTypeMapping = [
            'B'  => 'Batch Entry',
            'R'  => 'Recurring Entry',
            'BN' => 'Bonus Entry'
        ];
    }

    public function index(Request $request) {
        $desc = $request->input(key: 'desc');
        $ttype_code = $request->input(key: 'ttype_code');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = [
            'tt.id', 'tt.code', 'tt.desc', 'tt.isdef', 'tt.idclass',
            'tt.entrytype', 'tt.coaids', 'tt.status', 'tt.rate',
            'ca.code as coa_code', 'ca.desc as coa_desc_raw',
            'tc.code as class_code', 'tc.desc as class_desc_raw',
        ];

        $query = DB::table('transactiontype as tt')
                ->leftJoin('chartofaccounts as ca', 'tt.coaids', '=', 'ca.id')
                ->leftJoin('transactionclass as tc', 'tt.idclass', '=', 'tc.id')
                ->select($selectedColumns)
                ->orderBy('tt.id');
        
        if (isset($status)) {
            // gamit para filtering
            $query->where('tt.status', '=', $status);
        }else{
            // default
            $query->where('tt.status', '=', 1);
        }

        if (isset($desc)) {
            $query->where('tt.desc', 'like', "%$desc%");
        }
        if (isset($ttype_code)) {
            $query->where('tt.id', '=', $ttype_code);
        }
        
        $ttypes = $query->paginate($entries);

        $filter['tclassdesc'] = HandleGlobal::getFilterTransClassDesc();
        $filter['coa_desc'] = HandleGlobal::getFilterChartofAccount();
        $filter['ttype_code'] = HandleGlobal::getFilterTransTypesCode();

        foreach ($ttypes as $transtypes) {
            // class human-readable fields (use joined columns, falls back to filter array)
            $transtypes->classname = $transtypes->class_desc_raw ?? null;
            $transtypes->classcode = $transtypes->class_code     ?? null;

            // COA human-readable fields
            $transtypes->coaname = $transtypes->coa_desc_raw ?? null;
            $transtypes->coacode = $transtypes->coa_code     ?? null;

            if (isset($transtypes->entrytype)) {
                $entryTypes = array_map('trim', explode(',', $transtypes->entrytype));
            
                $transtypes->entrytype_name = implode(', ', array_map(function ($type) {
                    return $this->entryTypeMapping[$type] ?? $type;
                }, $entryTypes));
            }
            $transtypes->statname = $transtypes->status == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $ttypes->total(),
            'transtypes' => $ttypes,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    private function validateTransactionType(Request $request, $id = null){
        $rules = [
            'code' => 'required|string|unique:transactiontype,code' . ($id ? ",$id" : ''),
            'ttype_desc' => 'required|string|unique:transactiontype,desc' . ($id ? ",$id" : ''),
        ];

        return Validator::make($request->all(), $rules);
    }

    public function store(Request $request) {
        $validator = $this->validateTransactionType($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $entrytype = is_array($request->input('entrytype')) 
                    ? implode(',', $request->input('entrytype')) 
                    : $request->input('entrytype');

        $newTransactionType = TransactionTypes::create([
            'code' => $request->input('code'),
            'desc' => $request->input('ttype_desc'),
            'idclass' => $request->input('tclass'),
            'entrytype' => $entrytype,
            'coaids' => $request->input('coa'),
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $tTypeID = $newTransactionType->id;

        $newttypes = TransactionTypes::find($tTypeID);

        $tclassName = TransactionClass::find($request->input('tclass'))?->desc;

        $coaName = ChartofAccount::find($request->input('coa'))?->desc;

        $entryTypes = $request->input('entrytype');
        if (is_array($entryTypes)) {
            $entryTypeDescriptions = array_map(function ($type) {
                return $this->entryTypeMapping[$type] ?? $type;
            }, $entryTypes);
            $entryTypeString = implode(', ', $entryTypeDescriptions);
        } else {
            $entryTypeString = $this->entryTypeMapping[$entryTypes] ?? $entryTypes;
        }

        HandleGlobal::insertTransLog('Payroll Access',
        'Added new transaction type.', '',
      'Name: ' . $request->input('ttype_desc') . '| Code: ' .  $request->input('code') .
                '| Transaction Class: ' . $tclassName  . '| Entry Type: ' . $entryTypeString . 
                '| Chart of Account: ' . $coaName,
    $this->createdBy,
    $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Transaction type added successfully.',
            'tclass' => $newttypes,
        ]);
    }

    public function update(Request $request, TransactionTypes $transactionType) {
        $validator = $this->validateTransactionType($request, $transactionType->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $formatEntryType = function ($entryType) {
            if (is_array($entryType)) {
                return implode(', ', array_map(fn($type) => $this->entryTypeMapping[$type] ?? $type, $entryType));
            }
            return $this->entryTypeMapping[$entryType] ?? $entryType;
        };

        $entryTypeOldString = $formatEntryType($transactionType->entrytype);
        $entryTypeString = $formatEntryType($request->input('entrytype'));
        $entrytype = is_array($request->input('entrytype')) ? implode(',', $request->input('entrytype')) : $request->input('entrytype');

        $coaOld = ChartOfAccount::find($transactionType->coaids)?->desc;
        $coaNew = ChartOfAccount::find($request->input('coa'))?->desc;

        $tclassOld = TransactionClass::find($transactionType->idclass)?->desc;
        $tclassNew = TransactionClass::find($request->input('tclass'))?->desc;

        $newStatus  = (int) $request->input('status', 1);
        $newDesc    = $request->input('ttype_desc');
        $newCode    = $request->input('code');

        $fieldsToCheck = [
            'code' => [
                'current' => $transactionType->code,
                'new'     => $newCode,
                'action'  => "Update transaction type code for \"{$newDesc}.\"",
            ],
            'ttype_desc' => [
                'current' => $transactionType->desc,
                'new'     => $newDesc,
                'action'  => "Update transaction type description for \"{$newDesc}.\"",
            ],
            'coa' => [
                'current' => $coaOld,
                'new'     => $coaNew,
                'action'  => "Update chart of account for \"{$newDesc}\" from transaction type.",
            ],
            'tclass' => [
                'current' => $tclassOld,
                'new'     => $tclassNew,
                'action'  => "Update transaction class for \"{$newDesc}\" from transaction type.",
            ],
            'entrytype' => [
                'current' => $entryTypeOldString,
                'new'     => $entryTypeString,
                'action'  => "Update transaction type entry type for \"{$newDesc}.\"",
            ],
            'status' => [
                'current' => $transactionType->status == 1 ? 'Active' : 'Disable',
                'new'     => $newStatus == 1 ? 'Active' : 'Disable',
                'action'  => "Update transaction type status for \"{$newDesc}.\"",
            ],
            'isdef' => [
                'current' => $transactionType->isdef == 1 ? 'Default' : 'Optional',
                'new'     => (int) $request->input('isdef', 0) == 1 ? 'Default' : 'Optional',
                'action'  => "Update default payroll setting for \"{$newDesc}.\"",
            ],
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

        $updated = $transactionType->update([
            'code'       => $request->input('code'),
            'desc'       => $request->input('ttype_desc'),
            'coaids'     => $request->input('coa'),
            'idclass'    => $request->input('tclass'),
            'entrytype'  => $entrytype,
            'rate'       => $request->input('rate', 0),
            'isdef'      => (int) $request->input('isdef', 0),
            'status'     => $request->input('status', 1),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => $updated ? true : false,
            'message' => $updated
                ? 'Transaction type updated successfully.'
                : 'Failed to update transaction type. Please try again.'
        ]);
    }

    public function destroy(TransactionTypes $transactionType) {
        $deleted = $transactionType->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete transaction type. Please try again.'
            ]);
        }

        HandleGlobal::insertTransLog(
            'Payroll Access',
            'The Transaction Type with Description of "' . $transactionType->desc . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Transaction type deleted successfully.'
        ]);
    }

    public function uploadTransactionType(Request $request) {
        $existingCodes = TransactionTypes::pluck('code')->toArray();
        $existingDescriptions = TransactionTypes::pluck('desc')->toArray();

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
                    'idclass' => data_get($row, 'transaction_class'),
                    'coaids' => data_get($row, 'chart_of_account'),
                    'entrytype' => data_get($row, 'entry_type'),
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

        TransactionTypes::insert($import->getValidRows());

        foreach ($import->getValidRows() as $otRate) {
            HandleGlobal::insertTransLog(
                'Payroll Access',
                'The Transaction Type with Description of "' . $otRate['desc'] . '" was imported using file uploader.',
                '',
                'Code: "' . $otRate['code'] . '" | Entry Type: "' . $otRate['entrytype'] . '"',
                $this->createdBy,
                $this->ipAddress
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaction Type successfully imported.']
        );
    }
}
