<?php

namespace App\Queries\AccountDetail;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Handlers\HandleGlobal;

class HandleAccountDetailsQuery extends Query
{
    public static function handleQueryAccountDetails($req = array()){
         $employee = AccountDetailVW::select(
            'vw_accounts_details.id', 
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

        if (!empty($req['empid'])) {
            $employee->where('vw_accounts_details.empid', $req['empid']);
        }
        if (!empty($req['search'])) {
            $search = $req['search'];
            $employee->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.email', 'like', "%{$search}%");
            });
        }
        if (!empty($req['position'])) {
            if (is_numeric($req['position'])) {
                $employee->where('vw_accounts_details.pos_id', $req['position']);
            } else {
                $employee->where('positions.name', 'like', '%'.$req['position'].'%');
            }
        }
        if (!empty($req['unit'])) {
            if (is_numeric($req['unit'])) {
                $employee->where('vw_accounts_details.unit_id', $req['unit']);
            } else {
                $employee->where('units.name', 'like', '%'.$req['unit'].'%');
            }
        }
        if (!empty($req['access_type'])) {
            $employee->where('vw_accounts_details.access_type_id', $req['access_type']);
        }
        if (!empty($req['status'])) {
            $employee->where('vw_accounts_details.status', $req['status']);
        }
        if(!empty($req['sort'])){
            $employee->orderBy('lname', $req['sort']);
        }
        
        $employee = $employee->paginate(12);

        return $employee;
    }
}