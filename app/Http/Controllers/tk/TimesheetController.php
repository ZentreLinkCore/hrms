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
        
        $employees = AccountDetailVW::select(
            'id', 'empid', 'fullname', 'fname', 'lname', 'mname', 'profile', 'pos_id'
        )->where('status', 1)->get();
        
        if(!empty($employees)) {
            $positions = HandleGlobal::getFilterPosition();
            $employees = $employees->map(function ($employee) use ($positions) {
                if (isset($employee->pos_id)) {
                    $values = array_column($positions, 'id');
                    $index = array_search($employee->pos_id, $values);
                    $employee->position = $positions[$index]['text'];
                }
                return $employee;
            });
            
            if(!isset($req['empid']) || !$req['empid']) {
                $req['empid'] = [$employees[0]->empid];
            }
        }
        
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($req);
        $filter['positions'] = HandleGlobal::getFilterPosition();
                
        if (isset($req['empid']) && $req['empid']) {
            $timesheets = HandleTimesheet::timesheet_details($cutoff_period, $req['empid']);
            if (isset($timesheets['employee']['pos_id'])) {
                $values = array_column($filter['positions'], 'id');
                $index = array_search($timesheets['employee']['pos_id'], $values);
                $timesheets['employee']['position'] = $filter['positions'][$index]['text'];
            }
        }
       
        return response()->json([
            'period' => $cutoff_period,
            'employees' => $employees ?? [],
            'timesheets' => $timesheets ?? [],
        ], 200);
    }

    public function getPeriod(Request $request)
    {
        $req = $request->all();
        $cutoff_period = HandlePayPeriodQuery::current_payperiod($req);

        $period = [
            'id' => $cutoff_period->id,
            'tk_process_status' => $cutoff_period->tk_process_status,
            'period_start' => $cutoff_period->period_start,
            'period_end' => $cutoff_period->period_end,
            'check_period_flag' => true,
        ];

        // Override from/to if period array is provided
        if (!empty($req['period']) && is_array($req['period']) && count($req['period']) == 2) {
           $period['period_start'] = date('Y-m-d', strtotime($req['period'][0] . ' +1 day'));
           $period['period_end'] = date('Y-m-d', strtotime($req['period'][1] . ' +1 day'));

           $checkPeriod = PayPeriod::where('period_start', $period['period_start'])->where('period_end', $period['period_end'])->first();
           $period['check_period_flag'] = false;

           if ($checkPeriod) {
                $period['id'] = $checkPeriod->id;
                $period['tk_process_status'] = $checkPeriod->tk_process_status;
                $period['check_period_flag'] = true;
            }
        }

        return response()->json([
            'period' => $period,
        ], 200);
    }
}
