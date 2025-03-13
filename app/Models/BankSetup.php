<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankSetup extends Model
{
    use HasFactory;

    protected $table = 'banklist';

    protected $fillable = [
        'acronym',
        'bank',
        'status'
    ];

    public $timestamps = true;
}
