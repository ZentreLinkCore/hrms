<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Imports\BankListImport;
use App\Models\BankSetup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class BankSetupController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        $bank = $request->input(key: 'bank');
        $acronym = $request->input(key: 'acronym');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','acronym', 'bank','status'];
        
        $query = DB::table('banklist')
                ->select($selectedColumns)
                ->orderBy('id');
        
        if (isset($status)) {
            // gamit para filtering
            $query->where('status', '=', $status);
        }else{
            // default
            $query->where('status', '=', 1);
        }

        if (isset($bank)) {
            $query->where('bank', 'like', "%$bank%");
        }
        if (isset($acronym)) {
            $query->where('id', '=', $acronym);
        }
        
        $blist = $query->paginate($entries);

        $filter['flr_bnklist'] = GlobalController::getFilterBankList();

        foreach ($blist as $banklist) {
            $banklist->statname = $banklist->status == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $blist->total(),
            'banklist' => $blist,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    private function validateBankList(Request $request, $id = null){
        $rules = [
            'acronym' => 'required|string|unique:banklist,acronym' . ($id ? ",$id" : ''),
            'bank' => 'required|string|unique:banklist,bank' . ($id ? ",$id" : ''),
        ];

        return Validator::make($request->all(), $rules);
    }

    public function store(Request $request) {
        $validator = $this->validateBankList($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $newBankSetup = BankSetup::create([
            'acronym' => $request->input('acronym'),
            'bank' => $request->input('bank'),
            'status' => 1,
        ]);
        
        $bankListID = $newBankSetup->id;

        $newbanksetup = BankSetup::find($bankListID);

        GlobalController::insertTransLog('Payroll Access',
        'Added bank list.', '',
      'Acronym: ' . $request->input('acronym') . '| Bank: ' .  $request->input('bank'),
    $this->createdBy,
    $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Bank list added successfully.',
            'banklist' => $newbanksetup,
        ], 201);
    }

    public function update(Request $request) {
        $validator = $this->validateBankList($request, $request->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $currentData = DB::table('banklist')->where('id', $request->id)->first();

        $fieldsToCheck = [
            'acronym' => [
                'current' => $currentData->acronym,
                'new' => $request->acronym,
                'action' => 'Acronym for "' . $request->bank . '" Bank Updated.'
            ],
            'bank' => [
                'current' => $currentData->bank,
                'new' => $request->bank,
                'action' => 'Description of "' . $request->bank . '" Bank Updated.'
            ],
            'status' => [
                'current' => $currentData->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status of "' . $request->bank . '" Bank Updated.'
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

        $updated = DB::table('banklist')
            ->where('id', $request->id)
            ->update([
                'acronym' => $request->acronym,
                'bank' => $request->bank,
                'status' => $request->status,
                'updated_at' => now()
            ]);

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Bank list updated successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update bank list. Please try again.'
            ], 500);
        }
    }

    public function delete(Request $request) {
        $deleted = DB::table('banklist')->where('id', $request->id)->delete();

        GlobalController::insertTransLog('Payroll Access',
            'The Bank "' . $request->bank . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Bank list deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Bank list not found or could not be deleted.',
        ], 404);
    }

    public function uploadBankList(Request $request) {
        $file = $request->file('file');
        $import = new BankListImport();
    
        try {
            Excel::import($import, $file);

            if ($import->hasDuplicates()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Some acronyms already exist. No data was inserted.',
                    'duplicates' => $import->getDuplicateEntries(),
                ]);
            }

            $validRows = $import->getValidRows();

            if (!empty($validRows)) {
                BankSetup::insert($validRows);

                foreach ($validRows as $row) {
                    GlobalController::insertTransLog(
                        'Payroll Access',
                        'The Bank "' . $row['bank'] . '" was added with acronym "' . $row['acronym'] . '" using file uploader.',
                        '', '', $this->createdBy, $this->ipAddress
                    );
                }
            }
    
            return response()->json([
                'success' => true,
                'message' => 'Bank list uploaded successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading file. ' . 'Please based from the given template.',
            ]);
        }
    }
}
