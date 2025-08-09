<?php

namespace App\Http\Controllers\timekeeping;

use App\Models\AppLeave;
use App\Models\PayPeriod;
use App\Models\AppOvertime;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Models\AppOfficialBusinessTrip;
use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ApplicationController extends Controller
{

    public function index(Request $request)
    {
        $req = $request->all();
        $cutoff_period = PayPeriod::current_payperiod($req);
        
        $entries = $request->input('entries', 10);
        $page = $request->input('page', 1);

        if (!$cutoff_period) {
            return response()->json(['message' => 'No cutoff period found'], 404);
        }

        $period = [
            'id' => $cutoff_period->id,
            'period_start' => $cutoff_period->period_start,
            'period_end' => $cutoff_period->period_end,
        ];

        if (!empty($req['period'])) {
            if (isset($req['period'][0])) {
                $period['period_start'] = \Carbon\Carbon::parse($req['period'][0])->addDay()->toDateString();
            }
            if (isset($req['period'][1])) {
                $period['period_end'] = \Carbon\Carbon::parse($req['period'][1])->addDay()->toDateString();
            }
        }

        $shifts = AppChangeShift::application($period);
        $adjustments = AppAdjustment::application($period);
        $overtime = AppOvertime::application($period);
        $obt = AppOfficialBusinessTrip::application($period);
        $leaves = AppLeave::application($period);

        $merged = collect([$shifts, $adjustments, $overtime, $obt, $leaves])->flatten(1);

        if (!empty($req['filter']) && $req['filter'] !== 'all') {
            $merged = $merged->where('alias', $req['filter'])->values();
        }

        $total = $merged->count();
        $paginated = new LengthAwarePaginator(
            $merged->forPage($page, $entries)->values(),
            $total,
            $entries,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $filter['employees'] = GlobalController::getFilterEmployees();

        return response()->json([
            'data' => [
                    'data' => $paginated->items(),
                    'from' => $paginated->firstItem(),
                    'to' => $paginated->lastItem(),
                    'total' => $paginated->total(),
                    'current_page' => $paginated->currentPage(),
                    'last_page' => $paginated->lastPage(),
                    'period' => $period,
                    'filter' => $filter
                ]
        ]);
    }
}
