<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;

class AppAdjustment extends Model
{
    use CastNumericStrings;
    
    protected $table = 'app_adjustment';

    protected $fillable = [
        'docnumber',
        'idacct',
        'idshift',
        'date',
        'stime',
        'etime',
        'hrs',
        'remarks',
        'idpayperiod',
        'approvers',
        'file',
    ];
}
