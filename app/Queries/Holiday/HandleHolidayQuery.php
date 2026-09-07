<?php

namespace App\Queries\Holiday;

use App\Queries\Query;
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

    public static function getAllHolidays()
    {
        $firstDate = date('Y-01-01', strtotime('-1 year'));
        $lastDate = date('Y-12-31', strtotime('+1 year'));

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
        // normalize input: accept array with startDate/endDate, a Carbon instance, or a date string
        if (is_array($date)) {
            $startDate = $date['startDate'] ?? '';
            $endDate = $date['endDate'] ?? '';
        } elseif ($date instanceof \Illuminate\Support\Carbon) {
            $startDate = $date->toDateString();
            $endDate = $date->toDateString();
        } elseif (is_string($date)) {
            $startDate = $date;
            $endDate = $date;
        } else {
            $startDate = date('Y-m-01');
            $endDate = date('Y-m-t');
        }

        $cacheKey = $startDate . '_' . $endDate;
        if (isset(self::$holidayCache[$cacheKey])) {
            return self::$holidayCache[$cacheKey];
        }

        $holidays = Holiday::whereBetween('holidays.date', [$startDate, $endDate])
            ->leftJoin('holiday_type', 'holidays.idtype', '=', 'holiday_type.id')
            ->select('holidays.date', 'holiday_type.type', 'holidays.name')
            ->get()
            ->mapWithKeys(function ($holiday) {
                $dateKey = $holiday->date instanceof \Illuminate\Support\Carbon
                    ? $holiday->date->toDateString()
                    : (string) $holiday->date;
                return [
                    $dateKey => [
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