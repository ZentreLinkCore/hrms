<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeAllowancePeriod extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'employee_allowance_periods';

    protected $fillable = [
        'employee_allowance_id',
        'period_code',
    ];

}
