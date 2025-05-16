<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\SchoolBackground;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EducAttainController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;

        $query = DB::table('vw_accounts_details')
                ->leftJoin('educational', 'vw_accounts_details.id', '=', 'educational.idacct')
                ->select('vw_accounts_details.id', 'vw_accounts_details.empid', 'vw_accounts_details.fullname', 'vw_accounts_details.status', 'vw_accounts_details.profile')
                ->where('vw_accounts_details.id', '!=', 1)
                ->where('educational.id', '!=', null)
                ->groupBy('vw_accounts_details.id')
                ->orderBy('vw_accounts_details.fullname', $sort);

        if(!$search) {
            $query->where('vw_accounts_details.status', 1);
        }

        if($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                ->orWhere('educational.from', 'like', "%{$search}%")
                ->orWhere('educational.to', 'like', "%{$search}%")
                ->orWhere('educational.lvl', 'like', "%{$search}%")
                ->orWhere('educational.school', 'like', "%{$search}%");
            });
        }

        $educattain = $query->paginate($entries);

        foreach($educattain as $educdata) {
            if (isset($educdata->id)) {
                $educdata->education = SchoolBackground::getEducAttain($educdata->id);
            }
        }

        return response()->json([
            'educattain' => $educattain
        ]);
    }
}