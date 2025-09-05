<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;

class AccountDetailVW extends Model
{
    use CastNumericStrings;

    protected $table = 'vw_accounts_details';

    protected $primaryKey = 'id';
    public $incrementing = false;
    public $timestamps = false;
}
