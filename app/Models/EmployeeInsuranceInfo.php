<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeInsuranceInfo extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'employee_insurance_info';

    protected $fillable = [
        'idacct',
        'provider',
        'policy_id',
        'coverage_amount',
        'beneficiaries',
        'enrolled_date',
        'status',
    ];

    protected $casts = [
        'coverage_amount' => 'decimal:2',
        'enrolled_date'   => 'date:Y-m-d',
        'status'          => 'boolean',
    ];
}
