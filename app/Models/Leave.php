<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use CastNumericStrings;
    
    protected $table = 'leaves';

    protected $fillable = [
        'idclasstrans',
        'type',
        'hours',
        'paid',
        'idtype',
        'isconvertible',
        'accumulation',
        'active',
        'imgicon',
        'color',
        'alias',
        'eligibility',
        'attachment_threshold',
        'description',
    ];

    protected $casts = [
        'id' => 'integer',
        'idclasstrans' => 'integer',
        'hours' => 'integer',
        'paid' => 'boolean',
        'idtype' => 'integer',
        'attachment_threshold' => 'integer',
    ];
}
