<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeBenefitClaim extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'employee_benefit_claims';

    protected $fillable = [
        'idacct',
        'claim_type',
        'amount',
        'date_filed',
        'description',
        'attachment_path',
        'status',
        'remarks',
    ];

    protected $casts = [
        'amount'     => 'decimal:2',
        'date_filed' => 'date:Y-m-d',
        'status'     => 'integer',
    ];
}
