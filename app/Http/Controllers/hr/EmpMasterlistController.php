<?php

namespace App\Http\Controllers\hr;

use Illuminate\Http\Request;
use App\Models\EmployeeMasterlist;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Domain\Services\GlobalService;

class EmpMasterlistController extends Controller
{
    public function index(Request $request) {
        $filter['employees'] = GlobalService::getFilterEmployees();
        $filter['joblvl'] = GlobalService::getFilterJoblvl();
        $filter['positions'] = GlobalService::getFilterPosition();
        $filter['units'] = GlobalService::getFilterUnits();
        $filter['emptype'] = GlobalService::getFilterEmployeeStatus();
        $filter['paygroup'] = GlobalService::getFilterPayGroup();

        $empmasterlists = EmployeeMasterlist::getEmpMasterlist($request);

        return response()->json([
            'empmasterlists' => $empmasterlists,
            'filter' => $filter,
        ], 200);
    }
}
