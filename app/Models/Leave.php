<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use CastNumericStrings;
    
    protected $table = 'leaves';
}
