<?php

namespace App\Http\Controllers\payroll;

use Illuminate\Http\Request;
use App\Imports\GenericImport;
use App\Models\ChartofAccount;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Handlers\HandleGlobal;
use Illuminate\Support\Facades\Validator;

class ChartofAccountController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        $desc = $request->input('desc');
        $type = $request->input('type');
        $status = $request->input('status');
        $search = $request->input('search');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','code', 'desc', 'type', 'status'];
        
        $query = DB::table('chartofaccounts')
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
            $query->where('id', '=', $desc);
        }

        if (isset($search) && $search !== '' && $search !== null) {
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%$search%")
                  ->orWhere('desc', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%");
            });
        } elseif (isset($type) && $type !== '' && $type !== null) {
            $query->where('type', 'like', "%$type%");
        }
        
        $coa = $query->paginate($entries);

        $filter['coa_desc'] = HandleGlobal::getFilterChartofAccount();
        $filter['account_type'] = config('const.account_type');

        foreach ($coa as $chartoa) {
            $chartoa->statname = $chartoa->status == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $coa->total(),
            'coa' => $coa,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    private function validateChartOfAccount(Request $request, $id = null){
        $rules = [
            'code' => 'required|string|unique:chartofaccounts,code' . ($id ? ",$id" : ''),
            'coa_desc' => 'required|string|unique:chartofaccounts,desc' . ($id ? ",$id" : ''),
        ];

        return Validator::make($request->all(), $rules);
    }

    public function store(Request $request) {
        $validator = $this->validateChartOfAccount($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $newChartofAccount = ChartofAccount::create([
            'code' => $request->input('code'),
            'desc' => $request->input('coa_desc'),
            'type' => $request->input('type'),
            'status' => 1,
        ]);

        $coaID = $newChartofAccount->id;

        $newcoa = ChartofAccount::find($coaID);

        HandleGlobal::insertTransLog('Payroll Access',
        'Added new chart of account.', '',
      'Name: ' . $request->input('coa_desc') . ', Code: ' .  $request->input('code') . ', Type: ' . $request->input('type'),
        $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Chart of account added successfully.',
            'coa' => $newcoa,
        ]);
    }

    public function update(Request $request, ChartofAccount $chartOfAccount) {
        $validator = $this->validateChartOfAccount($request, $chartOfAccount->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }

        $fieldsToCheck = [
            'code' => [
                'current' => $chartOfAccount->code,
                'new' => $request->code,
                'action' => 'Code for "' . $request->coa_desc . '" from Chart of Account Updated.'
            ],
            'coa_desc' => [
                'current' => $chartOfAccount->desc,
                'new' => $request->coa_desc,
                'action' => 'Description of "' . $request->coa_desc . '" from Chart of Account Updated.'
            ],
            'type' => [
                'current' => $chartOfAccount->type,
                'new' => $request->type,
                'action' => 'Type of "' . $request->coa_desc . '" from Chart of Account Updated.'
            ],
            'status' => [
                'current' => $chartOfAccount->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status of "' . $request->coa_desc . '" from Chart of Account Updated.'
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

        $updated = $chartOfAccount->update([
            'code' => $request->code,
            'desc' => $request->coa_desc,
            'type' => $request->type,
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => $updated ? true : false,
            'message' => $updated
                ? 'Chart of account updated successfully.'
                : 'Failed to update chart of account. Please try again.'
        ]);
    }

    public function destroy(ChartofAccount $chartOfAccount) {
        $deleted = $chartOfAccount->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete chart of account. Please try again.'
            ]);
        }

        HandleGlobal::insertTransLog(
            'Payroll Access',
            'The Chart of Account with Description of "' . $chartOfAccount->desc . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Chart of account deleted successfully.'
        ]);
    }

    public function uploadChartOfAccount(Request $request) {
        $existingCodes = ChartofAccount::pluck('code')->toArray();
        $existingDescriptions = ChartofAccount::pluck('desc')->toArray();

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

        ChartofAccount::insert($import->getValidRows());

        foreach ($import->getValidRows() as $coa) {
            HandleGlobal::insertTransLog(
                'Payroll Access',
                'The Chart of Account with Description of "' . $coa['desc'] . '" was imported using file uploader.',
                '',
                'Code: "' . $coa['code'] . '" | Type: "' . $coa['type'] . '"',
                $this->createdBy,
                $this->ipAddress
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Chart of account successfully imported.']
        );
    }
}
