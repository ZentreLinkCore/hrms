<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoanTypes extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'loantype';

    protected $fillable = [
        'code',
        'desc',
        'type',
        'loan_mode',
        'priority',
        'idtrans',
        'status'
    ];

    public $timestamps = true;
}
