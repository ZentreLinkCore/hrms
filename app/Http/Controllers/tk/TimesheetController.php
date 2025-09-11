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
}
