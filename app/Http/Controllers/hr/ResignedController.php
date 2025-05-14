<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResignedController extends Controller
{
    public function index(Request $request){
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;

        $query = DB::table('vw_accounts_details')
            ->leftJoin('joblvl', 'vw_accounts_details.idlvl', '=', 'joblvl.id')
            ->leftJoin('units', 'vw_accounts_details.unit_id', '=', 'units.id')
            ->leftJoin('positions', 'vw_accounts_details.pos_id', '=', 'positions.id')
            ->where('vw_accounts_details.status', 3)
            ->where('vw_accounts_details.id', '!=', 1)
            ->select('vw_accounts_details.empid', 'vw_accounts_details.fullname', 'joblvl.type as joblvl',
                'units.name as unit', 'positions.name as position', 'vw_accounts_details.hire_date', 'vw_accounts_details.separation_date')
            ->orderBy('vw_accounts_details.fullname', $sort);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                ->orWhere('joblvl.type', 'like', "%{$search}%")
                ->orWhere('units.name', 'like', "%{$search}%")
                ->orWhere('positions.name', 'like', "%{$search}%")
                ->orWhere('vw_accounts_details.hire_date', 'like', "%{$search}%")
                ->orWhere('vw_accounts_details.separation_date', 'like', "%{$search}%");
            });
        }

        $resigned = $query->paginate($entries);

        $filter = [
            'employees' => GlobalController::getFilterEmployees(),
            'joblvl' => GlobalController::getFilterJoblvl(),
            'positions' => GlobalController::getFilterPosition(),
            'units' => GlobalController::getFilterUnits(),
        ];

        return response()->json([
            'resigned' => $resigned,
            'filter' => $filter,
        ]);
    }

}
