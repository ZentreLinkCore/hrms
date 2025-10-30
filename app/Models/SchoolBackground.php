<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SchoolBackground extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'educational';

    protected $fillable = [
        'idacct',
        'from',
        'to',
        'lvl',
        'school'
    ];
}
