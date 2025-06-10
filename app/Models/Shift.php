<?php

namespace App\Models;

use App\Models\AccountJob;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $table = 'shift';
    
    public static function shiftSchedule($id)
    {
        $shiftSched = AccountJob::where('idacct', $id)
            ->select('shift.*')
            ->leftJoin('shift', 'accountjob.wshift', '=', 'shift.id')
            ->first();

        $defaultSchedule = array_fill_keys(
            ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 
            'Restday'
        );

        $sched = $shiftSched ? array_merge($defaultSchedule, [
            'Monday' => [
                'type' => $shiftSched->shiftmon != 1 ? $shiftSched->type : 'Restday',
                'id' => $shiftSched->shiftmon,
            ],
            'Tuesday' => [
                'type' => $shiftSched->shifttue != 1 ? $shiftSched->type : 'Restday',
                'id' => $shiftSched->shifttue,
            ],
            'Wednesday' => [
                'type' => $shiftSched->shiftwed != 1 ? $shiftSched->type : 'Restday',
                'id' => $shiftSched->shiftwed,
            ],
            'Thursday' => [
                'type' => $shiftSched->shiftthu != 1 ? $shiftSched->type : 'Restday',
                'id' => $shiftSched->shiftthu,
            ],
            'Friday' => [
                'type' => $shiftSched->shiftfri != 1 ? $shiftSched->type : 'Restday',
                'id' => $shiftSched->shiftfri,
            ],
            'Saturday' => [
                'type' => $shiftSched->shiftsat != 1 ? $shiftSched->type : 'Restday',
                'id' => $shiftSched->shiftsat,
            ],
            'Sunday' => [
                'type' => $shiftSched->shiftsun != 1 ? $shiftSched->type : 'Restday',
                'id' => $shiftSched->shiftsun,
            ],
        ]) : $defaultSchedule;
        
        return $sched;
    }
}
