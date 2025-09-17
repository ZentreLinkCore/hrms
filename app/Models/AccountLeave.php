<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class AccountLeave extends Model
{
    use CastNumericStrings;
    
    protected $table = 'account_leaves';
    
    protected $fillable = [
        'idacct','idleave','entitle', 'balance'
    ];
}
