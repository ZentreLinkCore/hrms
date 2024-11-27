<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompanyProfileController extends Controller
{
    public function index(Request $request) {
        $query = DB::table('company')
                ->select('unittype', 'employername', 'rdo', 'companyname', 'profile', 'cnumber',
                        'fnumber', 'email', 'idtype', 'idind', 'idsize', 'website', 'idbir',
                        'idsss', 'idibig', 'idhealth', 'addr_bldg', 'addr_street', 'addr_brgy',
                        'addr_city', 'addr_prov', 'addr_code', 'mission', 'vision')
                ->first();

        $filter['industry'] = GlobalController::getFilterCompanyIndustry();

        if ($query) {
            if (isset($query->idind)) {
                $values = array_column($filter['industry'], 'value');
                $index = array_search($query->idind, $values);
                if ($index !== false) {
                    $query->indname = $filter['industry'][$index]['label'];
                }
            }

            $query->unittype_desc = match($query->unittype) {
                1 => 'Public',
                2 => 'Private',
                3 => 'Non-Profit',
                default => 'Unknown'
            };

            $query->size = match($query->idsize) {
                1 => '1-49',
                2 => '50-99',
                3 => '100-299',
                4 => '300-399',
                5 => '400-499',
                6 => '500-599',
                default => 'Unknown'
            };
        }

        return response()->json([
            'company' => $query,
        ]);
    }
}
