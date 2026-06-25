<?php

namespace App\Http\Controllers\hr;

use App\Models\Unit;
use App\Models\Account;
use App\Models\Position;
use App\Models\ApproverSub;
use App\Models\ApproverList;
use Illuminate\Http\Request;
use App\Models\ApproverMatrix;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Domain\Handlers\HandleGlobal;

class ApproverMatrixController extends Controller
{
    public function index(Request $request) {
        $unit = null;
        if ($request->filled('unit')) {
            $unit = Unit::where('name', $request->unit)->first(['id']);
        }

        if (!$unit) {
            return response()->json([
            'message' => 'Unit not found.'
            ], 404);
        }
        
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
            ->where('approver_matrix.unitid', $unit->id)
            ->orderBy('approver_matrix.id', 'desc')
            ->with('approverList.account', 'approverList.approverSub.account')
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
                        'text' => $positions[$id]
                    ] : null;
                }, $posid))
                : [];

            unset($logs->posid);

            return $logs;
        });
        
        return response()->json([
            'idunit' => $unit ? $unit->id : null,
            'data' => $appmatrix->items(),
            'total' => $appmatrix->total(),
            'per_page' => $appmatrix->perPage(),
            'current_page' => $appmatrix->currentPage(),
            'last_page' => $appmatrix->lastPage(),
            'from' => $appmatrix->firstItem(),
            'to' => $appmatrix->lastItem(),
        ]);
    }
    
    public function showFilter() {
        $filter['units'] = HandleGlobal::getFilterUnits();
        $filter['employees'] = HandleGlobal::getFilterEmployees();
        $filter['positions'] = HandleGlobal::getFilterPosition();
        $filter['joblvl'] = HandleGlobal::getFilterJoblvl();
        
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
        
       if ($request->filled('delete_setup')) {
            ApproverMatrix::find($request->delete_setup)?->delete();
            return response()->json(['message' => 'Approver Setup Deleted Successfully.'], 200);
        }
        
        $request->validate([
            'approverList' => 'required|array',
            'approverList.*.account.id' => 'required|integer|exists:accounts,id',
        ], [
            'approverList.required' => 'The approver list is required.',
            'approverList.*.id.required' => 'Each approver must have a valid ID.',
            'approverList.*.account.id.required' => 'Each approver must have a valid account ID.',
            'approverList.*.account.id.exists' => 'The selected account ID does not exist.',
        ]);

        try {
            DB::transaction(function () use ($request) {
                if(!empty($request['approvalSetup'])){
                    $matrix = ApproverMatrix::updateOrCreate(
                        [
                            'id' => ($request['approvalSetup']['id'] ?? 0) > 0 ? $request['approvalSetup']['id'] : null
                        ],
                        [
                            'unitid' => $request['approvalSetup']['unitid'],
                            'lvlid' => $request['approvalSetup']['lvlid'],
                            'posid' => json_encode($request['approvalSetup']['position_ids']),
                            'status' => $request['approvalSetup']['stat'],
                        ]
                    );
                }
                
                if (isset($request['delete_setup']) && $request['delete_setup']) {
                    ApproverMatrix::where('id', $request['delete_setup'])->delete();   
                }
                
                if (!empty($request['deleteIds']) && is_array($request['deleteIds'])) {
                    ApproverList::whereIn('id', array_filter($request['deleteIds']))->delete();
                }

                foreach ($request['approverList'] as $app) {
                    $matrixId = isset($app['approver_matrix_id']) && $app['approver_matrix_id'] !== 0 ? $app['approver_matrix_id'] : $matrix->id;
                    
                    // Check for duplicate idacct and sort
                    $duplicate = ApproverList::where('approver_matrix_id', $matrixId)
                        ->where('idacct', $app['account']['id'])
                        ->where('sort', $app['sort'])
                        ->where('id', '!=', $app['id'] ?? 0)
                        ->exists();

                    if ($duplicate) {
                        throw new \Exception('Duplicate idacct and sort combination detected.');
                    }

                    $list = ApproverList::updateOrCreate(
                        [
                            'id' => ($app['id'] ?? 0) > 0 ? $app['id'] : null
                        ],
                        [
                            'idacct' => $app['account']['id'],
                            'approver_matrix_id' => $matrixId,
                            'sort' => $app['sort'],
                        ]
                    );
    
                    if (!empty($app['approver_sub']) && is_array($app['approver_sub'])) {                        
                        foreach ($app['approver_sub'] as $sub) {
                            ApproverSub::updateOrCreate(
                                [
                                    'id' => ($sub['id'] ?? 0) > 0 ? $sub['id'] : null,
                                    'approver_list_id' => $list->id,
                                ],
                                [
                                    'idacct' => $sub['account']['id'],
                                    'sdate' => $sub['sdate'],
                                    'edate' => $sub['edate'],
                                ]
                            );
                        }
                    }
                    
                    if(isset($app['approver_sub_id']) && $app['approver_sub_id']) {
                        ApproverSub::where('id', $app['approver_sub_id'])->delete();
                    }
                    
                }
            });
    
            return response()->json([
                'message' => 'Approver Matrix saved successfully.'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Failed to save Approver Matrix', ['error' => $e->getMessage()]);
    
            return response()->json([
                'message' => 'An error occurred while saving the Approver Matrix.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
