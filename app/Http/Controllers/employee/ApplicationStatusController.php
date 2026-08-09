<?php

namespace App\Http\Controllers\employee;

use Carbon\Carbon;
use App\Models\AppLeave;
use App\Models\AppOvertime;
use Illuminate\Http\Request;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\AppOfficialBusinessTrip;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Handlers\ApplicationStatus\HandleApplicationStatus;

class ApplicationStatusController extends Controller
{
    public function index(Request $request)
    {
        $req = $request->all();
        $app_status = HandleApplicationStatus::getApplicationStatus(Auth::id(), $req);
    
        return response()->json([
            'message' => 'Application Status Endpoint',
            'data' => $app_status,
            'payperiods' => HandlePayPeriodQuery::timesheet_periods(),
        ], 200);
    }
}
