<?php

namespace App\Http\Controllers\tk;

use App\Domain\Services\Timesheet\TimesheetService;
use App\Models\PayPeriod;
use App\Models\Timesheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;

class TimesheetController extends Controller
{
    public function index(Request $request)
    {
        $req = $request->all();
        $cutoff_period = PayPeriod::current_payperiod($req);

        if (!$cutoff_period) {
            return response()->json(['message' => 'No cutoff period found'], 404);
        }

        $period = [
            'id' => $cutoff_period->id,
            'tk_process_status' => $cutoff_period->tk_process_status,
            'period_start' => $cutoff_period->period_start,
            'period_end' => $cutoff_period->period_end,
        ];
        
        $employees = DB::table('vw_accounts_details')->select(
            'id', 'empid', 'fullname', 'fname', 'lname', 'mname', 'profile', 'pos_id'
        )->where('status', 1)->get();
        
        
        if(!empty($employees)) {
            $positions = GlobalController::getFilterPosition();
            $employees = $employees->map(function ($employee) use ($positions) {
                if (isset($employee->pos_id)) {
                    $values = array_column($positions, 'id');
                    $index = array_search($employee->pos_id, $values);
                    $employee->position = $positions[$index]['text'];
                }
                return $employee;
            });
        }
        
        $timesheets = TimesheetService::timesheet_details($period, $employees);

        if (empty($timesheets)) {
            return response()->json(['message' => 'No timesheet data found'], 404);
        }

        // Calculate overall totals
        $fields = ['reghrs', 'acthrs', 'excess', 'late', 'ut', 'np', 'absent'];
        $totals = array_fill_keys($fields, 0);

        foreach ($timesheets as $timesheet) {
            foreach ($fields as $field) {
                $value = $timesheet[$field] ?? 0;
                if (is_array($value)) {
                    $value = $value['hrs'] ?? 0;
                }
                
                if ($totals['absent'] !== '-') {
                    $value = floatval($value);
                }
                
                $totals[$field] += floatval($value);
                $totals[$field] = $field !== 'absent' ? number_format($totals[$field], 2) : $totals[$field]; // Ensure totals are not negative
            }
        }
        
        $overallTotal = [
            'reghrs' => $totals['reghrs'],
            'acthrs' => $totals['acthrs'],
            'excess' => $totals['excess'],
            'late'   => $totals['late'],
            'ut'     => $totals['ut'],
            'np'     => $totals['np'],
            'absent' => $totals['absent'],
        ];

        return response()->json([
            'period' => $period,
            'employees' => $employees ?? [],
            'timesheets' => $timesheets ?? [],
            'overallTotal' => $overallTotal ?? [],
        ], 200);
    }
}
