<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Handlers\HandleGlobal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Console\DumpCommand;

class AppChangeShift extends Model
{
    use CastNumericStrings;
    
    protected $table = 'app_shift';
    
    protected $fillable = [
        'docnumber', 'idacct', 'filed_by', 'oldshiftid', 'newshiftid', 'date', 'remarks', 'idpayperiod', 'approvers',
    ];
}
