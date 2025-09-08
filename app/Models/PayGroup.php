<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PayGroup extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'paygroup';

    protected $fillable = [
        'code',
        'group',
        'period',
        'flags'
    ];

    public $timestamps = true;
}
