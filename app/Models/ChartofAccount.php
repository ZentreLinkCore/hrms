<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartofAccount extends Model
{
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
