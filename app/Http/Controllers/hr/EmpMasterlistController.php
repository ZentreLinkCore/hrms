<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Models\EmployeeMasterlist;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpMasterlistController extends Controller
{
    public function index(Request $request) {
        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['joblvl'] = GlobalController::getFilterJoblvl();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['emptype'] = GlobalController::getFilterEmployeeStatus();
        $filter['paygroup'] = GlobalController::getFilterPayGroup();

        $empmasterlists = EmployeeMasterlist::getEmpMasterlist($request);

        return response()->json([
            'empmasterlists' => $empmasterlists,
            'filter' => $filter,
        ], 200);
    }
}
