<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryUpdateType extends Model
{
    protected $table = 'salary_update_types';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    public function salaryHistories()
    {
        return $this->hasMany(SalaryHistory::class, 'update_type_id');
    }
}
