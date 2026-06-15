<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeBenefit extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'employee_benefits';

    protected $fillable = [
        'employee_id',
        'benefit_type_id',
        'effective_from',
        'effective_to',
        'status',
    ];
}
