<?php

namespace App\Domain\Queries\Holiday;

use App\Domain\Queries\Query;
use App\Models\Holiday;

class HandleHolidayQuery extends Query
{
    public static function getHolidaysOfTheMonth(){
        
        $firstDate = date('Y-m-01');
        $lastDate = date('Y-m-t');

        $holidays = Holiday::select('holidays.id', 'holidays.name', 'holidays.date', 'holiday_type.type')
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
    
    private static $holidayCache = [];

    public static function getHolidays($date)
    {
        $cacheKey = ($date['startDate'] ?? '') . '_' . ($date['endDate'] ?? '');
        if (isset(self::$holidayCache[$cacheKey])) {
            return self::$holidayCache[$cacheKey];
        }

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
            
        self::$holidayCache[$cacheKey] = $holidays;
        return $holidays;
    }
}