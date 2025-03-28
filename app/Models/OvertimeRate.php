<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OvertimeRate extends Model
{
    use HasFactory;

    protected $table = 'overtime_rates';

    protected $fillable = [
        'code',
        'desc',
        'rate',
        'payregfields',
        'idclass',
        'coaids',
        'status'
    ];

    public $timestamps = true;
}
