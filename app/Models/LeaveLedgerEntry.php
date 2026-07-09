<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;

class LeaveLedgerEntry extends Model
{
    use CastNumericStrings;

    protected $table = 'leave_ledger_entries';

    protected $fillable = [
        'idacct',
        'idleave',
        'date',
        'type',
        'change',
        'operator',
        'remarks',
    ];

    protected $casts = [
        'id' => 'integer',
        'idacct' => 'integer',
        'idleave' => 'integer',
        'change' => 'float',
    ];
}
