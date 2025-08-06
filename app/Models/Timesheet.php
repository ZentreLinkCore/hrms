<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Shift;
use App\Models\Holiday;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;

class Timesheet extends Model
{
    protected $table = 'timesheet';
}
