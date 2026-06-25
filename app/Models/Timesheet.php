<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;

class Timesheet extends Model
{
    use CastNumericStrings;
    
    protected $table = 'timesheet';

    protected $fillable = [
        'temp',
        'idacct',
        'day',
        'date',
        'idshift',
        'date_in',
        'timein',
        'date_out',
        'timeout',
        'date_in2',
        'timein2',
        'date_out2',
        'timeout2',
        'late',
        'ut',
        'absent',
        'reghrs',
        'acthrs',
        'excess',
        'np',
        'np_start',
        'np_end',
        'holidayid',
        'idpayperiod',
        'locationin',
        'locationout',
        'locationin1',
        'locationout2',
        'is_locked',
    ];

    protected $casts = [
        'date' => 'date',
        'date_in' => 'date',
        'date_out' => 'date',
        'date_in2' => 'date',
        'date_out2' => 'date',
        'late' => 'decimal:2',
        'ut' => 'decimal:2',
        'absent' => 'decimal:2',
        'reghrs' => 'decimal:2',
        'acthrs' => 'decimal:2',
        'excess' => 'decimal:2',
        'np' => 'decimal:2',
        'is_locked' => 'integer',
    ];

    /**
     * Get the account that owns this timesheet
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }
}
