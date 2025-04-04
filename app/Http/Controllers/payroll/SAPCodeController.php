<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\SAPCodes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class SAPCodeController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        $desc = $request->input(key: 'desc');
        $sap_code = $request->input(key: 'sap_code');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','sapcodes', 'desc', 'coaid', 'status'];
        
        $query = DB::table('sapcodes')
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
            $query->where('coaid', '=', $desc);
        }
        if (isset($sap_code)) {
            $query->where('id', '=', $sap_code);
        }
        
        $sapcode = $query->paginate($entries);

        $filter['coa_desc'] = GlobalController::getFilterChartofAccount();
        $filter['sap_code'] = GlobalController::getFilterSAPCodes();

        foreach ($sapcode as $sap) {
            if (isset($sap->coaid)) {
                $values = array_column($filter['coa_desc'], 'value');
                $index = array_search($sap->coaid, $values);
                $sap->coa_desc = $filter['coa_desc'][$index]['label'];
            }

            $sap->statname = $sap->status == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $sapcode->total(),
            'sapcode' => $sapcode,
            'filtersapcode' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    private function validateSAPCode(Request $request, $id = null){
        $rules = [
            'sapcodes' => 'required|string|unique:sapcodes,sapcodes' . ($id ? ",$id" : ''),
            'sap_desc' => 'required|string|unique:sapcodes,desc' . ($id ? ",$id" : ''),
        ];

        return Validator::make($request->all(), $rules);
    }

    public function store(Request $request) {
        $validator = $this->validateSAPCode($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $newSAPCode = SAPCodes::create([
            'sapcodes' => $request->input('sapcodes'),
            'desc' => $request->input('sap_desc'),
            'coaid' => $request->input('coa'),
            'status' => 1,
        ]);

        $sapCodeID = $newSAPCode->id;

        $newsapcode = SAPCodes::find($sapCodeID);

        GlobalController::insertTransLog('Payroll Access',
        'Added SAP code.', '',
      'Name: ' . $request->input('sap_desc') . ', Code: ' .  $request->input('sapcodes') . ', Chart of Account: ' . $request->input('coa'),
        $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'SAP code added successfully.',
            'sapcode' => $newsapcode,
        ]);
    }

    public function update(Request $request) {
        $createdBy = Auth::id();
        $ipAddress = $request->ip();

        $currentData = DB::table('sapcodes')->where('id', $request->id)->first();

        $translogEntries = [];

        $fieldsToCheck = [
            'sapcodes' => [
                'current' => $currentData->sapcodes,
                'new' => $request->sapcodes,
                'action' => 'Code for "' . $request->sap_desc . '" from SAP Codes Updated.'
            ],
            'sap_desc' => [
                'current' => $currentData->desc,
                'new' => $request->sap_desc,
                'action' => 'Description of "' . $request->sap_desc . '" from SAP Codes Updated.'
            ],
            'coa' => [
                'current' => DB::table('chartofaccounts')->where('id', $currentData->coaid)->value('desc') ?? 'Unknown Chart of Account',
                'new' => DB::table('chartofaccounts')->where('id', $request->coa)->value('desc') ?? 'Unknown Chart of Account',
                'action' => 'Chart of Account of "' . $request->coa_desc . '" from SAP Codes Updated.'
            ],
            'status' => [
                'current' => $currentData->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status of "' . $request->coa_desc . '" from SAP Codes Updated.'
            ]
        ];

        foreach ($fieldsToCheck as $field => $details) {
            if ($request->has($field) && $details['new'] !== $details['current']) {
                $translogEntries[] = [
                    'date' => now()->toDateString(),
                    'time' => now()->toTimeString(),
                    'module' => 'Payroll Access',
                    'action' => $details['action'],
                    'oldvalue' => $details['current'],
                    'newvalue' => $details['new'],
                    'createdby' => $createdBy,
                    'ip_address' => $ipAddress,
                    'mac_address' => null,
                ];
            }
        }

        $updated = DB::table('sapcodes')
            ->where('id', $request->id)
            ->update([
                'sapcodes' => $request->sapcodes,
                'desc' => $request->sap_desc,
                'coaid' => $request->coa,
                'status' => $request->status,
                'updated_at' => now()
            ]);

        if ($updated) {
            DB::table('translog')->insert($translogEntries);

            return response()->json([
                'success' => true,
                'message' => 'SAP code updated successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update SAP code. Please try again.'
            ], 500);
        }
    }

    public function delete(Request $request) {
        $createdBy = Auth::id();
        $ipAddress = $request->ip();

        $deleted = DB::table('sapcodes')->where('id', $request->id)->delete();

        DB::table('translog')->insert([
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'module' => 'Payroll Access',
            'action' => 'The SAP Code "' . $request->input('sapcode_desc') . '" Deleted.',
            'oldvalue' => '',
            'newvalue' => '',
            'createdby' => $createdBy,
            'ip_address' => $ipAddress,
            'mac_address' => '',
        ]);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'SAP Code deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'SAP Code not found or could not be deleted.',
        ], 404);
    }
}
