<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SAPCodes extends Model
{
    use HasFactory;

    protected $table = 'sapcodes';

    protected $fillable = [
        'sapcodes',
        'desc',
        'coaid',
        'status'
    ];

    public $timestamps = true;
}
