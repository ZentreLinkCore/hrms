<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OvertimeRate extends Model
{
    use HasFactory, CastNumericStrings;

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
