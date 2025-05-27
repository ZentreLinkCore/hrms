<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionClass extends Model
{
    use HasFactory;

    protected $table = 'transactionclass';

    protected $fillable = [
        'code',
        'desc',
        'istax',
        'transtype',
        'status'
    ];

    public $timestamps = true;
}
