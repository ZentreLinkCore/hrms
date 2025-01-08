<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChangeShiftStatusController extends Controller
{
    public function index(Request $request) {
        $status = $request->input('status');
        $datefilefrom = $request->input('datefilefrom');
        $datefileto = $request->input('datefileto');
        $newshift = $request->input('newshift');
        $oldshift = $request->input('oldshift');
        $userId = Auth::id();
        $entries = $request->input('entries', 10);

        $selectedColumns = ['idacct', 'date', 'oldshiftid', 'newshiftid', 'remarks', 'approver1', 'approver1_at',
                            'approver1_stat', 'approver2', 'approver2_at', 'approver2_stat', 'approver3', 'approver3_at',
                            'approver3_stat', 'approver4', 'approver4_at', 'approver4_stat', 'approver5', 'approver5_at',
                            'approver5_stat', 'date_approve', 'status'];

        $query = DB::table('app_shift')
                ->select($selectedColumns)
                ->whereNull('cancelby')
                ->where('idacct', '=', $userId)
                ->orderBy('date','desc');
        if (isset($status)) {
            $query->where('status', $status);
        }
        if (isset($datefilefrom) && isset($datefileto)) {
            $query->whereBetween('date', [$datefilefrom, $datefileto]);
        }
        if (isset($newshift)) {
            $query->where('newshiftid', $newshift);
        }
        if (isset($oldshift)) {
            $query->where('oldshiftid', $oldshift);
        }

        $cs = $query->paginate($entries);

        $empname = GlobalController::getFilterEmpname();
        $filter['shift'] = GlobalController::getFilterShift();

        foreach ($cs as $changeshift) {
            for ($i = 1; $i <= 5; $i++) {
                $approverKey = "approver{$i}";
                $approverNameKey = "approver{$i}_name";
                
                if (isset($changeshift->$approverKey)) {
                    $values = array_column($empname, 'value');
                    $index = array_search($changeshift->$approverKey, $values);
                    if ($index !== false) {
                        $changeshift->$approverNameKey = $empname[$index]['label'];
                    }
                }
            }

            if (isset($changeshift->oldshiftid)) {
                $values = array_column($filter['shift'], 'value');
                $index = array_search($changeshift->oldshiftid, $values);
                $changeshift->oldshiftname = $filter['shift'][$index]['label'];
            }

            if (isset($changeshift->newshiftid)) {
                $values = array_column($filter['shift'], 'value');
                $index = array_search($changeshift->newshiftid, $values);
                $changeshift->newshiftname = $filter['shift'][$index]['label'];
            }

            if ($changeshift->status == 1) {
                $changeshift->statname = 'Approved';
            } elseif ($changeshift->status == 2) {
                $changeshift->statname = 'Disapproved';
            } else {
                $changeshift->statname = $this->getPendingApproverStatus($changeshift);
            }
        }

        $empnameMap = [];
        foreach ($empname as $emp) {
            $empnameMap[$emp['value']] = $emp['label'];
        }
        $currentUser = isset($empnameMap[$userId]) ? $empnameMap[$userId] : null;

        return response()->json([
            'list' => $cs->total(),
            'cs' => $cs,
            'filter' => $filter,
            'column' => count($selectedColumns),
            'empname' => $currentUser
        ]);
    }

    private function getPendingApproverStatus($changeshift){
        for ($i = 1; $i <= 5; $i++) {
            $approverKey = "approver{$i}";
            $approverStatKey = "approver{$i}_stat";
            
            if (isset($changeshift->$approverKey) && isset($changeshift->$approverStatKey) && $changeshift->$approverStatKey == 3) {
                return "Pending Approver {$i}";
            }
        }

        return 'Pending Approver 5';
    }
}
