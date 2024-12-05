<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppChangeShift extends Model
{
    protected $table = 'app_shift';
    
    protected $fillable = [
        'docnumber', 'idacct', 'oldshiftid', 'newshiftid', 'date', 'remarks', 'idpayperiod'
    ];
}
