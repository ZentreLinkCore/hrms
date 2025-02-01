<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OBTripStatusController extends Controller
{
    public function index(Request $request) {
        $status = $request->input('status');
        $obttype = $request->input('obttype');
        $datefilefrom = $request->input('datefilefrom');
        $datefileto = $request->input('datefileto');
        $userId = Auth::id();
        $entries = $request->input('entries', 10);

        $selectedColumns = ['idacct', 'date', 'stime', 'etime', 'hrs', 'remarks', 'obt_type', 'approver1',
                            'approver1_at', 'approver1_stat', 'approver2', 'approver2_at', 'approver2_stat', 'approver3',
                            'approver3_at', 'approver3_stat', 'approver4', 'approver4_at', 'approver4_stat', 'approver5',
                            'approver5_at', 'approver5_stat', 'date_approve', 'status'];
        $query = DB::table('app_obt')
                ->select($selectedColumns)
                ->whereNull('cancelby')
                ->where('idacct', '=', $userId)
                ->orderBy('date','desc');
        if (isset($status)) {
            $query->where('status', $status);
        }
        if (isset($obttype)) {
            $query->where('obt_type', $obttype);
        }
        if (isset($datefilefrom) && isset($datefileto)) {
            $query->whereBetween('date', [$datefilefrom, $datefileto]);
        }
        if (isset($datefilefrom) && isset($datefileto)) {
            $query->whereBetween('date', [$datefilefrom, $datefileto]);
        }
        
        $obt = $query->paginate($entries);

        $empname = GlobalController::getFilterEmpname();

        foreach ($obt as $obtrip) {
            for ($i = 1; $i <= 5; $i++) {
                $approverKey = "approver{$i}";
                $approverNameKey = "approver{$i}_name";
                
                if (isset($obtrip->$approverKey)) {
                    $values = array_column($empname, 'value');
                    $index = array_search($obtrip->$approverKey, $values);
                    if ($index !== false) {
                        $obtrip->$approverNameKey = $empname[$index]['label'];
                    }
                }
            }

            if (isset($obtrip->stime)) {
                $stime = \Carbon\Carbon::createFromFormat('H:i:s', $obtrip->stime)->format('g:i A');
                $obtrip->stime = $stime;
            }
            if (isset($obtrip->etime)) {
                $etime = \Carbon\Carbon::createFromFormat('H:i:s', $obtrip->etime)->format('g:i A');
                $obtrip->etime = $etime;
            }

            if ($obtrip->status == 1) {
                $obtrip->statname = 'Approved';
            } elseif ($obtrip->status == 2) {
                $obtrip->statname = 'Disapproved';
            } else {
                $obtrip->statname = $this->getPendingApproverStatus($obtrip);
            }
        }

        $empnameMap = [];
        foreach ($empname as $emp) {
            $empnameMap[$emp['value']] = $emp['label'];
        }
        $currentUser = isset($empnameMap[$userId]) ? $empnameMap[$userId] : null;

        return response()->json([
            'list' => $obt->total(),
            'obt' => $obt,
            'column' => count($selectedColumns),
            'empname' => $currentUser
        ]);
    }

    private function getPendingApproverStatus($obtrip){
        for ($i = 1; $i <= 5; $i++) {
            $approverKey = "approver{$i}";
            $approverStatKey = "approver{$i}_stat";
            
            if (isset($obtrip->$approverKey) && isset($obtrip->$approverStatKey) && $obtrip->$approverStatKey == 3) {
                return "Pending Approver {$i}";
            }
        }

        return 'Pending Approver 5';
    }
}
