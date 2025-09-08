<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SAPCodes extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'sapcodes';

    protected $fillable = [
        'sapcodes',
        'desc',
        'coaid',
        'status'
    ];

    public $timestamps = true;
}
