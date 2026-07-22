<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollPolicySetting extends Model
{
    protected $table = 'payroll_policy_settings';

    protected $fillable = [
        'key',
        'value',
        'label',
        'description',
        'updated_by',
    ];

    protected $casts = [
        'updated_by' => 'integer',
    ];
}
