<?php

namespace App\Domain\Queries\AccountDetail;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Domain\Handlers\HandleGlobal;

class HandleAccountDetailsQuery extends Query
{
    public static function handleQueryAccountDetails($req = array()){
         $employee = AccountDetailVW::select(
            'vw_accounts_details.access_type', 
            'vw_accounts_details.profile', 
            'vw_accounts_details.empid', 
            'vw_accounts_details.fullname', 
            'vw_accounts_details.email', 
            'vw_accounts_details.pos_id', 
            'vw_accounts_details.position',
            'vw_accounts_details.unit',
            'vw_accounts_details.contact_number', 
            'vw_accounts_details.gender', 
            'vw_accounts_details.status'
        )
        ->leftJoin('positions', 'positions.id', '=', 'vw_accounts_details.pos_id')
        ->leftJoin('units', 'units.id', '=', 'vw_accounts_details.unit_id')
        ->where('vw_accounts_details.status', '!=', 0)
        ->where('vw_accounts_details.id', '!=', 1);

        if (isset($req['empid'])) {
            $employee->where('empid', $req['empid']);
        }
        if (isset($req['position'])) {
            $employee->where('positions.name', 'like', '%'.$req['position'].'%');
        }
        if (isset($req['unit'])) {
            $employee->where('units.name', 'like', '%'.$req['unit'].'%');
        }
        if(isset($req['sort']) && !is_null($req['sort'])){
            $employee->orderBy('lname', $req['sort']);
        }
        
        $employee = $employee->paginate(12);

        return $employee;
    }
}