<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\PayGroup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PayGroupController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function __construct(Request $request) {
        $this->createdBy = Auth::check() ? Auth::id() : null;
        $this->ipAddress = $request->ip();
    }

    public function index(Request $request) {
        // $bank = $request->input(key: 'bank');
        // $acronym = $request->input(key: 'acronym');
        // $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','code', 'group', 'period', 'flags'];
        
        $query = DB::table('paygroup')
                ->select($selectedColumns)
                ->orderBy('id');
        
        // if (isset($status)) {
        //     // gamit para filtering
        //     $query->where('status', '=', $status);
        // }else{
        //     // default
        //     $query->where('status', '=', 1);
        // }

        // if (isset($bank)) {
        //     $query->where('bank', 'like', "%$bank%");
        // }
        // if (isset($acronym)) {
        //     $query->where('id', '=', $acronym);
        // }
        
        $paygrp = $query->paginate($entries);

        // $filter['flr_bnklist'] = GlobalController::getFilterBankList();

        foreach ($paygrp as $paygroup) {
            $paygroup->statname = $paygroup->flags == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $paygrp->total(),
            'paygroup' => $paygrp,
            // 'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }

    private function validatePayGroup(Request $request, $id = null){
        $rules = [
            'code' => 'required|string|unique:paygroup,code' . ($id ? ",$id" : ''),
            'group' => 'required|string|unique:paygroup,group' . ($id ? ",$id" : ''),
        ];

        return Validator::make($request->all(), $rules);
    }

    public function store(Request $request) {
        $validator = $this->validatePayGroup($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $newPayGroup = PayGroup::create([
            'code' => $request->input('code'),
            'group' => $request->input('group'),
            'period' => $request->input('period'),
            'status' => 1,
        ]);
        
        $payGroupID = $newPayGroup->id;

        $newpaygroup = PayGroup::find($payGroupID);

        GlobalController::insertTransLog('Payroll Access',
        'Added pay group.', '',
      'Code: ' . $request->input('code') . '| Group: ' .  $request->input('group') . '| Period: ' . $request->input('period'),
    $this->createdBy, $this->ipAddress
        );

        return response()->json([
            'success' => true,
            'message' => 'Pay group added successfully.',
            'banklist' => $newpaygroup,
        ], 201);
    }
}
