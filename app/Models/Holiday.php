<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Holiday extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'holidays';

    protected $fillable = [
        'name',
        'date',
        'details',
        'idtype',
        'rate',
        'regcode',
        'provcode',
        'munid',
    ];

    protected $casts = [
        'id' => 'integer',
        'idtype' => 'integer',
        'rate' => 'float',
        'date' => 'date',
    ];

    public static function getTypeId($typeString)
    {
        $mapping = [
            'Regular' => 1,
            'Special Non-Working' => 2,
            'Special Working' => 3,
            'Company Holiday' => 5,
            'Local Holiday' => 4,
            'Religious Holiday' => 6,
            'Observance' => 7,
            'Season' => 8,
        ];
        return $mapping[$typeString] ?? 1;
    }

    public static function getTypeString($idtype)
    {
        $mapping = [
            1 => 'Regular',
            2 => 'Special Non-Working',
            3 => 'Special Working',
            4 => 'Local Holiday',
            5 => 'Company Holiday',
            6 => 'Religious Holiday',
            7 => 'Observance',
            8 => 'Season',
        ];
        return $mapping[$idtype] ?? 'Regular';
    }
    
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
                    $holiday->date->format('Y-m-d') => [
                        'type' => $holiday->type,
                        'name' => $holiday->name,
                        'flag' => 1,
                    ]
                ];
            });
            
        return $holidays;
    }
}
