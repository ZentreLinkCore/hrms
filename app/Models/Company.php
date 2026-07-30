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

    /**
     * Single source of truth for the `unittype` column labels.
     * Referenced by GetEmployerDetailsQuery and UpdateEmployerDetailsHandler
     * so the audit trail and the API payload can never drift apart.
     */
    public const UNIT_TYPES = [
        1 => 'Public',
        2 => 'Private',
        3 => 'Non-Profit',
    ];

    /** Single source of truth for the `idsize` column labels. */
    public const COMPANY_SIZES = [
        1 => '1-49',
        2 => '50-99',
        3 => '100-299',
        4 => '300-399',
        5 => '400-499',
        6 => '500-599',
    ];

    protected $fillable = [
        'unittype',
        'employername',
        'signatory_position',
        'signatory_pos_id',
        'rdo',
        'companyname',
        'trade_name',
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
