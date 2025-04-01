<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionTypes extends Model
{
    use HasFactory;

    protected $table = 'transactiontype';

    protected $fillable = [
        'code',
        'desc',
        'rate',
        'isdef',
        'idclass',
        'entrytype',
        'coaids',
        'status'
    ];

    public $timestamps = true;
}
