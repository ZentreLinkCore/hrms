<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShiftPolicy extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'shift_policies';

    protected $fillable = [
        'default_rest_day_shift_id',
        'grace_period_minutes',
        'min_break_duration',
        'auto_flag_night_shifts',
    ];

    protected $casts = [
        'id' => 'integer',
        'grace_period_minutes' => 'integer',
        'min_break_duration' => 'integer',
        'auto_flag_night_shifts' => 'boolean',
    ];
}
