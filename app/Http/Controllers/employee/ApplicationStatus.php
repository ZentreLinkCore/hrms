<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;

class ApplicationStatus extends Controller
{
    public function index(Request $request)
    {
        $req = $request->all();    
        
        $cutoff_period = HandlePayPeriodQuery::handlePeriod();
        
       
        
        $cs = AppChangeShift::select('id', 'docnumber', 'status', 'date', 'status');
        
        $aa = AppAdjustment::select('id', 'docnumber', 'status', 'date', 'status');
        
        $results = $cs->union($aa)->where('status', 1)->get();
    
        return response()->json([
            'message' => 'Application Status Endpoint',
            'data' => $results,
        ], 200);
    }
}
