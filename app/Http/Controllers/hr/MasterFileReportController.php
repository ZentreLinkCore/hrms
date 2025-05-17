<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Models\EmployeeMasterlist;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterFileReportController extends Controller
{
    private function getEmployeeData(Request $request, array $fields, string $responseKey, int $status = 1){
        $sort = $request->input('sort', 'asc');
        $search = $request->input('search');
        $entries = $request->input('entries', 10);

        $query = DB::table('vw_accounts_details')
            ->leftJoin('joblvl', 'vw_accounts_details.idlvl', '=', 'joblvl.id')
            ->leftJoin('units', 'vw_accounts_details.unit_id', '=', 'units.id')
            ->leftJoin('positions', 'vw_accounts_details.pos_id', '=', 'positions.id')
            ->leftJoin('vw_accounts_details as head_name', 'units.idhead', '=', 'head_name.id')
            ->where('vw_accounts_details.id', '!=', 1)
            ->select($fields)
            ->orderBy('vw_accounts_details.fullname', $sort);

        if ($status !== null) {
            $query->where('vw_accounts_details.status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search, $fields) {
                foreach ($fields as $field) {
                    // remove aliases for search fields
                    $cleanField = explode(' as ', $field)[0];
                    $q->orWhere($cleanField, 'like', "%{$search}%");
                }
            });
        }

        return response()->json([
            $responseKey => $query->paginate($entries),
        ]);
    }

    public function hireDate(Request $request){
        return $this->getEmployeeData($request, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'joblvl.type as joblvl',
            'units.name as unit',
            'positions.name as position',
            'vw_accounts_details.hire_date'
        ], 'hiredate');
    }

    public function birthDate(Request $request){
        return $this->getEmployeeData($request, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'joblvl.type as joblvl',
            'units.name as unit',
            'positions.name as position',
            'vw_accounts_details.bdate'
        ], 'birthdate');
    }

    public function empContacts(Request $request){
        return $this->getEmployeeData($request, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'joblvl.type as joblvl',
            'units.name as unit',
            'positions.name as position',
            'vw_accounts_details.address',
            'vw_accounts_details.contact_number',
            'vw_accounts_details.email'
        ], 'contacts');
    }

    public function empClassifications(Request $request){
        return $this->getEmployeeData($request, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'joblvl.type as joblvl',
            'units.name as unit',
            'positions.name as position',
            'head_name.fullname as head_name'
        ], 'bunits');
    }

    public function empCompBen(Request $request){
        return $this->getEmployeeData($request, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'joblvl.type as joblvl',
            'units.name as unit',
            'positions.name as position',
            'vw_accounts_details.hire_date',
            'vw_accounts_details.regular_date',
            'vw_accounts_details.salary'
        ], 'compben');
    }

    public function resignedEmp(Request $request){
        return $this->getEmployeeData($request, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'joblvl.type as joblvl',
            'units.name as unit',
            'positions.name as position',
            'vw_accounts_details.hire_date',
            'vw_accounts_details.separation_date'
        ], 'resigned', 3);
    }
}
