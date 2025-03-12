<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanTypes extends Model
{
    use HasFactory;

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
