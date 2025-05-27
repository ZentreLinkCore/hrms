<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Models\WorkExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpHistoryController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;

        $query = DB::table('vw_accounts_details')
                ->leftJoin('work_experience', 'vw_accounts_details.id', '=', 'work_experience.idacct')
                ->select('vw_accounts_details.id', 'vw_accounts_details.empid', 'vw_accounts_details.fullname', 'vw_accounts_details.status','vw_accounts_details.profile')
                ->where('vw_accounts_details.id', '!=', 1)
                ->where('work_experience.id', '!=', null)
                ->groupBy('vw_accounts_details.id')
                ->orderBy('vw_accounts_details.fullname', $sort);

        if(!$search) {
            $query->where('vw_accounts_details.status', 1);
        }

        if($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                ->orWhere('work_experience.company', 'like', "%{$search}%")
                ->orWhere('work_experience.address', 'like', "%{$search}%")
                ->orWhere('work_experience.position', 'like', "%{$search}%")
                ->orWhere('work_experience.from', 'like', "%{$search}%")
                ->orWhere('work_experience.to', 'like', "%{$search}%");
            });
        }

        $workexperience = $query->paginate($entries);

        foreach($workexperience as $emphistory) {
            if (isset($emphistory->id)) {
                $emphistory->workexperience = WorkExperience::getWorkExperience($emphistory->id);
            }
        }

        return response()->json([
            'workexperience' => $workexperience
        ]);
    }
}
