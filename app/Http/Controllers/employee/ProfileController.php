<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Models\PayPeriod;
use App\Models\Allowance;
use App\Models\AccountLeave;
use App\Models\SchoolBackground;
use App\Models\WorkExperience;
use App\Models\TrainingModel;
use App\Models\ExamsTakenModel;
use App\Models\Awards;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\global\GlobalController;
use Carbon\Carbon;

class ProfileController extends Controller
{
    private function getTextById($list, $id)
    {
        $values = array_column($list, 'id');
        $index = array_search($id, $values);
        return $index !== false ? $list[$index]['text'] : null;
    }

    public function index(Request $request) {
        $userId = Auth::id();

        $user = DB::table('vw_accounts_details')
                ->select('empid', 'lname', 'fname', 'mname', 'fullname', 'salutation', 'nickname', 'gender', 'birth_place', 'bdate',
                    'civil_status', 'dependents', 'profile', 'spouse', 'nationality', 'religion', 'bloodtype', 'height_ft', 'weight',
                    'wshift', 'laborid', 'wshifttype_id', 'hire_date', 'email', 'contact_number', 'emergency_name', 'emergency_number',
                    'tin_no', 'bank_acc_no', 'sss_no', 'prc_licence', 'hdmf_no', 'driver_licence', 'philhealth_no', 'passport', 'site',
                    'salary', 'idpaygrp', 'daysmonth',
                    'pos_id', 'idlvl', 'unit_id', 'emptype_id', 'address', 'status', 'id')
                ->where('id', $userId)
                ->first();

        $unit = Unit::head($user->unit_id);
        
        $allowance_method = config('const.allowance_method');

        if ($user) {
            $user->age = Carbon::parse($user->bdate)->age;
            $user->status_name = match ($user->status) {
                3 => 'Resigned',
                2 => 'Inactive',
                default => 'Active',
            };
            $user->head = $unit->head;
            $user->site_info = DB::table('vw_site')->where('id', $user->site)->first();

            $user->position = $this->getTextById(GlobalController::getFilterPosition(), $user->pos_id);
            $user->joblevel = $this->getTextById(GlobalController::getFilterJoblvl(), $user->idlvl);
            $user->classification = $this->getTextById(GlobalController::getFilterUnits(), $user->unit_id);
            $user->employee_type = $this->getTextById(GlobalController::getFilterEmployeeStatus(), $user->emptype_id);
            $user->nationalityname = $this->getTextById(GlobalController::getFilterNationality(), $user->nationality);
            $user->paygroupname = $this->getTextById(GlobalController::getFilterPayGroup(), $user->idpaygrp);
            $user->laborname = $this->getTextById(config('const.labor_type'), $user->laborid);
            $user->shifttypename = $this->getTextById(config('const.bank_type'), $user->wshifttype_id);
        }

        $types = [
            'education' => 'educational_background',
            'experience' => 'employment_history',
            'training' => 'trainings_taken',
            'exams' => 'exams_taken',
            'award' => 'awards',
        ];

        $background = [];
        foreach ($types as $key => $type) {
            $req = new Request(['type' => $type, 'idacct' => $userId]);
            $background[$key] = $this->fetchTableData($req)->original['dataTable'];
        }
        
        return response()->json([
            'user' => $user,
            'background' => $background,
            'leave' =>  AccountLeave::getLeaves($userId, 'leaves_entitlement'),
            'allowance' => Allowance::getAllowances($userId,$allowance_method)
        ], 200);
        
    }

    public function fetchTableData(Request $request){
        $dataTable = [];
        switch ($request->type) {
            case 'educational_background':
                $dataTable = SchoolBackground::education($request);
                break;
            case 'employment_history':
                $dataTable = WorkExperience::experience($request);
                break;
            case 'trainings_taken':
                $dataTable = TrainingModel::trainingsTaken($request);
                break;
            case 'exams_taken':
                $dataTable = ExamsTakenModel::exams($request);
                break;
            case 'awards':
                $dataTable = Awards::empAward($request);
                break;
            default:
                return response()->json(['error' => 'Invalid request type'], 400);
        }

        return response()->json(['dataTable' => $dataTable]);
    }
}
