<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AccountJob extends Model
{
    use HasFactory, CastNumericStrings;
    
    protected $table = 'accountjob';
    
    protected $fillable = [
        'idacct'
    ];
}
