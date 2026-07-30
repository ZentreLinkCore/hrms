<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BirPeriodicTaxTable extends Model
{
    protected $table = 'bir_periodic_tax_table';

    protected $fillable = [
        'effective_date',
        'payroll_frequency',
        'taxable_compensation_from',
        'taxable_compensation_to',
        'fixed_tax_amount',
        'tax_rate_percent',
        'excess_over_amount',
        'is_active',
    ];

    protected $casts = [
        'effective_date' => 'date:Y-m-d',
        'taxable_compensation_from' => 'decimal:2',
        'taxable_compensation_to' => 'decimal:2',
        'fixed_tax_amount' => 'decimal:2',
        'tax_rate_percent' => 'decimal:2',
        'excess_over_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
