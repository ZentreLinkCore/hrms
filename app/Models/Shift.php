<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $table = 'shift';

    public static function getShiftName($id) {
        $shiftname = self::where('id', $id)
            ->select('type')
            ->first();

        return $shiftname ? $shiftname->type : null;
    }
}
