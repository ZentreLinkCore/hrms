<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AllowanceType extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'allowance_types';

    protected $fillable = ['code', 'name', 'status'];
    
    protected $casts = [
        'status' => 'boolean',
    ];

}
