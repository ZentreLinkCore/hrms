<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransactionClass extends Model
{
    use HasFactory, CastNumericStrings;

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
