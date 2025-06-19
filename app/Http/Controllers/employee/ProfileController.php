<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\global\GlobalController;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function index(Request $request) {
        $userId = Auth::id();

        $user = DB::table('vw_accounts_details')
                ->select('empid', 'lname', 'fname', 'mname', 'fullname', 'salutation', 'nickname', 'gender', 'birth_place', 'bdate',
                    'civil_status', 'dependents', 'profile',
                    'pos_id', 'idlvl', 'unit_id', 'emptype_id', 'address', )
                ->where('id', $userId)
                ->first();

        if ($user) {
            $user->age = Carbon::parse($user->bdate)->age;

            $positions = GlobalController::getFilterPosition();
            $values = array_column($positions, 'id');
            $index = array_search($user->pos_id, $values);
            $user->position = $index !== false ? $positions[$index]['text'] : null;

            $joblvl = GlobalController::getFilterJoblvl();
            $values = array_column($joblvl, 'id');
            $index = array_search($user->idlvl, $values);
            $user->joblevel = $index !== false ? $joblvl[$index]['text'] : null;

            $classif = GlobalController::getFilterUnits();
            $values = array_column($classif, 'id');
            $index = array_search($user->unit_id, $values);
            $user->classification = $index !== false ? $classif[$index]['text'] : null;

            $emptype = GlobalController::getFilterEmployeeStatus();
            $values = array_column($emptype, 'id');
            $index = array_search($user->emptype_id, $values);
            $user->employee_type = $index !== false ? $emptype[$index]['text'] : null;
        }

        return response()->json([
            'user' => $user,
        ], 200);
        
    }
}
