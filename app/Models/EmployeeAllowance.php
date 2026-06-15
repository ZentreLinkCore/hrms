<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeAllowance extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'employee_allowances';

    protected $fillable = [
        'employee_id',
        'allowance_type_id',
        'method',
        'amount',
        'status',
    ];
}
