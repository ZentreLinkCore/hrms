<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayGroup extends Model
{
    use HasFactory;

    protected $table = 'paygroup';

    protected $fillable = [
        'code',
        'group',
        'period',
        'flags'
    ];

    public $timestamps = true;
}
