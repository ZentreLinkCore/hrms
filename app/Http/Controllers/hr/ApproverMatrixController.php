<?php

namespace App\Http\Controllers\hr;

use App\Models\Position;
use App\Models\ApproverList;
use Illuminate\Http\Request;
use App\Models\ApproverMatrix;
use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;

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
}
