<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Domain\Services\GlobalService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppOfficialBusinessTrip extends Model
{
    use HasFactory;

    protected $table = 'app_obt';

    protected $fillable = [
        'docnumber',
        'idacct',
        'idshift',
        'date',
        'stime',
        'etime',
        'obt_type',
        'hrs',
        'remarks',
        'idpayperiod',
        'approvers',
    ];
}
