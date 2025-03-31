<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\TransactionTypes;
use App\Models\TransactionClass;
use App\Models\ChartofAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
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

        $selectedColumns = ['tt.id','tt.code', 'tt.desc', 'tt.isdef', 'tt.idclass', 'tt.entrytype', 'tt.coaids', 'tt.status', 'ca.code as coa_code'];
        
        $query = DB::table('transactiontype as tt')
                ->leftJoin('chartofaccounts as ca', 'tt.coaids', '=', 'ca.id')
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

        $filter['tclassdesc'] = GlobalController::getFilterTransClassDesc();
        $filter['coa_desc'] = GlobalController::getFilterChartofAccount();
        $filter['ttype_code'] = GlobalController::getFilterTransTypesCode();

        foreach ($ttypes as $transtypes) {
            if (isset($transtypes->idclass)) {
                $values = array_column($filter['tclassdesc'], 'value');
                $index = array_search($transtypes->idclass, $values);
                $transtypes->tclassdesc = $filter['tclassdesc'][$index]['label'];
            }
            if (isset($transtypes->coaids)) {
                $values = array_column($filter['coa_desc'], 'value');
                $index = array_search($transtypes->coaids, $values);
                $transtypes->coa_desc = $filter['coa_desc'][$index]['label'];
            }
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

        GlobalController::insertTransLog('Payroll Access',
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
        $coaNew = ChartOfAccount::find($request->coa)?->desc;

        $tclassOld = TransactionClass::find($transactionType->idclass)?->desc;
        $tclassNew = TransactionClass::find($request->tclass)?->desc;

        $fieldsToCheck = [
            'code' => [
                'current' => $transactionType->code,
                'new' => $request->code,
                'action' => "Update transaction type code for \"{$request->ttype_desc}.\""
            ],
            'ttype_desc' => [
                'current' => $transactionType->desc,
                'new' => $request->ttype_desc,
                'action' => "Update transaction type description for \"{$request->ttype_desc}.\""
            ],
            'coa' => [
                'current' => $coaOld,
                'new' => $coaNew,
                'action' => "Update chart of account for \"{$request->ttype_desc}\" from transaction type."
            ],
            'tclass' => [
                'current' => $tclassOld,
                'new' => $tclassNew,
                'action' => "Update transaction class for \"{$request->ttype_desc}\" from transaction type."
            ],
            'entrytype' => [
                'current' => $entryTypeOldString,
                'new' => $entryTypeString,
                'action' => "Update transaction type entry type for \"{$request->ttype_desc}.\""
            ],
            'status' => [
                'current' => $transactionType->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => "Update transaction type status for \"{$request->ttype_desc}.\""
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

        $updated = $transactionType->update([
            'code'       => $request->code,
            'desc'       => $request->ttype_desc,
            'coaids'     => $request->coa,
            'idclass'    => $request->tclass,
            'entrytype'  => $entrytype,
            'status'     => $request->status,
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => $updated ? true : false,
            'message' => $updated
                ? 'Transaction type updated successfully.'
                : 'Failed to update transaction type. Please try again.'
        ]);
    }

    public function delete(Request $request) {
        $deleted = DB::table('transactiontype')->where('id', $request->id)->delete();

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'Payroll Access',
            'action' => 'The Transaction Type "' . $request->input('ttype_desc') . '" Deleted.',
            'oldvalue' => '',
            'newvalue' => '',
            'createdby'  => $this->createdBy,
            'ip_address' => $this->ipAddress,
            'mac_address' => null,
        ]);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Transaction Type deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Transaction Type not found or could not be deleted.',
        ], 404);
    }

}
