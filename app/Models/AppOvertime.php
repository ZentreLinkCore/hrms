<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppOvertime extends Model
{
    protected $table = 'app_overtime';
    
    protected $fillable = [
        'docnumber',
        'idacct',
        'idshift',
        'date_from',
        'date_to',
        'stime',
        'etime',
        'planhrs',
        'hrs',
        'remarks',
        'idpayperiod',
    ];
}
