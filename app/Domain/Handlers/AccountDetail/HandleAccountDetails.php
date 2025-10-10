<?php

namespace App\Domain\Handlers\AccountDetail;

use App\Models\Account;
use App\Models\AccountJob;
use App\Models\AccountDetailVW;
use App\Domain\Handlers\Handler;
use App\Domain\Handlers\HandleGlobal;
use App\Domain\Queries\AccountDetail\HandleAccountDetailsQuery;

class HandleAccountDetails extends Handler
{
    public static function accountDetails($req = array()){
        $getAccountDetails = HandleAccountDetailsQuery::handleQueryAccountDetails($req);
        
        $filter['employees'] = HandleGlobal::getFilterEmployees();
        $filter['positions'] = HandleGlobal::getFilterPosition();
        $filter['units'] = HandleGlobal::getFilterUnits();
        
        foreach ($getAccountDetails as $employee) {
            if ($employee->status === 1) {
                $employee->status_str = 'active';
            } elseif ($employee->status === 2) {
                $employee->status_str = 'inactive';
            } else {
                $employee->status_str = 'resign';
            }
        }
        
        $account_details = array(
            'list' => $getAccountDetails->total(),
            'employees' => $getAccountDetails,
            'filter' => $filter
        );

        return $account_details;
    }
    
    public static function updateEmployeeDetails($req = array()){        
        Account::where('id', $req['id'])->update(
            [
                'empid'             => isset($req['empid']) ? $req['empid'] : null, 
                'fname'             => isset($req['fname']) ? $req['fname'] : null, 
                'lname'             => isset($req['lname']) ? $req['lname'] : null,
                'mname'             => isset($req['mname']) ? $req['mname'] : null,
                'suffix'            => isset($req['suffix']) ? $req['suffix'] : null,
                'nickname'          => isset($req['nickname']) ? $req['nickname'] : null,
                'salutation'        => isset($req['salutation']) ? $req['salutation'] : null,
                'gender'            => isset($req['gender']) ? $req['gender'] : null,
                'bdate'             => isset($req['bdate']) ? $req['bdate'] : null,
                'birth_place'       => isset($req['birth_place']) ? $req['birth_place'] : null,
                'civil_status'      => isset($req['civil_status']) ? $req['civil_status'] : null,
                'dependents'        => isset($req['dependents']) ? $req['dependents'] : null,
                'spouse'            => isset($req['spouse']) ? $req['spouse'] : null,
                'nationality'       => isset($req['nationality']) ? $req['nationality'] : null,
                'religion'          => isset($req['religion']) ? $req['religion'] : null,
                'bloodtype'         => isset($req['bloodtype']) ? $req['bloodtype'] : null,
                'height_ft'         => isset($req['height_ft']) ? $req['height_ft'] : null,
                'height_inch'       => isset($req['height_inch']) ? $req['height_inch'] : null,
                'weight'            => isset($req['weight']) ? $req['weight'] : null,
                'addr_street'       => isset($req['addr_street']) ? $req['addr_street'] : null,
                'addr_area'         => isset($req['addr_area']) ? $req['addr_area'] : null,
                'addr_city'         => isset($req['addr_city']) ? $req['addr_city'] : null,
                'addr_prov'         => isset($req['addr_prov']) ? $req['addr_prov'] : null,
                'addr_code'         => isset($req['addr_code']) ? $req['addr_code'] : null,
                'addr_flag'         => isset($req['addr_flag']) ? $req['addr_flag'] : null,
                'per_street'        => isset($req['addr_flag']) ? $req['addr_street'] : $req['per_street'],
                'per_area'          => isset($req['addr_flag']) ? $req['addr_area'] : $req['per_area'],
                'per_city'          => isset($req['addr_flag']) ? $req['addr_city'] : $req['per_city'],
                'per_prov'          => isset($req['addr_flag']) ? $req['addr_prov'] : $req['per_prov'],
                'per_code'          => isset($req['addr_flag']) ? $req['addr_code'] : $req['per_code'],
                'email'             => isset($req['email']) ? $req['email'] : null,
                'cnumber'           => isset($req['contact_number']) ? $req['contact_number'] : null,
                'emergency_number'  => isset($req['emergency_number']) ? $req['emergency_number'] : null,
                'emergency_name'    => isset($req['emergency_name']) ? $req['emergency_name'] : null,
                'status'            => isset($req['status']) ? $req['status'] : null,
                'role_access'       => isset($req['access_type_id']) ? $req['access_type_id'] : null,
                'tin'               => isset($req['tin_no']) ? $req['tin_no'] : null,
                'sss'               => isset($req['sss_no']) ? $req['sss_no'] : null,
                'philhealth'        => isset($req['philhealth_no']) ? $req['philhealth_no'] : null,
                'pag_ibig'          => isset($req['hdmf_no']) ? $req['hdmf_no'] : null,
                'tin_date'          => isset($req['tin_date']) ? $req['tin_date'] : null,
                'sss_date'          => isset($req['sss_date']) ? $req['sss_date'] : null,
                'philhealth_date'   => isset($req['philhealth_date']) ? $req['philhealth_date'] : null,
                'pag_ibig_date'     => isset($req['pag_ibig_date']) ? $req['pag_ibig_date'] : null,
                'bankid'            => isset($req['bankid']) ? $req['bankid'] : null,
                'bank_account'      => isset($req['bank_acc_no']) ? $req['bank_acc_no'] : null,
                'passport'          => isset($req['passport']) ? $req['passport'] : null,
                'driver_licence'    => isset($req['driver_licence']) ? $req['driver_licence'] : null,
                'prc_licence'       => isset($req['prc_licence']) ? $req['prc_licence'] : null,
            ]
        );
        
        if($req['status'] !== 3){
            AccountJob::where('idacct', $req['id'])->update(['sdate' => null]);
        }
        
        return array(
            'status' => 'success',
            'message' => 'Employee details updated successfully.'
        );
    }
}