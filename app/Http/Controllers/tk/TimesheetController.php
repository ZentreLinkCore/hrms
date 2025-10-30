<?php

namespace App\Http\Controllers\tk;

use App\Models\PayPeriod;
use App\Models\Timesheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Domain\Handlers\HandleGlobal;
use App\Domain\Handlers\Timesheet\HandleTimesheet;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Models\AccountDetailVW;

class TimesheetController extends Controller
{
    public function index(Request $request)
    {
        $req = $request->all();        
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($req);
        $filter['positions'] = HandleGlobal::getFilterPosition();
                
        if (isset($req['empid']) && $req['empid']) {
            $timesheets = HandleTimesheet::timesheet_details($cutoff_period, $req['empid']);
        }
       
        return response()->json([
            'period' => $cutoff_period,
            'timesheets' => $timesheets ?? [],
        ], 200);
    }
}
