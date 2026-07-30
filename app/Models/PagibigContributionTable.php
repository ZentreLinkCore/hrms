<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagibigContributionTable extends Model
{
    use HasFactory;

    protected $table = 'pagibig_contribution_table';

    protected $fillable = [
        'description',
        'effective_year',
        'effective_date',
        'monthly_compensation_from',
        'monthly_compensation_to',
        'ee_rate',
        'er_rate',
        'max_monthly_compensation',
        'max_ee_contribution',
        'max_er_contribution',
        'is_active',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'effective_year'            => 'integer',
        'effective_date'            => 'date:Y-m-d',
        'monthly_compensation_from' => 'decimal:2',
        'monthly_compensation_to'   => 'decimal:2',
        'ee_rate'                   => 'decimal:4',
        'er_rate'                   => 'decimal:4',
        'max_monthly_compensation'  => 'decimal:2',
        'max_ee_contribution'       => 'decimal:2',
        'max_er_contribution'       => 'decimal:2',
        'is_active'                 => 'boolean',
    ];

    /**
     * Scope query to find matching bracket for a given monthly compensation & effective year
     */
    public function scopeForCompensation($query, float $compensation, int $year = 2026)
    {
        return $query->where('effective_year', $year)
            ->where('is_active', true)
            ->where('monthly_compensation_from', '<=', $compensation)
            ->where(function ($q) use ($compensation) {
                $q->where('monthly_compensation_to', '>=', $compensation)
                  ->orWhereNull('monthly_compensation_to');
            });
    }
}
