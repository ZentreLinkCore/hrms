<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransactionTypes extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'transactiontype';

    protected $fillable = [
        'code',
        'desc',
        'rate',
        'isdef',
        'idclass',
        'entrytype',
        'istax',
        'tax_ceiling',
        'sequence',
        'coaids',
        'status'
    ];

    public $timestamps = true;
}
