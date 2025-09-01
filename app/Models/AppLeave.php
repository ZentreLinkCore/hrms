<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Domain\Services\GlobalService;
use Illuminate\Database\Eloquent\Model;

class AppLeave extends Model
{
    protected $table = 'app_leave';

    protected $fillable = [
        'docnumber',
        'idacct',
        'idleave',
        'idshift',
        'date',
        'idtimeleavetype',
        'stime',
        'etime',
        'hrs',
        'days',
        'remarks',
        'file',
        'idpayperiod',
        'approvers',
    ];
}
