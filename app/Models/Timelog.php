<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timelog extends Model
{
    protected $table = 'timelogs';

    protected $fillable = [
        'idacct',
        'work_date',
        'work_time',
        'time_type',
        'ip_address',
    ];

    protected $casts = [
        'work_date' => 'date',
    ];

    /**
     * Get the account that owns this timelog
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }
}
