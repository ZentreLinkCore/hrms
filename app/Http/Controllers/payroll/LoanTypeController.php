<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class LoanTypeController extends Controller
{
    protected $createdBy;
    protected $ipAddress;

    public function index(Request $request) {
        // $desc = $request->input(key: 'desc');
        // $ttype_code = $request->input(key: 'ttype_code');
        // $status = $request->input(key: 'status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['id','code', 'desc', 'type', 'loan_mode', 'priority', 'idtrans', 'status'];
        
        $query = DB::table('loantype')
                ->select($selectedColumns)
                ->orderBy('id');
        
        // if (isset($status)) {
        //     // gamit para filtering
        //     $query->where('tt.status', '=', $status);
        // }else{
        //     // default
        //     $query->where('tt.status', '=', 1);
        // }

        // if (isset($desc)) {
        //     $query->where('tt.desc', 'like', "%$desc%");
        // }
        // if (isset($ttype_code)) {
        //     $query->where('tt.id', '=', $ttype_code);
        // }
        
        $ltypes = $query->paginate($entries);

        $filter['trans_type'] = GlobalController::getFilterTransTypesCode();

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
}
