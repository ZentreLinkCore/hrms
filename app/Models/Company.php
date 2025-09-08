<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    use CastNumericStrings;
    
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

    public static function getCompanyInfoPrint() {
        $compname = self::where('id', '=', 1)
            ->select('companyname',
                    DB::raw("CONCAT(addr_bldg, ' ', addr_street, ' ', addr_brgy, ' ', addr_city, ' ', addr_prov, ' ', addr_code) as address"))
            ->get();

        return $compname;
    }
}
