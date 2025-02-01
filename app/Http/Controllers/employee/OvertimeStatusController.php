<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OvertimeStatusController extends Controller
{
    public function index(Request $request) {
        $status = $request->input('status');
        $ottype = $request->input('ottype');
        $datefilefrom = $request->input('datefilefrom');
        $datefileto = $request->input('datefileto');
        $userId = Auth::id();
        $entries = $request->input('entries', 10);

        $selectedColumns = ['idacct', 'date_from', 'stime', 'etime', 'planhrs', 'hrs', 'remarks', 'eto_stat', 'approver1',
                            'approver1_at', 'approver1_stat', 'approver2', 'approver2_at', 'approver2_stat', 'approver3',
                            'approver3_at', 'approver3_stat', 'approver4', 'approver4_at', 'approver4_stat', 'approver5',
                            'approver5_at', 'approver5_stat', 'date_approve', 'status'];
        $query = DB::table('app_overtime')
                ->select($selectedColumns)
                ->whereNull('cancelby')
                ->where('idacct', '=', $userId)
                ->orderBy('date_from','desc');
        if (isset($status)) {
            $query->where('status', $status);
        }
        if (isset($ottype)) {
            $query->where('eto_stat', $ottype);
        }
        if (isset($datefilefrom) && isset($datefileto)) {
            $query->whereBetween('date_from', [$datefilefrom, $datefileto]);
        }
        if (isset($datefilefrom) && isset($datefileto)) {
            $query->whereBetween('date_from', [$datefilefrom, $datefileto]);
        }
        
        $ot = $query->paginate($entries);

        $empname = GlobalController::getFilterEmpname();

        foreach ($ot as $overtime) {
            for ($i = 1; $i <= 5; $i++) {
                $approverKey = "approver{$i}";
                $approverNameKey = "approver{$i}_name";
                
                if (isset($overtime->$approverKey)) {
                    $values = array_column($empname, 'value');
                    $index = array_search($overtime->$approverKey, $values);
                    if ($index !== false) {
                        $overtime->$approverNameKey = $empname[$index]['label'];
                    }
                }
            }

            if (isset($overtime->stime)) {
                $stime = \Carbon\Carbon::createFromFormat('H:i:s', $overtime->stime)->format('g:i A');
                $overtime->stime = $stime;
            }
            if (isset($overtime->etime)) {
                $etime = \Carbon\Carbon::createFromFormat('H:i:s', $overtime->etime)->format('g:i A');
                $overtime->etime = $etime;
            }

            if ($overtime->eto_stat == 1) {
                $overtime->eto_statname = 'Extra Rest Day';
            }else{
                $overtime->eto_statname = 'Overtime Premium';
            }

            if ($overtime->status == 1) {
                $overtime->statname = 'Approved';
            } elseif ($overtime->status == 2) {
                $overtime->statname = 'Disapproved';
            } else {
                $overtime->statname = $this->getPendingApproverStatus($overtime);
            }
        }

        $empnameMap = [];
        foreach ($empname as $emp) {
            $empnameMap[$emp['value']] = $emp['label'];
        }
        $currentUser = isset($empnameMap[$userId]) ? $empnameMap[$userId] : null;

        return response()->json([
            'list' => $ot->total(),
            'ot' => $ot,
            'column' => count($selectedColumns),
            'empname' => $currentUser
        ]);
    }

    private function getPendingApproverStatus($overtime){
        for ($i = 1; $i <= 5; $i++) {
            $approverKey = "approver{$i}";
            $approverStatKey = "approver{$i}_stat";
            
            if (isset($overtime->$approverKey) && isset($overtime->$approverStatKey) && $overtime->$approverStatKey == 3) {
                return "Pending Approver {$i}";
            }
        }

        return 'Pending Approver 5';
    }
}
