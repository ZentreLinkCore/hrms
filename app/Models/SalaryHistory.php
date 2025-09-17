<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class SalaryHistory extends Model
{
    use CastNumericStrings;
    
    protected $table = 'salary_history';

    public $timestamps = false;

    protected $fillable = [
        'idacct',
        'amount',
        'effective_date',
        'status'
    ];
}
