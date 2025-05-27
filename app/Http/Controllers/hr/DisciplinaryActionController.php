<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Models\DisciplinaryActionModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisciplinaryActionController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;

        $query = DB::table('vw_accounts_details')
                ->leftJoin('accountdiscipaction', 'vw_accounts_details.id', '=', 'accountdiscipaction.idacct')
                ->select('vw_accounts_details.id', 'vw_accounts_details.empid', 'vw_accounts_details.fullname', 'vw_accounts_details.status','vw_accounts_details.profile')
                ->where('vw_accounts_details.id', '!=', 1)
                ->where('accountdiscipaction.id', '!=', null)
                ->groupBy('vw_accounts_details.id')
                ->orderBy('vw_accounts_details.fullname', $sort);

        if(!$search) {
            $query->where('vw_accounts_details.status', 1);
        }

        if($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                ->orWhere('accountdiscipaction.discip_action', 'like', "%{$search}%")
                ->orWhere('accountdiscipaction.penalty', 'like', "%{$search}%")
                ->orWhere('accountdiscipaction.sdate', 'like', "%{$search}%")
                ->orWhere('accountdiscipaction.edate', 'like', "%{$search}%");
            });
        }

        $disciplinary = $query->paginate($entries);

        foreach($disciplinary as $dcpact) {
            if (isset($dcpact->id)) {
                $dcpact->discipaction = DisciplinaryActionModel::getDiscipAction($dcpact->id);
            }
        }

        return response()->json([
            'disciplinary' => $disciplinary
        ]);
    }
}