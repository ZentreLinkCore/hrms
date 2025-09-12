<?php

namespace App\Domain\Handlers\AccountDetail;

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
}