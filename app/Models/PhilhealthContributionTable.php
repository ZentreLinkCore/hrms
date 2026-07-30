<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhilhealthContributionTable extends Model
{
    use HasFactory;

    protected $table = 'philhealth_contribution_table';

    protected $fillable = [
        'description',
        'effective_year',
        'effective_date',
        'salary_floor',
        'salary_ceiling',
        'contribution_rate',
        'ee_share_ratio',
        'er_share_ratio',
        'is_active',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'effective_year' => 'integer',
        'effective_date' => 'date',
        'salary_floor' => 'decimal:2',
        'salary_ceiling' => 'decimal:2',
        'contribution_rate' => 'decimal:2',
        'ee_share_ratio' => 'decimal:2',
        'er_share_ratio' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Scope query to find active parameter schedule for a target year
     */
    public function scopeActiveForYear($query, int $year = 2026)
    {
        return $query->where('effective_year', $year)
            ->where('is_active', true);
    }
}
