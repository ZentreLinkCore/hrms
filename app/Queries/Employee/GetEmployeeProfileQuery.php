<?php

namespace App\Queries\Employee;

use App\Queries\Query;
use App\Models\Unit;
use App\Handlers\AccountLeave\HandleAccountLeave;
use App\Handlers\Allowance\HandleEmployeeAllowance;
use App\Handlers\SchoolBackground\HandleSchoolBackground;
use App\Handlers\WorkExperience\HandleWorkExperience;
use App\Models\TrainingModel;
use App\Models\ExamsTakenModel;
use App\Models\Awards;
use App\Models\ChangeRequest;
use App\Handlers\HandleGlobal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class GetEmployeeProfileQuery extends Query
{
    private static function getTextById($list, $id)
    {
        if (!is_array($list)) return null;
        $values = array_column($list, 'id');
        $index = array_search($id, $values);
        return $index !== false ? $list[$index]['text'] : null;
    }

    public static function execute($params = [])
    {
        $userId = $params['idacct'] ?? Auth::id();

        $user = DB::table('vw_accounts_details')
            ->select(
                'empid', 'lname', 'fname', 'mname', 'fullname', 'salutation', 'nickname', 'gender', 'birth_place', 'bdate',
                'civil_status', 'dependents', 'profile', 'spouse', 'nationality', 'religion', 'bloodtype', 'height', 'weight',
                'wshift', 'laborid', 'wshifttype_id', 'hire_date', 'email', 'contact_number', 'emergency_name', 'emergency_number', 'relationship',
                'tin_no', 'bank_acc_no', 'sss_no', 'prc_licence', 'hdmf_no', 'driver_licence', 'philhealth_no', 'passport', 'site',
                'salary', 'idpaygrp', 'daysmonth',
                'pos_id', 'idlvl', 'unit_id', 'emptype_id', 'address', 'status', 'id',
                'addr_street', 'addr_area', 'addr_city', 'addr_prov', 'addr_code'
            )
            ->where('id', $userId)
            ->first();

        if ($user) {
            $unit = Unit::head($user->unit_id);
            $user->age = $user->bdate ? Carbon::parse($user->bdate)->age : null;
            $user->status_name = match ($user->status) {
                3 => 'Resigned',
                2 => 'Inactive',
                default => 'Active',
            };
            $user->head = $unit->head ?? null;
            $user->site_info = DB::table('vw_site')->where('id', $user->site)->first();

            $user->position = self::getTextById(HandleGlobal::getFilterPosition(), $user->pos_id);
            $user->joblevel = self::getTextById(HandleGlobal::getFilterJoblvl(), $user->idlvl);
            $user->classification = self::getTextById(HandleGlobal::getFilterUnits(), $user->unit_id);
            $user->employee_type = self::getTextById(HandleGlobal::getFilterEmployeeStatus(), $user->emptype_id);
            $user->nationalityname = self::getTextById(HandleGlobal::getFilterNationality(), $user->nationality);
            $user->paygroupname = self::getTextById(HandleGlobal::getFilterPayGroup(), $user->idpaygrp);
            $user->laborname = self::getTextById(config('const.labor_type'), $user->laborid);
            $user->shifttypename = self::getTextById(config('const.shift_type'), $user->wshifttype_id);
        }

        $allowance_method = config('const.allowance_method');

        $types = [
            'education'  => 'educational_background',
            'experience' => 'employment_history',
            'training'   => 'trainings_taken',
            'exams'      => 'exams_taken',
            'award'      => 'awards',
            'change_req' => 'change_req',
        ];

        $background = [];
        foreach ($types as $key => $type) {
            $req = new Request(['type' => $type, 'idacct' => $userId]);
            $background[$key] = GetEmployeeBackgroundTableQuery::execute($req->all())['dataTable'] ?? [];
        }

        $dependentsList = [];
        if (!empty($user->dependents)) {
            $decoded = json_decode($user->dependents, true);
            if (is_array($decoded)) {
                $dependentsList = $decoded;
            }
        }

        return [
            'user'       => $user,
            'background' => $background,
            'leave'      => HandleAccountLeave::getLeaves($userId, 'leaves_entitlement'),
            'allowance'  => HandleEmployeeAllowance::getAllowances($userId, $allowance_method),
            'dependents' => $dependentsList,
        ];
    }
}
