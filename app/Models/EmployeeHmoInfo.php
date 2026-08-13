<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeHmoInfo extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'employee_hmo_info';

    protected $fillable = [
        'idacct',
        'plan_name',
        'member_id',
        'coverage',
        'max_limit',
        'dependents',
        'status',
    ];

    protected $casts = [
        'dependents' => 'array',
        'max_limit'  => 'decimal:2',
        'status'     => 'boolean',
    ];
}
