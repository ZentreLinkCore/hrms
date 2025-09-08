<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChartofAccount extends Model
{
    use CastNumericStrings;
    
    use HasFactory;

    protected $table = 'chartofaccounts';

    protected $fillable = [
        'code',
        'desc',
        'type',
        'status'
    ];

    public $timestamps = true;
}
