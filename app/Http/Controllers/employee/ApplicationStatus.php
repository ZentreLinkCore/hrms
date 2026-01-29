<?php

namespace App\Http\Controllers\employee;

use App\Models\AppLeave;
use App\Models\AppOvertime;
use Illuminate\Http\Request;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\AppOfficialBusinessTrip;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;

class ApplicationStatus extends Controller
{
    public function index(Request $request)
    {
        $req = $request->all();    
        
        $cutoff_period = HandlePayPeriodQuery::handlePeriod();
        
        $cs = AppChangeShift::select('id', 'docnumber', 'status', 'date', 'status', DB::raw("'cs' as type"));
        $aa = AppAdjustment::select('id', 'docnumber', 'status', 'date', 'status', DB::raw("'aa' as type"));
        $ot = AppOvertime::select('id', 'docnumber', 'status', 'date', 'status', DB::raw("'ot' as type"));
        $obt = AppOfficialBusinessTrip::select('id', 'docnumber', 'status', 'date', 'status', DB::raw("'obt' as type"));
        $leave = AppLeave::select('id', 'docnumber', 'status', 'date', 'status', DB::raw("'leave' as type"));
        
        $results = $cs
            ->union($aa)
            ->union($ot)
            ->union($obt)
            ->union($leave)
            ->get();
    
        return response()->json([
            'message' => 'Application Status Endpoint',
            'data' => $results,
        ], 200);
    }
}
