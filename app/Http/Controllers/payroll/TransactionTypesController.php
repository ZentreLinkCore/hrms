<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\TransactionTypes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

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

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:transactiontype,code',
            'ttypes_desc' => 'required|string|unique:transactiontype,desc'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $entrytype = is_array($request->input('entrytype')) 
                    ? implode(',', $request->input('entrytype')) 
                    : $request->input('entrytype');

        $tTypeID = DB::table('transactiontype')->insertGetId([
            'code' => $request->input('code'),
            'desc' => $request->input('ttypes_desc'),
            'idclass' => $request->input('tclass'),
            'entrytype' => $entrytype,
            'coaids' => $request->input('coa'),
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newttypes = TransactionTypes::where('id', $tTypeID)->first();

        $tclassName = DB::table('transactionclass')
                    ->where('id', $request->input('tclass'))
                    ->value('desc');
        $coaName = DB::table('chartofaccounts')
                    ->where('id', $request->input('coa'))
                    ->value('desc');

        $entryTypes = $request->input('entrytype');
        if (is_array($entryTypes)) {
            $entryTypeDescriptions = array_map(function ($type) {
                return $this->entryTypeMapping[$type] ?? $type;
            }, $entryTypes);
            $entryTypeString = implode(', ', $entryTypeDescriptions);
        } else {
            $entryTypeString = $this->entryTypeMapping[$entryTypes] ?? $entryTypes;
        }

        DB::table('translog')->insert([
            'date' => Carbon::now()->toDateString(),
            'time' => Carbon::now()->toTimeString(),
            'module' => 'Payroll Access',
            'action' => 'Added new transaction type.',
            'oldvalue' => '',
            'newvalue' => 'Name: ' . $request->input('ttypes_desc') .
                            '| Code: ' .  $request->input('code') .
                            '| Transaction Class: ' . $tclassName  .
                            '| Entry Type: ' . $entryTypeString . 
                            '| Chart of Account: ' . $coaName,
            'createdby'  => $this->createdBy,
            'ip_address' => $this->ipAddress,
            'mac_address' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaction type added successfully.',
            'tclass' => $newttypes,
        ], 201);
    }

    public function update(Request $request) {
        $currentData = DB::table('transactiontype')->where('id', $request->id)->first();

        $formatEntryType = function ($entryType) {
            if (is_array($entryType)) {
                return implode(', ', array_map(fn($type) => $this->entryTypeMapping[$type] ?? $type, $entryType));
            }
            return $this->entryTypeMapping[$entryType] ?? $entryType;
        };

        $entryTypeOldString = $formatEntryType($currentData->entrytype);
        $entryTypeString = $formatEntryType($request->input('entrytype'));
        $entrytype = is_array($request->input('entrytype')) ? implode(',', $request->input('entrytype')) : $request->input('entrytype');

        $coaOld = DB::table('chartofaccounts')->where('id', $currentData->coaids)->value('desc') ?? 'Unknown Chart of Account';
        $coaNew = DB::table('chartofaccounts')->where('id', $request->coa)->value('desc') ?? 'Unknown Chart of Account';

        $tclassOld = DB::table('transactionclass')->where('id', $currentData->idclass)->value('desc') ?? 'Unknown Transaction Class';
        $tclassNew = DB::table('transactionclass')->where('id', $request->tclass)->value('desc') ?? 'Unknown Transaction Class';


        $fieldsToCheck = [
            'code'        => [$currentData->code, $request->code, 'Code'],
            'ttype_desc'  => [$currentData->desc, $request->ttype_desc, 'Description'],
            'coa'         => [$coaOld, $coaNew, 'Chart of Account'],
            'tclass'      => [$tclassOld, $tclassNew, 'Transaction Class'],
            'entrytype'   => [$entryTypeOldString, $entryTypeString, 'Entry Type'],
            'status'      => [$currentData->status == 1 ? 'Active' : 'Disabled', $request->status == 1 ? 'Active' : 'Disabled', 'Status']
        ];

        $translogEntries = [];
        foreach ($fieldsToCheck as $field => [$oldValue, $newValue, $label]) {
            if ($request->has($field) && $newValue !== $oldValue) {
                $translogEntries[] = [
                    'date'       => now()->toDateString(),
                    'time'       => now()->toTimeString(),
                    'module'     => 'Payroll Access',
                    'action'     => "{$label} of \"{$request->ttype_desc}\" from Transaction Type Updated.",
                    'oldvalue'   => $oldValue,
                    'newvalue'   => $newValue,
                    'createdby'  => $this->createdBy,
                    'ip_address' => $this->ipAddress,
                    'mac_address'=> null
                ];
            }
        }

        $updated = DB::table('transactiontype')
            ->where('id', $request->id)
            ->update([
                'code'       => $request->code,
                'desc'       => $request->ttype_desc,
                'coaids'     => $request->coa,
                'idclass'    => $request->tclass,
                'entrytype'  => $entrytype,
                'status'     => $request->status,
                'updated_at' => now()
            ]);

        if ($updated) {
            DB::table('translog')->insert($translogEntries);
            return response()->json([
                'success' => true,
                'message' => 'Transaction Type updated successfully.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to update transaction class. Please try again.'
        ], 500);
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
