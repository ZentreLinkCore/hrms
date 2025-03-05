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
                $entryTypesMap = [
                    'B' => 'Batch Entry',
                    'R' => 'Recurring Entry',
                    'BN' => 'Bonus Entry',
                ];
                $entryTypes = array_map('trim', explode(',', $transtypes->entrytype));
        
                $transtypes->entrytype_name = implode(', ', array_map(function ($type) use ($entryTypesMap) {
                    return $entryTypesMap[$type] ?? $type;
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

        $createdBy = Auth::id();
        $ipAddress = $request->ip();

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

        $entryTypeMapping = [
            'B'  => 'Batch Entry',
            'R'  => 'Recurring Entry',
            'BN' => 'Bonus Entry'
        ];

        $entryTypes = $request->input('entrytype');
        if (is_array($entryTypes)) {
            $entryTypeDescriptions = array_map(function ($type) use ($entryTypeMapping) {
                return $entryTypeMapping[$type] ?? $type;
            }, $entryTypes);
            $entryTypeString = implode(', ', $entryTypeDescriptions);
        } else {
            $entryTypeString = $entryTypeMapping[$entryTypes] ?? $entryTypes;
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
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaction type added successfully.',
            'tclass' => $newttypes,
        ], 201);
    }
}
