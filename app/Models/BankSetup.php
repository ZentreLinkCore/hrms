<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BankSetup extends Model
{    
    use HasFactory, CastNumericStrings;

    protected $table = 'banklist';

    protected $fillable = [
        'acronym',
        'bank',
        'status'
    ];

    public $timestamps = true;
}
