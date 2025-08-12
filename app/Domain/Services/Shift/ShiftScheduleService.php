<?php

namespace App\Domain\Services\Shift;

use App\Domain\Queries\AccountJob\HandleAccountJobQuery;
use App\Domain\Services\Service;

class ShiftScheduleService extends Service
{
    public static function shiftSchedule($idacct)
    {
        $shiftSched = HandleAccountJobQuery::getEmployeeShift($idacct);

        $defaultSchedule = array_fill_keys(
            ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 
            'Restday'
        );

        if (!$shiftSched) {
            $sched = $defaultSchedule;
        } else {
            $days = [
                'Monday'    => 'shiftmon',
                'Tuesday'   => 'shifttue',
                'Wednesday' => 'shiftwed',
                'Thursday'  => 'shiftthu',
                'Friday'    => 'shiftfri',
                'Saturday'  => 'shiftsat',
                'Sunday'    => 'shiftsun',
            ];

            $sched = [];
            foreach ($days as $day => $shiftField) {
                $isRestday = ($shiftSched->$shiftField == 1);
                $sched[$day] = [
                    'type'   => $isRestday ? 'Restday' : $shiftSched->type,
                    'id'     => $shiftSched->$shiftField,
                    'reghrs' => $isRestday ? 0 : $shiftSched->reghrs,
                    'stime'  => $isRestday ? '00:00:00' : $shiftSched->stime,
                    'ftime'  => $isRestday ? '00:00:00' : $shiftSched->ftime,
                ];
            }
        }
        
        return $sched;
    }
}