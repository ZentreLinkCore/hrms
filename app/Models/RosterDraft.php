<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RosterDraft extends Model
{
    protected $table = 'roster_draft';

    protected $fillable = [
        'idacct',
        'filed_by',
        'oldshiftid',
        'newshiftid',
        'date',
        'remarks',
        'idpayperiod',
    ];

    protected $casts = [
        'idacct'      => 'integer',
        'filed_by'    => 'integer',
        'oldshiftid'  => 'integer',
        'newshiftid'  => 'integer',
        'idpayperiod' => 'integer',
    ];
}
