<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use App\Models\ExamsTakenModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamsTakenController extends Controller
{
    public function index(Request $request) {
        $sort = $request->input('sort') ?? 'asc';
        $search = $request->input('search');
        $entries = $request->input('entries') ?? 10;

        $query = DB::table('vw_accounts_details')
                ->leftJoin('trainings_or_exam', 'vw_accounts_details.id', '=', 'trainings_or_exam.idacct')
                ->select('vw_accounts_details.id', 'vw_accounts_details.empid', 'vw_accounts_details.fullname', 'vw_accounts_details.status','vw_accounts_details.profile')
                ->where('vw_accounts_details.id', '!=', 1)
                ->where('trainings_or_exam.id', '!=', null)
                ->where('trainings_or_exam.type', '=', 'exam')
                ->groupBy('vw_accounts_details.id')
                ->orderBy('vw_accounts_details.fullname', $sort);

        if(!$search) {
            $query->where('vw_accounts_details.status', 1);
        }

        if($search) {
            $query->where(function ($q) use ($search) {
                $q->where('vw_accounts_details.empid', 'like', "%{$search}%")
                ->orWhere('vw_accounts_details.fullname', 'like', "%{$search}%")
                ->orWhere('trainings_or_exam.date', 'like', "%{$search}%")
                ->orWhere('trainings_or_exam.issueorg', 'like', "%{$search}%")
                ->orWhere('trainings_or_exam.description', 'like', "%{$search}%")
                ->orWhere('trainings_or_exam.location', 'like', "%{$search}%")
                ->orWhere('trainings_or_exam.facilitator', 'like', "%{$search}%");
            });
        }

        $examinationtaken = $query->paginate($entries);

        foreach($examinationtaken as $examtaken) {
            if (isset($examtaken->id)) {
                $examtaken->exams = ExamsTakenModel::getExamsTaken($examtaken->id);
            }
        }

        return response()->json([
            'examinationtaken' => $examinationtaken
        ]);
    }
}
