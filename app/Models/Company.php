<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $table = 'company';

    protected $fillable = [
        'unittype',
        'employername',
        'rdo',
        'companyname',
        'profile',
        'cnumber',
        'fnumber',
        'email',
        'idtype',
        'idind',
        'idsize',
        'website',
        'idbir',
        'idsss',
        'idibig',
        'idhealth',
        'addr_bldg',
        'addr_street',
        'addr_brgy',
        'addr_city',
        'addr_prov',
        'addr_code',
        'mission',
        'vision',
    ];
}
