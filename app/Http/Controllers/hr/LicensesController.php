<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Models\LicensesModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LicensesController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;

        $query = DB::table('vw_accounts_details')
                ->leftJoin('licenses', 'vw_accounts_details.id', '=', 'licenses.idacct')
                ->select('vw_accounts_details.id', 'vw_accounts_details.empid', 'vw_accounts_details.fullname', 'vw_accounts_details.status','vw_accounts_details.profile')
                ->where('vw_accounts_details.id', '!=', 1)
                ->where('licenses.id', '!=', null)
                ->groupBy('vw_accounts_details.id')
                ->orderBy('vw_accounts_details.fullname', $sort);

        if(!$search) {
            $query->where('vw_accounts_details.status', 1);
        }

        if($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                ->orWhere('licenses.type', 'like', "%{$search}%")
                ->orWhere('licenses.number', 'like', "%{$search}%");
            });
        }

        $licences = $query->paginate($entries);

        foreach($licences as $licence) {
            if (isset($licence->id)) {
                $licence->lisensya = LicensesModel::getLicences($licence->id);
            }
        }

        return response()->json([
            'licences' => $licences
        ]);
    }
}
