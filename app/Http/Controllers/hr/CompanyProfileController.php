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

        // $company = $query;

        return response()->json([
            'company' => $query,
            // 'filter' => $filter,
        ]);
    }
}
