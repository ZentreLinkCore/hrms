<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\select;
use Illuminate\Database\Eloquent\Model;

class EmployeeMasterlist extends Model
{
    use CastNumericStrings;
    
    protected $table = 'vw_accounts_details';

    public $incrementing = false;
    public $timestamps = false;

    public function save(array $options = [])
    {
        throw new \Exception("Read-only model. Cannot save to a view.");
    }

    public static function getEmpMasterlist($req = array()) {
        $sort = $req['sort'] ?? null;
        $search = $req['search'] ?? null;
        $entries = $req['entries'] ?? 10;

        $query = self::leftJoin('joblvl', 'vw_accounts_details.idlvl', '=', 'joblvl.id')
            ->leftJoin('positions', 'vw_accounts_details.pos_id', '=', 'positions.id')
            ->leftJoin('paygroup', 'vw_accounts_details.idpaygrp', '=', 'paygroup.id')
            ->leftJoin('units', 'vw_accounts_details.unit_id', '=', 'units.id')
            ->leftJoin('vw_accounts_details as head_name', 'units.idhead', '=', 'head_name.id')
            ->leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->where('vw_accounts_details.id', '<>', 1)
            ->select('vw_accounts_details.empid', 'vw_accounts_details.fullname', 'vw_accounts_details.lname', 'vw_accounts_details.fname', 'vw_accounts_details.mname',
                'joblvl.type as joblvl', 'vw_accounts_details.gender', 'positions.name as position', 'paygroup.group as paygroup', 'vw_accounts_details.hire_date',
                'vw_accounts_details.regular_date', 'vw_accounts_details.separation_date', 'vw_accounts_details.years_of_service', 'units.name as unit', 'units.id as unitid',
                'vw_accounts_details.sss_no', 'vw_accounts_details.philhealth_no', 'vw_accounts_details.hdmf_no', 'vw_accounts_details.tin_no', 'vw_accounts_details.salary',
                'vw_accounts_details.bank_acc_no', 'employee_status.type as emp_stat', 'vw_accounts_details.status', 'vw_accounts_details.bdate', 'vw_accounts_details.address',
                DB::raw("IF(vw_accounts_details.status = 1, 'Active', IF(vw_accounts_details.status = 3, 'Inactive', 'Resigned')) as status_name"), 'vw_accounts_details.contact_number', 'vw_accounts_details.email',
                'head_name.fullname as head_name'
            );

        $query->orderBy('vw_accounts_details.lname', $sort ?? 'asc');

        if(!$search) {
            $query->where('vw_accounts_details.status', 1);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.lname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.fname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.mname', 'like', "%{$search}%")
                  ->orWhere('joblvl.type', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.gender', 'like', "%{$search}%")
                  ->orWhere('positions.name', 'like', "%{$search}%")
                  ->orWhere('paygroup.group', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.hire_date', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.bdate', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.regular_date', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.separation_date', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.years_of_service', 'like', "%{$search}%")
                  ->orWhere('units.name', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.sss_no', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.philhealth_no', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.hdmf_no', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.tin_no', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.bank_acc_no', 'like', "%{$search}%")
                  ->orWhere('employee_status.type', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.address', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.contact_number', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.email', 'like', "%{$search}%")
                  ->orWhere('head_name.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.salary', 'like', "%{$search}%")
                  ->orWhere(DB::raw("IF(vw_accounts_details.status = 1, 'Active', IF(vw_accounts_details.status = 3, 'Inactive', 'Resigned'))"), 'like',"%{$search}%");
            });
        }

        $empmasterlist = $query->paginate($entries);

        return $empmasterlist;
    }
}
