<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Holiday extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'holidays';
    
    public static function getHolidaysOfTheMonth(){
        
        $firstDate = date('Y-m-01');
        $lastDate = date('Y-m-t');
        
        $holidays = self::select('holidays.id', 'holidays.name', 'holidays.date', 'holiday_type.type')
            ->whereBetween('holidays.date', [$firstDate, $lastDate])
            ->leftJoin('holiday_type', 'holidays.idtype', '=', 'holiday_type.id')
            ->orderBy('holidays.date', 'asc')
            ->get();
        
        $data = array();
        foreach ($holidays as $holiday) {
            
            $data[] = array(
                'id' => $holiday->id,
                'title' => $holiday->name,
                'date' => $holiday->date,
                'type' => $holiday->type,
                'dayname' => date('l', strtotime($holiday->date)),
                'monthname' => date('M', strtotime($holiday->date)),
                'day' => date('d', strtotime($holiday->date)),
            );
        }

        return $data;
    }
    
    public static function getHolidays($date)
    {
        $holidays = Holiday::whereBetween('holidays.date', [$date['startDate'], $date['endDate']])
            ->leftJoin('holiday_type', 'holidays.idtype', '=', 'holiday_type.id')
            ->select('holidays.date', 'holiday_type.type', 'holidays.name')
            ->get()
            ->mapWithKeys(function ($holiday) {
                return [
                    $holiday->date => [
                        'type' => $holiday->type,
                        'name' => $holiday->name,
                        'flag' => 1,
                    ]
                ];
            });
            
        return $holidays;
    }
}
