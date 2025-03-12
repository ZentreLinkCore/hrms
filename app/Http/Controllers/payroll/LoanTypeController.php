<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\LoanTypes;
use App\Models\TransactionTypes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LoanTypeController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        $desc = $request->input(key: 'desc');
        $loan_code = $request->input(key: 'loan_code');
        $type = $request->input(key: 'type');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','code', 'desc', 'type', 'loan_mode', 'priority', 'idtrans', 'status'];
        
        $query = DB::table('loantype')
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
        if (isset($loan_code)) {
            $query->where('id', '=', $loan_code);
        }
        if (isset($type)) {
            $query->where('type', '=', $type);
        }
        
        $ltypes = $query->paginate($entries);

        $filter['trans_type'] = GlobalController::getFilterTransTypesCode();
        $filter['loan_code'] = GlobalController::getFilterLoanType();

        foreach ($ltypes as $loantype) {
            if($loantype->type == 1) {
                $loantype->typename = 'Government';
            }elseif($loantype->type == 2) {
                $loantype->typename = 'Company';
            }elseif($loantype->type == 3) {
                $loantype->typename = 'Third Party';
            }

            if (isset($loantype->idtrans)) {
                $values = array_column($filter['trans_type'], 'value');
                $index = array_search($loantype->idtrans, $values);
                $loantype->trans_type = $filter['trans_type'][$index]['name'];
            }

            $loantype->statname = $loantype->status == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $ltypes->total(),
            'loantype' => $ltypes,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    public function store(Request $request) {
        $validator = $this->validateLoanType($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $newLoanType = LoanTypes::create([
            'code' => $request->input('code'),
            'desc' => $request->input('ltypes_desc'),
            'type' => $request->input('type'),
            'loan_mode' => $request->input('mode'),
            'idtrans' => $request->input('trans_type'),
            'priority' => $request->input('priority'),
            'status' => 1,
        ]);
        
        $loanTypeID = $newLoanType->id;

        $newloantypes = LoanTypes::find($loanTypeID);

        $tTypesName = TransactionTypes::find($request->input('trans_type'))?->desc;
        $typeName = $request->input('type') == 1 ? 'Government' : ($request->input('type') == 2 ? 'Company' : 'Third Party');

        GlobalController::insertTransLog('Payroll Access',
        'Added loan type.', '',
      'Name: ' . $request->input('ltypes_desc') . '| Code: ' .  $request->input('code') .
                '| Type: ' . $typeName  . '| Loan Mode: ' . $request->input('mode') . 
                '| Transaction Type: ' . $tTypesName . '| Priority: ' .$request->input('priority'),
    $this->createdBy,
    $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Loan type added successfully.',
            'loantypes' => $newloantypes,
        ], 201);
    }

    public function update(Request $request) {
        $validator = $this->validateLoanType($request, $request->id);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $currentData = DB::table('loantype')->where('id', $request->id)->first();

        $fieldsToCheck = [
            'code' => [
                'current' => $currentData->code,
                'new' => $request->code,
                'action' => 'Code for "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'ltypes_desc' => [
                'current' => $currentData->desc,
                'new' => $request->ltypes_desc,
                'action' => 'Description of "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'type' => [
                'current' => $currentData->type == 1 ? 'Govermnet' : ($currentData->type == 2 ? 'Company' : 'Third Party'),
                'new' => $request->type == 1 ? 'Govermnet' : ($request->type == 2 ? 'Company' : 'Third Party'),
                'action' => 'Type of "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'mode' => [
                'current' => $currentData->loan_mode,
                'new' => $request->mode,
                'action' => 'Mode of "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'trans_type' => [
                'current' => TransactionTypes::find($currentData->idtrans)?->desc,
                'new' => TransactionTypes::find($request->trans_type)?->desc,
                'action' => 'Transaction Type of "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'priority' => [
                'current' => $currentData->priority,
                'new' => $request->priority,
                'action' => 'Priority of "' . $request->ltypes_desc . '" from Loan Type Updated.'
            ],
            'status' => [
                'current' => $currentData->status == 1 ? 'Active' : 'Disable',
                'new' => $request->status == 1 ? 'Active' : 'Disable',
                'action' => 'Status of "' . $request->ltypes_desc . '" from Loan Type Updated.'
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

        $updated = DB::table('loantype')
            ->where('id', $request->id)
            ->update([
                'code' => $request->code,
                'desc' => $request->ltypes_desc,
                'type' => $request->type,
                'loan_mode' => $request->mode,
                'idtrans' => $request->trans_type,
                'priority' => $request->priority,
                'status' => $request->status,
                'updated_at' => now()
            ]);

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Loan type updated successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update loan type. Please try again.'
            ], 500);
        }
    }

    private function validateLoanType(Request $request, $id = null){
        $rules = [
            'code' => 'required|string|unique:loantype,code' . ($id ? ",$id" : ''),
            'ltypes_desc' => 'required|string|unique:loantype,desc' . ($id ? ",$id" : ''),
        ];

        return Validator::make($request->all(), $rules);
    }


    public function delete(Request $request) {
        $deleted = DB::table('loantype')->where('id', $request->id)->delete();

        GlobalController::insertTransLog('Payroll Access',
            'The Loan Type "' . $request->ltype_desc . '" Deleted.',
            '', '', $this->createdBy, $this->ipAddress
        );

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Loan Type deleted successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Loan Type not found or could not be deleted.',
        ], 404);
    }
}
