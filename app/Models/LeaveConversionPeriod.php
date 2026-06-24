<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveConversionPeriod extends Model
{
    protected $table = 'leave_conversion_periods';

    protected $fillable = [
        'code',
        'title',
        'start_date',
        'end_date',
        'status',
        'max_convertible_credits',
        'min_leave_retain',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'max_convertible_credits' => 'decimal:2',
        'min_leave_retain' => 'decimal:2',
    ];
}
