<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PreferenceMeasure extends Model
{
    use HasFactory;

    protected $table = 'prefmeasure';

    protected $fillable = [
        'measure',
    ];
}
