<?php

namespace App\Domain\Queries\AccountJob;

use App\Domain\Queries\Query;
use App\Models\AccountJob;

class HandleAccountJobQuery extends Query
{
    public static function getEmployeeShift($idacct)
    {
        $shiftSched = AccountJob::where('idacct', $idacct)
            ->select('shift.*')
            ->leftJoin('shift', 'accountjob.wshift', '=', 'shift.id')
            ->first();

        return $shiftSched;
    }
}