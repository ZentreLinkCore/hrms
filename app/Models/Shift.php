<?php

namespace App\Models;

use App\Models\AccountJob;
use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use CastNumericStrings;
    
    protected $table = 'shift';

    public static function getShiftName($id) {
        $shiftname = self::where('id', $id)
            ->select('type')
            ->first();

        return $shiftname ? $shiftname->type : null;
    }
}
