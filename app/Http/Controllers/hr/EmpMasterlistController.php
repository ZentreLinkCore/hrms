<?php

namespace App\Http\Controllers\hr;

use Illuminate\Http\Request;
use App\Models\EmployeeMasterlist;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Domain\Handlers\HandleGlobal;

class EmpMasterlistController extends Controller
{
    public function index(Request $request) {
        $filter['employees'] = HandleGlobal::getFilterEmployees();
        $filter['joblvl'] = HandleGlobal::getFilterJoblvl();
        $filter['positions'] = HandleGlobal::getFilterPosition();
        $filter['units'] = HandleGlobal::getFilterUnits();
        $filter['emptype'] = HandleGlobal::getFilterEmployeeStatus();
        $filter['paygroup'] = HandleGlobal::getFilterPayGroup();

        $empmasterlists = EmployeeMasterlist::getEmpMasterlist($request);

        return response()->json([
            'empmasterlists' => $empmasterlists,
            'filter' => $filter,
        ], 200);
    }
}
