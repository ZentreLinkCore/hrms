<?php

namespace App\Http\Controllers\payroll;

use App\Models\BankSetup;
use Illuminate\Http\Request;
use App\Imports\GenericImport;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Handlers\HandleGlobal;
use App\Queries\Payroll\GetBankListQuery;
use Illuminate\Support\Facades\Validator;
use Exception;

class BankSetupController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        try {
            $data = GetBankListQuery::execute($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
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
                'message' => $validator->errors()->first()
            ]);
        }

        $newBankSetup = BankSetup::create([
            'acronym' => $request->input('acronym'),
            'bank' => $request->input('bank'),
            'status' => $request->input('status', 1),
        ]);
        
        $newBankSetup->statname = $newBankSetup->status == 1 ? 'Active' : 'Disable';

        HandleGlobal::insertTransLog(
            'Payroll Access',
            'Added bank list.',
            '',
            'Acronym: ' . $request->input('acronym') . '| Bank: ' . $request->input('bank'),
            $this->createdBy,
            $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Bank list added successfully.',
            'banklist' => $newBankSetup,
        ], 201);
    }

    public function update(Request $request, BankSetup $bankList) {
        $validator = $this->validateBankList($request, $bankList->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        $fieldsToCheck = [
            'acronym' => [
                'current' => $bankList->acronym,
                'new' => $request->acronym,
                'action' => 'Acronym for "' . $request->bank . '" Bank Updated.'
            ],
            'bank' => [
                'current' => $bankList->bank,
                'new' => $request->bank,
                'action' => 'Description of "' . $request->bank . '" Bank Updated.'
            ],
            'status' => [
                'current' => $bankList->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status of "' . $request->bank . '" Bank Updated.'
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

        $updated = $bankList->update([
            'acronym' => $request->acronym,
            'bank' => $request->bank,
            'status' => $request->status ?? $bankList->status,
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => $updated ? true : false,
            'message' => $updated
                ? 'Bank updated successfully.'
                : 'Failed to update bank. Please try again.'
        ]);
    }

    public function destroy(BankSetup $bankList) {
        $deleted = $bankList->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete Bank. Please try again.'
            ]);
        }

        HandleGlobal::insertTransLog(
            'Payroll Access',
            'The Bank "' . $bankList->bank . '" Deleted.',
            '',
            '',
            $this->createdBy,
            $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Bank deleted successfully.'
        ]);
    }

    public function uploadBankList(Request $request) {
        $existingAcronyms = BankSetup::pluck('acronym')->toArray();
        $existingBank = BankSetup::pluck('bank')->toArray();

        $import = new GenericImport(function ($rows, $importInstance) use ($existingAcronyms, $existingBank) {
            $incoming = [];

            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;
                $acronym = data_get($row, 'acronym');
                $bank = data_get($row, 'bank');

                if (empty($acronym) && empty($bank)) continue;

                foreach ($incoming as $existingRow) {
                    if ($existingRow['acronym'] === $acronym || $existingRow['bank'] === $bank) {
                        $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate in uploaded file");
                        continue 2;
                    }
                }

                if (in_array($acronym, $existingAcronyms)) {
                    $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate acronym found");
                    continue;
                }
                if (in_array($bank, $existingBank)) {
                    $importInstance->addDuplicate($rowNumber, $row->toArray(), "Duplicate bank found");
                    continue;
                }

                $incoming[] = ['acronym' => $acronym, 'bank' => $bank];

                $importInstance->addValidRow([
                    'acronym' => $acronym,
                    'bank' => $bank,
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

        BankSetup::insert($import->getValidRows());

        foreach ($import->getValidRows() as $banks) {
            HandleGlobal::insertTransLog(
                'Payroll Access',
                'The Bank with Description of "' . $banks['bank'] . '" was imported using file uploader.',
                '',
                'Acronym: "' . $banks['acronym'] . '"',
                $this->createdBy,
                $this->ipAddress
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Bank successfully imported.'
        ]);
    }
}
