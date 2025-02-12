<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartofAccountController extends Controller
{
    public function index(Request $request) {
        $desc = $request->input(key: 'desc');
        $type = $request->input(key: 'type');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','code', 'desc', 'type', 'status'];
        
        $query = DB::table('chartofaccounts')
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
            $query->where('id', '=', $desc);
        }
        if (isset($type)) {
            $query->where('type', 'like', "%$type%");
        }
        
        $coa = $query->paginate($entries);

        $filter['coa_desc'] = GlobalController::getFilterChartofAccount();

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
}
