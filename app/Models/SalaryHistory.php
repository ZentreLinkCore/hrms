<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryHistory extends Model
{
    protected $table = 'salary_history';

    public $timestamps = false;

    protected $fillable = [
        'idacct',
        'amount',
        'effective_date',
        'status'
    ];
}
