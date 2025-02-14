<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransactionClassController extends Controller
{
    public function index(Request $request) {
        $desc = $request->input(key: 'desc');
        $tclass_code = $request->input(key: 'tclass_code');
        $istax = $request->input(key: 'istax');
        $transtype = $request->input(key: 'transtype');
        $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','code', 'desc', 'istax', 'transtype', 'status'];
        
        $query = DB::table('transactionclass')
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
        if (isset($tclass_code)) {
            $query->where('id', '=', $tclass_code);
        }
        if (isset($istax)) {
            $query->where('istax', '=', $istax);
        }
        if (isset($transtype)) {
            $query->where('transtype', '=', $transtype);
        }
        
        $tclass = $query->paginate($entries);

        $filter['tclass_code'] = GlobalController::getFilterTransClassCode();

        foreach ($tclass as $transclass) {
            $transclass->taxstatname = $transclass->istax == 1 ? 'Taxable' : 'Non-taxable';
            $transclass->transtypename = $transclass->transtype == 1 ? 'Earnings' : 'Deductions';
            $transclass->statname = $transclass->status == 1 ? 'Active' : 'Disable';
        }

        return response()->json([
            'list' => $tclass->total(),
            'transclass' => $tclass,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }
}
