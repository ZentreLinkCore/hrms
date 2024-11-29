<?php

namespace App\Http\Controllers\employee;

use App\Models\AccountJob;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\Auth;
use DateTime;
use DateInterval;

class TKApplicationController extends Controller
{
    public function index()
    {
        $shift_sched = AccountJob::where('idacct', Auth::id())
            ->select('shift.*')
            ->leftJoin('shift', 'accountjob.wshift', '=', 'shift.id')
            ->first();
        
        if (isset($shift_sched) && is_object($shift_sched)) {
            $sched = array(
                'mon' => isset($shift_sched->shiftmon) && $shift_sched->shiftmon == 1 ? 'Monday' : 'Restday',
                'tue' => isset($shift_sched->shifttue) && $shift_sched->shifttue == 1 ? 'Tuesday' : 'Restday',
                'wed' => isset($shift_sched->shiftwed) && $shift_sched->shiftwed == 1 ? 'Wednesday' : 'Restday',
                'thu' => isset($shift_sched->shiftthu) && $shift_sched->shiftthu == 1 ? 'Thursday' : 'Restday',
                'fri' => isset($shift_sched->shiftfri) && $shift_sched->shiftfri == 1 ? 'Friday' : 'Restday',
                'sat' => isset($shift_sched->shiftsat) && $shift_sched->shiftsat == 1 ? 'Saturday' : 'Restday',
                'sun' => isset($shift_sched->shiftsun) && $shift_sched->shiftsun == 1 ? 'Sunday' : 'Restday',
            );
        }
        
        $payperiod = PayPeriod::max('')->where('year_end', '2024')->first();
        
        // Start date
        $startDate = new DateTime('2024-01-01');
        // End date (current date)
        $endDate = new DateTime();

        // Initialize an array to hold the dates
        $dateArray = [];

        // Loop through each day from start to end
        while ($startDate <= $endDate) {
            // Add the current date to the array
            $dateArray[] = $startDate->format('Y-m-d');
            // Increment the day
            $startDate->add(new DateInterval('P1D'));
        }
        
        
        return response()->json($dateArray);
    }
}
