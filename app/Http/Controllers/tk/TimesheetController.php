<?php

namespace App\Http\Controllers\tk;

use App\Models\PayPeriod;
use App\Models\Timesheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Domain\Services\GlobalService;
use App\Domain\Services\Timesheet\TimesheetService;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Models\AccountDetailVW;

class TimesheetController extends Controller
{
    public function index(Request $request)
    {
        $req = $request->all();
        $cutoff_period = HandlePayPeriodQuery::current_payperiod($req);

        if (!$cutoff_period) {
            return response()->json(['message' => 'No cutoff period found'], 404);
        }

        $period = [
            'id' => $cutoff_period->id,
            'tk_process_status' => $cutoff_period->tk_process_status,
            'period_start' => $cutoff_period->period_start,
            'period_end' => $cutoff_period->period_end,
            'check_period_flag' => true
        ];
        
        $employees = AccountDetailVW::select(
            'id', 'empid', 'fullname', 'fname', 'lname', 'mname', 'profile', 'pos_id'
        )->where('status', 1)->get();
        
        
        if(!empty($employees)) {
            $positions = GlobalService::getFilterPosition();
            $employees = $employees->map(function ($employee) use ($positions) {
                if (isset($employee->pos_id)) {
                    $values = array_column($positions, 'id');
                    $index = array_search($employee->pos_id, $values);
                    $employee->position = $positions[$index]['text'];
                }
                return $employee;
            });
        }

        if (isset($req['empid']) && $req['empid']) {
            if(!empty($req['from']) && !empty($req['to']) && (empty($req['prev']) && empty($req['next']))) {
                $checkPeriod = PayPeriod::where('period_start', $req['from'])
                    ->where('period_end', $req['to'])
                    ->first();

                $period['check_period_flag'] = false;
                if ($checkPeriod) {
                    $period['id'] = $checkPeriod->id;
                    $period['tk_process_status'] = $checkPeriod->tk_process_status;
                    $period['check_period_flag'] = true;
                }

                $period['period_start'] = $req['from'];
                $period['period_end'] = $req['to'];
            }

            $timesheets = TimesheetService::timesheet_details($period, $req['empid']);
        }
       
        return response()->json([
            'period' => $period,
            'employees' => $employees ?? [],
            'timesheets' => $timesheets ?? [],
        ], 200);
    }
}
