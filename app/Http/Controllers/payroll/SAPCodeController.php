<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Imports\GenericImport;
use App\Models\SAPCodes;
use App\Models\ChartofAccount;
use App\Handlers\HandleGlobal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class SAPCodeController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        $desc = $request->input('desc');
        $sap_code = $request->input('sap_code');
        $status = $request->input('status');
        $search = $request->input('search');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','sapcodes', 'desc', 'coaid', 'status'];
        
        $query = DB::table('sapcodes')
                ->select($selectedColumns)
                ->orderBy('id');
        
        if (isset($status) && $status !== '' && $status !== null) {
            // gamit para filtering
            $query->where('status', '=', $status);
        } else {
            // default
            $query->where('status', '=', 1);
        }

        if (isset($desc) && $desc !== '' && $desc !== null) {
            $query->where('coaid', '=', $desc);
        }

        if (isset($sap_code) && $sap_code !== '' && $sap_code !== null) {
            $query->where('id', '=', $sap_code);
        }

        if (isset($search) && $search !== '' && $search !== null) {
            $query->where(function($q) use ($search) {
                $q->where('sapcodes', 'like', "%$search%")
                  ->orWhere('desc', 'like', "%$search%");
            });
        }
        
        $sapcode = $query->paginate($entries);

        $filter['coa_desc'] = HandleGlobal::getFilterChartofAccount();
        $filter['sap_code'] = HandleGlobal::getFilterSAPCodes();

        foreach ($sapcode as $sap) {
            if (isset($sap->coaid)) {
                $values = array_column($filter['coa_desc'], 'id');
                $index = array_search($sap->coaid, $values);
                if ($index !== false && isset($filter['coa_desc'][$index]['text'])) {
                    $sap->coa_desc = $filter['coa_desc'][$index]['text'];
                } else {
                    $sap->coa_desc = 'Unmapped';
                }
            } else {
                $sap->coa_desc = 'Unmapped';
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

        HandleGlobal::insertTransLog('Payroll Access',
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

    public function update(Request $request, SAPCodes $sapCode) {
        $validator = $this->validateSAPCode($request, $sapCode->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $currentCoaDesc = ChartOfAccount::find($sapCode->coaid)?->desc;
        $newCoaDesc = ChartOfAccount::find($request->coa)?->desc;

        $fieldsToCheck = [
            'sapcodes' => [
                'current' => $sapCode->sapcodes,
                'new' => $request->sapcodes,
                'action' => 'Code for "' . $request->sap_desc . '" from SAP Codes Updated.'
            ],
            'sap_desc' => [
                'current' => $sapCode->desc,
                'new' => $request->sap_desc,
                'action' => 'Description of "' . $request->sap_desc . '" from SAP Codes Updated.'
            ],
            'coa' => [
                'current' => $currentCoaDesc,
                'new' => $newCoaDesc,
                'action' => 'Chart of Account of "' . $request->sap_desc . '" from SAP Codes Updated.'
            ],
            'status' => [
                'current' => $sapCode->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status of "' . $request->sap_desc . '" from SAP Codes Updated.'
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

        $updated = $sapCode->update([
            'sapcodes' => $request->sapcodes,
            'desc' => $request->sap_desc,
            'coaid' => $request->coa,
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => $updated ? true : false,
            'message' => $updated
                ? 'SAP code updated successfully.'
                : 'Failed to update SAP code. Please try again.'
        ]);
    }

    public function destroy(SAPCodes $sapCode) {
        $deleted = $sapCode->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete SAP code. Please try again.'
            ]);
        }

        HandleGlobal::insertTransLog(
            'Payroll Access',
            'The SAP Code with Description of "' . $sapCode->desc . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'SAP code deleted successfully.'
        ]);
    }

    public function uploadSapCodes(Request $request) {
        $existingCodes = SAPCodes::pluck('sapcodes')->toArray();
        $existingDescriptions = SAPCodes::pluck('desc')->toArray();

        $import = new GenericImport(function ($rows, $importInstance) use ($existingCodes, $existingDescriptions) {
            $incoming = [];

            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;
                $code = data_get($row, 'sap_codes');
                $desc = data_get($row, 'description');

                if (empty($code) && empty($desc)) continue;

                foreach ($incoming as $existingRow) {
                    if ($existingRow['sap_codes'] === $code || $existingRow['desc'] === $desc) {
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

                $incoming[] = ['sap_codes' => $code, 'desc' => $desc];

                $importInstance->addValidRow([
                    'sapcodes' => $code,
                    'desc' => $desc,
                    'coaid' => data_get($row, 'chart_of_account'),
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

        SAPCodes::insert($import->getValidRows());

        foreach ($import->getValidRows() as $sapCode) {
            HandleGlobal::insertTransLog(
                'Payroll Access',
                'The SAP Code with Description of "' . $sapCode['desc'] . '" was imported using file uploader.',
                '',
                'SAP Code: "' . $sapCode['sapcodes'] . '"',
                $this->createdBy,
                $this->ipAddress
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'SAP code successfully imported.']
        );
    }
}
