<?php

namespace App\Models;

use App\Models\AccountJob;
use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use CastNumericStrings;
    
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

    public static function getShiftName($id) {
        $shiftname = self::where('id', $id)
            ->select('type')
            ->first();

        return $shiftname ? $shiftname->type : null;
    }
}
