<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NsdPolicy extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'nsd_policies';

    protected $fillable = [
        'night_start',
        'night_end',
        'standard_rate',
        'rest_day_special_rate',
        'regular_holiday_rate',
    ];

    protected $casts = [
        'id' => 'integer',
        'standard_rate' => 'float',
        'rest_day_special_rate' => 'float',
        'regular_holiday_rate' => 'float',
    ];
}
