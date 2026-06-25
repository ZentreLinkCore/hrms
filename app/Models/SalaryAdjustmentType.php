<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryAdjustmentType extends Model
{
    protected $table = 'salary_adjustment_types';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    public function salaryHistories()
    {
        return $this->hasMany(SalaryHistory::class, 'adjustment_type_id');
    }
}
