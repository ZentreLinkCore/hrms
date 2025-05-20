<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DailyTemperatureController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;

        $dateFrom = $request->input('datefrom');
        $dateTo = $request->input('dateto');

        $query = DB::table('timesheet')
            ->leftJoin('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('units', 'vw_accounts_details.unit_id', '=', 'units.id')
            ->where('vw_accounts_details.id', '!=', 1)
            ->select('vw_accounts_details.empid', 'vw_accounts_details.fullname', 'units.name as unit', 'timesheet.date',
                'timesheet.temp')
            ->orderBy('vw_accounts_details.fullname', $sort);

        if ($dateFrom && $dateTo) {
            $query->whereBetween('timesheet.date', [$dateFrom, $dateTo]);
        } else {
            $query->where('timesheet.date', '=', Carbon::today()->toDateString());
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                ->orWhere('units.name', 'like', "%{$search}%")
                ->orWhere('timesheet.date', 'like', "%{$search}%")
                ->orWhere('timesheet.temp', 'like', "%{$search}%");
            });
        }

        $dailytemp = $query->paginate($entries);

        $filter = [
            'employees' => GlobalController::getFilterEmployees(),
            'joblvl' => GlobalController::getFilterJoblvl(),
            'positions' => GlobalController::getFilterPosition(),
            'units' => GlobalController::getFilterUnits(),
        ];

        return response()->json([
            'dailytemp' => $dailytemp,
            'filter' => $filter,
        ]);
    }
}
