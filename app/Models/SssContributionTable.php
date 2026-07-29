<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SssContributionTable extends Model
{
    use HasFactory;

    protected $table = 'sss_contribution_table';

    protected $fillable = [
        'effective_year',
        'effective_date',
        'salary_min',
        'salary_max',
        'msc',
        'ee_regular',
        'er_regular',
        'ec_share',
        'wisp_ee',
        'wisp_er',
        'total_ee',
        'total_er',
        'total_contribution',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'effective_year' => 'integer',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'msc' => 'decimal:2',
        'ee_regular' => 'decimal:2',
        'er_regular' => 'decimal:2',
        'ec_share' => 'decimal:2',
        'wisp_ee' => 'decimal:2',
        'wisp_er' => 'decimal:2',
        'total_ee' => 'decimal:2',
        'total_er' => 'decimal:2',
        'total_contribution' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Scope query to find matching bracket for a given salary & effective year
     */
    public function scopeForSalary($query, float $salary, int $year = 2026)
    {
        return $query->where('effective_year', $year)
            ->where('is_active', true)
            ->where('salary_min', '<=', $salary)
            ->where(function ($q) use ($salary) {
                $q->where('salary_max', '>=', $salary)
                  ->orWhereNull('salary_max');
            });
    }
}
