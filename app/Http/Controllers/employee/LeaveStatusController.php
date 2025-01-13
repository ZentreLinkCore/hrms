<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveStatusController extends Controller
{
    public function index(Request $request) {
        $lvapplication = $request->input('lvapps');
        $status = $request->input('status');
        $lvtype = $request->input('lvtype');
        $datefilefrom = $request->input('datefilefrom');
        $datefileto = $request->input('datefileto');
        $userId = Auth::id();
        $entries = $request->input('entries', 10);

        $selectedColumns = ['idacct', 'date', 'idleave', 'stime', 'etime', 'days', 'remarks', 'idtimeleavetype', 'approver1',
                            'approver1_at', 'approver1_stat', 'approver2', 'approver2_at', 'approver2_stat', 'approver3',
                            'approver3_at', 'approver3_stat', 'approver4', 'approver4_at', 'approver4_stat', 'approver5',
                            'approver5_at', 'approver5_stat', 'date_approve', 'status'];
        $query = DB::table('app_leave')
                ->select($selectedColumns)
                ->whereNull('cancelby')
                ->where('idacct', '=', $userId)
                ->orderBy('date','desc');
        if (isset($status)) {
            $query->where('status', $status);
        }
        if (isset($lvapplication)) {
            $query->where('idleave', $lvapplication);
        }
        if (isset($lvtype)) {
            $query->where('idtimeleavetype', $lvtype);
        }
        if (isset($datefilefrom) && isset($datefileto)) {
            $query->whereBetween('date', [$datefilefrom, $datefileto]);
        }
        if (isset($datefilefrom) && isset($datefileto)) {
            $query->whereBetween('date', [$datefilefrom, $datefileto]);
        }
        
        $leave = $query->paginate($entries);

        $empname = GlobalController::getFilterEmpname();
        $filter['lvapps'] = GlobalController::getLeavesType();

        foreach ($leave as $leaves) {
            for ($i = 1; $i <= 5; $i++) {
                $approverKey = "approver{$i}";
                $approverNameKey = "approver{$i}_name";
                
                if (isset($leaves->$approverKey)) {
                    $values = array_column($empname, 'value');
                    $index = array_search($leaves->$approverKey, $values);
                    if ($index !== false) {
                        $leaves->$approverNameKey = $empname[$index]['label'];
                    }
                }
            }

            if (isset($leaves->stime)) {
                $stime = \Carbon\Carbon::createFromFormat('H:i:s', $leaves->stime)->format('g:i A');
                $leaves->stime = $stime;
            }
            if (isset($leaves->etime)) {
                $etime = \Carbon\Carbon::createFromFormat('H:i:s', $leaves->etime)->format('g:i A');
                $leaves->etime = $etime;
            }

            if (isset($leaves->idleave)) {
                $values = array_column($filter['lvapps'], 'value');
                $index = array_search($leaves->idleave, $values);
                $leaves->leavename = $filter['lvapps'][$index]['label'];
            }

            if ($leaves->idtimeleavetype == 1) {
                $leaves->lv_type = 'Whole Day';
            }elseif($leaves->idtimeleavetype == 2) {
                $leaves->lv_type = '1st Half';
            }else{
                $leaves->lv_type = '2nd Half';
            }

            if ($leaves->status == 1) {
                $leaves->statname = 'Approved';
            } elseif ($leaves->status == 2) {
                $leaves->statname = 'Disapproved';
            } else {
                $leaves->statname = $this->getPendingApproverStatus($leaves);
            }
        }

        $empnameMap = [];
        foreach ($empname as $emp) {
            $empnameMap[$emp['value']] = $emp['label'];
        }
        $currentUser = isset($empnameMap[$userId]) ? $empnameMap[$userId] : null;

        return response()->json([
            'list' => $leave->total(),
            'leave' => $leave,
            'filter' => $filter,
            'column' => count($selectedColumns),
            'empname' => $currentUser
        ]);
    }

    private function getPendingApproverStatus($leaves){
        for ($i = 1; $i <= 5; $i++) {
            $approverKey = "approver{$i}";
            $approverStatKey = "approver{$i}_stat";
            
            if (isset($leaves->$approverKey) && isset($leaves->$approverStatKey) && $leaves->$approverStatKey == 3) {
                return "Pending Approver {$i}";
            }
        }

        return 'Pending Approver 5';
    }
}
