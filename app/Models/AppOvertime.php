<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Domain\Services\GlobalService;
use Illuminate\Database\Eloquent\Model;

class AppOvertime extends Model
{
    use CastNumericStrings;
    
    protected $table = 'app_overtime';
    
    protected $fillable = [
        'docnumber',
        'idacct',
        'idshift',
        'date',
        'date_from',
        'date_to',
        'stime',
        'etime',
        'planhrs',
        'hrs',
        'remarks',
        'idpayperiod',
        'approvers',
    ];
}
