<?php

namespace App\Models;

use App\Models\AccountJob;
use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use CastNumericStrings;
    
    protected $table = 'shift';

    protected $fillable = [
        'type',
        'code',
        'stime',
        'ftime',
        'break',
        'breakin',
        'breakout',
        'break_minutes',
        'schedtype',
        'color',
        'reghrs',
        'is_night_shift',
        'status',
    ];

    protected $casts = [
        'id' => 'integer',
        'break' => 'integer',
        'break_minutes' => 'integer',
        'reghrs' => 'float',
        'is_night_shift' => 'boolean',
        'status' => 'integer',
    ];

    public static function getShiftName($id) {
        $shiftname = self::where('id', $id)
            ->select('type')
            ->first();

        return $shiftname ? $shiftname->type : null;
    }
}
