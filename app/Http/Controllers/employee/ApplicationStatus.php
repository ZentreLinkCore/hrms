<?php

namespace App\Http\Controllers\employee;

use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Http\Controllers\Controller;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Models\AppLeave;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppOvertime;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationStatus extends Controller
{
    public function index(Request $request)
    {
        $req = $request->all();    
        
        $cutoff_period = HandlePayPeriodQuery::handlePeriod();

        $start = Carbon::parse($cutoff_period['period_start']);
        $end   = Carbon::parse($cutoff_period['period_end']);
        
        $cs = AppChangeShift::select('id', 'docnumber', 'date', 'status', DB::raw("'cs' as type"), DB::raw("'Change Shift' as str_type"), 'created_at');
        $aa = AppAdjustment::select('id', 'docnumber', 'date', 'status', DB::raw("'aa' as type"), DB::raw("'Attendance Adjustment' as str_type"), 'created_at');
        $ot = AppOvertime::select('id', 'docnumber', 'date', 'status', DB::raw("'ot' as type"), DB::raw("'Overtime' as str_type"), 'created_at');
        $obt = AppOfficialBusinessTrip::select('id', 'docnumber', 'date', 'status', DB::raw("'obt' as type"), DB::raw("'Official Business Trip' as str_type"), 'created_at');
        $leave = AppLeave::select('id', 'docnumber', 'date', 'status', DB::raw("'leave' as type"), DB::raw("'Leave' as str_type"), 'created_at');
        
        $query = DB::query()->fromSub(
            $cs
                ->unionAll($aa)
                ->unionAll($ot)
                ->unionAll($obt)
                ->unionAll($leave),
            'applicaton_status'
        );

        if(isset($req['type']) && $req['type']){
            $query->where('type', $req['type']);
        }

        if(isset($req['date_from']) && $req['date_from'] && isset($req['date_to']) && $req['date_to']){
            $date_from = Carbon::parse($req['date_from'])->format('Y-m-d');
            $date_to = Carbon::parse($req['date_to'])->format('Y-m-d');
            $query->whereBetween('date', [$date_from, $date_to]);
        }else{
            $query->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')]);
        }


        if (isset($req['search']) && $req['search']) {
            $search = strtolower(trim($req['search']));
            $query->where(function ($q) use ($search) {
                $q->where('docnumber', 'like', "%{$search}%")
                ->orWhere('str_type', 'like', "%{$search}%")
                ->orWhere(DB::raw("DATE_FORMAT(date, '%M %e, %Y')"), 'like', "%{$search}%")
                ->orWhere(DB::raw("DATE_FORMAT(created_at, '%M %e, %Y')"), 'like', "%{$search}%")
                ->orWhere(DB::raw("IF(status = 1, 'Approved', IF(status = 0, 'Pending', IF(status = 2, 'Disapproved', 'Canceled')))"), 'like', "%{$search}%");
            });
        }

        if (isset($req['status']) && $req['status']) {
            $query->where('status', $req['status']);
        }

        $results = $query
            ->orderBy('created_at', 'desc')
            ->paginate(5);
    
        return response()->json([
            'message' => 'Application Status Endpoint',
            'data' => $results,
        ], 200);
    }
}
