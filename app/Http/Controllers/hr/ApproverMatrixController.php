<?php

namespace App\Http\Controllers\hr;

use App\Models\Position;
use App\Models\ApproverList;
use Illuminate\Http\Request;
use App\Models\ApproverMatrix;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\Account;
use App\Models\ApproverSub;
use Illuminate\Database\Console\DumpCommand;

class ApproverMatrixController extends Controller
{
    public function index() {
        $appmatrix = ApproverMatrix::select(
                'approver_matrix.id', 
                'approver_matrix.unitid', 
                'units.name as unitname', 
                'approver_matrix.lvlid', 
                'joblvl.type as lvlname',
                'approver_matrix.posid', 
                'approver_matrix.status'
            )
            ->leftJoin('units', 'approver_matrix.unitid', '=', 'units.id')
            ->leftJoin('joblvl', 'approver_matrix.lvlid', '=', 'joblvl.id')
            ->orderBy('approver_matrix.id', 'desc')
            ->with('approverList.account')
            ->paginate(10);

        $allPosIds = collect();
        foreach ($appmatrix as $item) {
            $posid = json_decode($item->posid, true);
            if (is_array($posid)) {
                $allPosIds = $allPosIds->merge($posid);
            }
        }
        $allPosIds = $allPosIds->unique()->filter()->values();

        $positions = Position::whereIn('id', $allPosIds)->pluck('name', 'id');

        $appmatrix->getCollection()->transform(function ($logs) use ($positions) {
            $posid = json_decode($logs->posid, true);

            $logs->positions = is_array($posid)
                ? array_filter(array_map(function ($id) use ($positions) {
                    return isset($positions[$id]) ? [
                        'id' => $id,
                        'name' => $positions[$id]
                    ] : null;
                }, $posid))
                : [];

            unset($logs->posid);

            return $logs;
        });
        
        return response()->json($appmatrix);
    }
    
    public function showFilter() {
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['employees'] = GlobalController::getFilterEmpname();
        
        return response()->json($filter);
    }
    
    public function approverFormControl(Request $request) {
        $accounts = Account::select(
            'accounts.id', 
            DB::raw("CONCAT(accounts.fname, ' ', accounts.lname) as approver_name"), 
            'positions.name as position_name',
            'accounts.pic')
        ->leftJoin('accountjob', 'accounts.id', '=', 'accountjob.idacct')
        ->leftJoin('positions', 'accountjob.posid', '=', 'positions.id')
        ->where('accounts.id', $request['id'])
        ->first();
        
        return response()->json($accounts);
    }
    
    public function addSubApprover(Request $request) {
        $request->validate([
            'applist_id' => 'required|integer|exists:approver_list,id',
            'sub_approver' => 'required|integer|exists:accounts,id',
            'startDate' => 'required|date|before_or_equal:endDate',
            'endDate' => 'required|date|after_or_equal:startDate',
        ], [
            'applist_id.required' => 'The approver list ID is required.',
            'sub_approver.required' => 'The sub-approver ID is required.',
            'startDate.required' => 'The start date is required.',
            'endDate.required' => 'The end date is required.',
            'startDate.before_or_equal' => 'The start date must be before or equal to the end date.',
            'endDate.after_or_equal' => 'The end date must be after or equal to the start date.',
        ]);
        
        DB::transaction(function () use ($request) {            
            ApproverSub::create([
                'approver_list_id' => $request['applist_id'],
                'idacct' => $request['sub_approver'],
                'sdate' => $request['startDate'],
                'edate' => $request['endDate'],
            ]);
        });

        return response()->json([
            'message' => 'Sub-approver added successfully.'
        ], 200);
    }
    
    public function saveAppMatrix(Request $request) {        
        $validatedData = $request->validate([
            'approverList' => 'required|array',
            'approverList.*.id' => 'required|integer|exists:approver_list,id',
            'approverList.*.account.id' => 'required|integer|exists:accounts,id',
        ], [
            'approverList.required' => 'The approver list is required.',
            'approverList.*.id.required' => 'Each approver must have a valid ID.',
            'approverList.*.id.exists' => 'The selected approver ID does not exist.',
            'approverList.*.account.id.required' => 'Each approver must have a valid account ID.',
            'approverList.*.account.id.exists' => 'The selected account ID does not exist.',
        ]);

        foreach ($validatedData['approverList'] as $app) {
            DB::transaction(function () use ($app) {
                $applist = ApproverList::findOrFail($app['id']);
                $applist->update([
                    'idacct' => $app['account']['id']
                ]);
            });
        }
        
        if(isset($request['subApproverArr']) && is_array($request['subApproverArr']) && count($request['subApproverArr']) > 0){
            foreach ($request['subApproverArr'] as $sub) {
                DB::transaction(function () use ($sub) {
                    ApproverSub::create([
                        'approver_list_id' => $sub['applist'],
                        'idacct' => $sub['idacct'],
                        'sdate' => $sub['startDate'],
                        'edate' => $sub['endDate'],
                    ]);
                });
            }
            
        }

        return response()->json([
            'message' => 'Approver Matrix saved successfully.'
        ], 200);
    }
}
