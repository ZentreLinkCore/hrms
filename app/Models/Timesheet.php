<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;

class Timesheet extends Model
{
    use CastNumericStrings;
    
    protected $table = 'timesheet';
}
