<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountDetailVW extends Model
{
    protected $table = 'vw_accounts_details';

    protected $primaryKey = 'id';
    public $incrementing = false;
    public $timestamps = false;
    
    protected $casts = [
        'id' => 'integer',
        'access_type_id' => 'integer',
        'addr_flag' => 'integer',
        'bankid' => 'integer',
        'dependents' => 'integer',
        'ibig_type_id' => 'integer',
        'idabsences' => 'integer',
        'idbasicpay' => 'integer',
        'idlates' => 'integer',
        'idlvl' => 'integer',
        'idpaygrp' => 'integer',
        'idundertime' => 'integer',
        'nationality' => 'integer',
        'philhealth_type_id' => 'integer',
        'pos_id' => 'integer',
        'prev_employer' => 'integer',
        'sc_stat' => 'integer',
        'site' => 'integer',
        'sss_type_id' => 'integer',
        'status' => 'integer',
        'unit_id' => 'integer',
        'wshift_id' => 'integer',
        'wshifttype_id' => 'integer',
        'isprivacy' => 'integer',
        'is_hold' => 'integer',
        'is_suspended' => 'integer',
    ];
}
