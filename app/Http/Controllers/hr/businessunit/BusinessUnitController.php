<?php

namespace App\Http\Controllers\hr\businessunit;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BusinessUnitController extends Controller
{
    public function index(Request $request) {
        $units = $request->input('units');
        $unittype = $request->input('unittype');
        $status = $request->input('status');
        $entries = $request->input('entries', 10);

        $selectedColumns = ['u.id', 'ut.type', 's.name as site', 'u.name as classification', 'u.status', 'u.unittype',
                            DB::raw("CONCAT(us.fname, ' ', LEFT(us.mname, 1), '. ', us.lname) AS idheadname"),
                            'u.idhead', 'u.site', 'u.idunder'];

        $query = DB::table('units as u')
                ->leftJoin('unittype as ut', 'u.unittype', '=', 'ut.id')
                ->leftJoin('site as s', 'u.site', '=', 's.id')
                ->leftJoin('users as us', 'u.idhead', '=', 'us.id')
                ->select($selectedColumns, 'u.idhead')
                ->where('u.idhead', '!=', 0)
                ->orderBy('u.id', 'asc');

        if (isset($status)) {
            // gamit para filtering
            $query->where('u.status', '=', $status);
        } else {
            // default
            $query->where('u.status', '=', 1);
        }

        if (isset($units)) {
            $query->where('u.id', '=', $units);
        }
        if (isset($unittype)) {
            $query->where('u.unittype', '=', $unittype);
        }
        
        $bunit = $query->paginate($entries);

        $site = GlobalController::getFilterSite();

        foreach ($bunit as $buniitem) {
            if ($buniitem->status == 1) {
                $buniitem->statusname = 'Active';
            }else{
                $buniitem->statusname = 'Disable';
            }

            if (isset($buniitem->site)) {
                $buniitem->sitename = $site[$buniitem->site];
            }
        }

        $filter['units'] = GlobalController::getFilterUnits();
        $filter['unittype'] = GlobalController::getFilterUnitType();
        $filter['empname'] = GlobalController::getFilterEmpname();
        $filter['site'] = GlobalController::getFilterSite();

        return response()->json([
            'list' => $bunit->total(),
            'businessunit' => $bunit,
            'filter' => $filter,
            'column' => count($selectedColumns)
        ]);
    }
}
