<?php

namespace App\Models;

use Carbon\Traits\Cast;
use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkExperience extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'work_experience';
    
    protected $fillable = [
        'idacct',
        'from',
        'to',
        'company',
        'address',
        'position'
    ];
}
