<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Allowance extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'allowances';

    protected $fillable = [
        'idacct','idtype','idmethod','amount','period'
    ];
}
